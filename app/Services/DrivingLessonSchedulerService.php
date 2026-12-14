<?php

namespace App\Services;

use App\Domain\Scheduling\LessonSchedulerInterface;
use App\Models\HourPackage;
use App\Models\Instructor;
use App\Models\PracticeSchedule;
use App\Models\SimulationExam;
use App\Models\Student;
use App\Models\StudentPackage;
use App\Models\TrainingVehicle;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use DateTimeImmutable;
use DomainException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class DrivingLessonSchedulerService implements LessonSchedulerInterface
{
    public function isSlotAvailable(
        int $studentId,
        int $instructorId,
        int $vehicleId,
        CarbonInterface $date,
        string $startTime,
        string $endTime,
        ?int $exceptScheduleId = null,
    ): bool {
        $duration = $this->calculateDurationHours($startTime, $endTime);
        $start = $this->dateTimeFor($date, $startTime);
        $end = $start->copy()->addSeconds((int) round($duration * 3600));

        return ! $this->hasResourceConflict(
            $studentId,
            $instructorId,
            $vehicleId,
            $start,
            $end,
            $exceptScheduleId,
        );
    }

    public function calculateDurationHours(string $startTime, string $endTime): float
    {
        $start = $this->parseTime($startTime);
        $end = $this->parseTime($endTime);

        if ($end <= $start) {
            throw new InvalidArgumentException('Jam selesai harus setelah jam mulai pada hari yang sama.');
        }

        return $this->validateDuration(($end->getTimestamp() - $start->getTimestamp()) / 3600);
    }

    public function purchasePackage(int $studentId, int $hourPackageId): StudentPackage
    {
        return DB::transaction(function () use ($studentId, $hourPackageId) {
            $student = Student::query()->lockForUpdate()->findOrFail($studentId);
            $package = HourPackage::query()->findOrFail($hourPackageId);

            if (! $student->is_active) {
                throw new DomainException('Paket hanya dapat diaktifkan untuk siswa aktif.');
            }

            $packageHours = $this->toUnits((float) $package->hours);
            if ($packageHours <= 0) {
                throw new DomainException('Paket harus memiliki kuota jam lebih dari nol.');
            }

            $purchasedAt = Carbon::today();
            $expiresAt = $package->validity_days === null
                ? null
                : $purchasedAt->copy()->addDays($package->validity_days);

            $studentPackage = StudentPackage::query()->create([
                'student_id' => $student->id,
                'hour_package_id' => $package->id,
                'purchased_at' => $purchasedAt,
                'expires_at' => $expiresAt,
                'total_hours' => $this->fromUnits($packageHours),
                'used_hours' => 0,
                'remaining_hours' => $this->fromUnits($packageHours),
                'status' => StudentPackage::STATUS_ACTIVE,
            ]);

            $this->syncStudentRemainingHours($student);

            return $studentPackage;
        });
    }

    public function scheduleLesson(
        int $studentId,
        int $instructorId,
        int $vehicleId,
        CarbonInterface $date,
        string $startTime,
        string $endTime,
        ?string $notes = null,
    ): PracticeSchedule {
        $duration = $this->calculateDurationHours($startTime, $endTime);
        $start = $this->dateTimeFor($date, $startTime);
        $end = $this->dateTimeFor($date, $endTime);
        $durationUnits = $this->toUnits($duration);

        return DB::transaction(function () use (
            $studentId,
            $instructorId,
            $vehicleId,
            $date,
            $startTime,
            $endTime,
            $duration,
            $durationUnits,
            $start,
            $end,
            $notes,
        ) {
            [$student, $instructor, $vehicle] = $this->lockAndValidateResources(
                $studentId,
                $instructorId,
                $vehicleId,
            );
            $this->assertSlotAvailable($student, $instructor, $vehicle, $start, $end);
            $studentPackage = $this->reserveHours($student, $vehicle, $date, $durationUnits);

            return PracticeSchedule::query()->create([
                'student_id' => $student->id,
                'student_package_id' => $studentPackage->id,
                'instructor_id' => $instructor->id,
                'training_vehicle_id' => $vehicle->id,
                'schedule_date' => $date->toDateString(),
                'start_time' => $startTime,
                'end_time' => $endTime,
                'duration_hours' => $duration,
                'status' => PracticeSchedule::STATUS_SCHEDULED,
                'notes' => $notes,
            ]);
        });
    }

    public function scheduleExam(
        int $studentId,
        int $instructorId,
        int $vehicleId,
        CarbonInterface $examAt,
        float $durationHours = 1.0,
        ?string $evaluatorNotes = null,
    ): SimulationExam {
        $durationHours = $this->validateDuration($durationHours);
        $durationUnits = $this->toUnits($durationHours);
        $start = Carbon::instance($examAt);
        $end = $start->copy()->addSeconds((int) round($this->fromUnits($durationUnits) * 3600));

        return DB::transaction(function () use (
            $studentId,
            $instructorId,
            $vehicleId,
            $start,
            $end,
            $durationHours,
            $durationUnits,
            $evaluatorNotes,
        ) {
            [$student, $instructor, $vehicle] = $this->lockAndValidateResources(
                $studentId,
                $instructorId,
                $vehicleId,
            );
            $this->assertSlotAvailable($student, $instructor, $vehicle, $start, $end);
            $studentPackage = $this->reserveHours($student, $vehicle, $start, $durationUnits);

            return SimulationExam::query()->create([
                'student_id' => $student->id,
                'student_package_id' => $studentPackage->id,
                'instructor_id' => $instructor->id,
                'training_vehicle_id' => $vehicle->id,
                'exam_at' => $start,
                'duration_hours' => $durationHours,
                'status' => SimulationExam::STATUS_SCHEDULED,
                'evaluator_notes' => $evaluatorNotes,
            ]);
        });
    }

    public function assignResources(
        int $scheduleId,
        int $instructorId,
        int $vehicleId,
    ): PracticeSchedule {
        return DB::transaction(function () use ($scheduleId, $instructorId, $vehicleId) {
            $schedule = PracticeSchedule::query()->lockForUpdate()->findOrFail($scheduleId);
            [$student, $instructor, $vehicle] = $this->lockAndValidateResources(
                $schedule->student_id,
                $instructorId,
                $vehicleId,
            );

            if ($schedule->status !== PracticeSchedule::STATUS_SCHEDULED) {
                throw new DomainException('Sumber daya hanya dapat ditetapkan pada jadwal yang aktif.');
            }

            $duration = $this->calculateDurationHours($schedule->start_time, $schedule->end_time);
            $start = $this->dateTimeFor($schedule->schedule_date, $schedule->start_time);
            $end = $this->dateTimeFor($schedule->schedule_date, $schedule->end_time);
            $this->assertSlotAvailable($student, $instructor, $vehicle, $start, $end, $schedule->id);

            if ($schedule->student_package_id === null) {
                $studentPackage = $this->reserveHours(
                    $student,
                    $vehicle,
                    $schedule->schedule_date,
                    $this->toUnits($duration),
                );
                $schedule->studentPackage()->associate($studentPackage);
            } else {
                $studentPackage = StudentPackage::query()
                    ->lockForUpdate()
                    ->findOrFail($schedule->student_package_id);
                $this->assertPackageSupportsVehicle($studentPackage, $student, $vehicle, $schedule->schedule_date);
            }

            $schedule->instructor()->associate($instructor);
            $schedule->trainingVehicle()->associate($vehicle);
            $schedule->duration_hours = $duration;
            $schedule->save();

            return $schedule->refresh();
        });
    }

    public function cancelLesson(int $scheduleId): PracticeSchedule
    {
        return DB::transaction(function () use ($scheduleId) {
            $schedule = PracticeSchedule::query()->lockForUpdate()->findOrFail($scheduleId);
            if ($schedule->status !== PracticeSchedule::STATUS_SCHEDULED) {
                throw new DomainException('Hanya jadwal praktik aktif yang dapat dibatalkan.');
            }

            $student = Student::query()->lockForUpdate()->findOrFail($schedule->student_id);
            if ($schedule->student_package_id !== null) {
                $studentPackage = StudentPackage::query()
                    ->lockForUpdate()
                    ->findOrFail($schedule->student_package_id);
                $this->restoreHours($student, $studentPackage, (float) $schedule->duration_hours);
            }

            $schedule->status = PracticeSchedule::STATUS_CANCELLED;
            $schedule->save();

            return $schedule->refresh();
        });
    }

    public function cancelExam(int $examId): SimulationExam
    {
        return DB::transaction(function () use ($examId) {
            $exam = SimulationExam::query()->lockForUpdate()->findOrFail($examId);
            if ($exam->status !== SimulationExam::STATUS_SCHEDULED) {
                throw new DomainException('Hanya ujian simulasi terjadwal yang dapat dibatalkan.');
            }

            $student = Student::query()->lockForUpdate()->findOrFail($exam->student_id);
            if ($exam->student_package_id !== null) {
                $studentPackage = StudentPackage::query()
                    ->lockForUpdate()
                    ->findOrFail($exam->student_package_id);
                $this->restoreHours($student, $studentPackage, (float) $exam->duration_hours);
            }

            $exam->status = SimulationExam::STATUS_CANCELLED;
            $exam->save();

            return $exam->refresh();
        });
    }

    private function lockAndValidateResources(int $studentId, int $instructorId, int $vehicleId): array
    {
        $student = Student::query()->lockForUpdate()->findOrFail($studentId);
        $instructor = Instructor::query()->lockForUpdate()->findOrFail($instructorId);
        $vehicle = TrainingVehicle::query()->lockForUpdate()->findOrFail($vehicleId);

        if (! $student->is_active) {
            throw new DomainException('Siswa tidak aktif.');
        }

        $domainVehicle = $vehicle->toDomainVehicle();

        if (! $instructor->is_active || ! $domainVehicle->canBeUsedForSimulation()) {
            throw new DomainException('Instruktur harus aktif dan kendaraan harus tersedia.');
        }

        if ($instructor->transmission_specialization !== Instructor::SPECIALIZATION_BOTH
            && $instructor->transmission_specialization !== $domainVehicle->getTransmissionType()) {
            throw new DomainException('Spesialisasi transmisi instruktur tidak sesuai dengan kendaraan.');
        }

        return [$student, $instructor, $vehicle];
    }

    private function assertSlotAvailable(
        Student $student,
        Instructor $instructor,
        TrainingVehicle $vehicle,
        CarbonInterface $start,
        CarbonInterface $end,
        ?int $exceptScheduleId = null,
    ): void {
        if ($this->hasResourceConflict(
            $student->id,
            $instructor->id,
            $vehicle->id,
            $start,
            $end,
            $exceptScheduleId,
        )) {
            throw new DomainException('Siswa, instruktur, atau kendaraan sudah memiliki jadwal pada slot tersebut.');
        }
    }

    private function hasResourceConflict(
        int $studentId,
        int $instructorId,
        int $vehicleId,
        CarbonInterface $start,
        CarbonInterface $end,
        ?int $exceptScheduleId = null,
    ): bool {
        $windowStart = Carbon::instance($start)->subHours(4);
        $windowEnd = Carbon::instance($end);

        $schedules = PracticeSchedule::query()
            ->where('status', PracticeSchedule::STATUS_SCHEDULED)
            ->whereDate('schedule_date', '>=', $windowStart->toDateString())
            ->whereDate('schedule_date', '<=', $windowEnd->toDateString())
            ->where(function ($query) use ($studentId, $instructorId, $vehicleId) {
                $query->where('student_id', $studentId)
                    ->orWhere('instructor_id', $instructorId)
                    ->orWhere('training_vehicle_id', $vehicleId);
            })
            ->when($exceptScheduleId, fn ($query) => $query->whereKeyNot($exceptScheduleId))
            ->get();

        foreach ($schedules as $schedule) {
            $scheduleStart = $this->dateTimeFor($schedule->schedule_date, $schedule->start_time);
            $scheduleEnd = $this->dateTimeFor($schedule->schedule_date, $schedule->end_time);
            if ($this->intervalsOverlap($start, $end, $scheduleStart, $scheduleEnd)) {
                return true;
            }
        }

        $exams = SimulationExam::query()
            ->where('status', SimulationExam::STATUS_SCHEDULED)
            ->where('exam_at', '>=', $windowStart)
            ->where('exam_at', '<', $windowEnd)
            ->where(function ($query) use ($studentId, $instructorId, $vehicleId) {
                $query->where('student_id', $studentId)
                    ->orWhere('instructor_id', $instructorId)
                    ->orWhere('training_vehicle_id', $vehicleId);
            })
            ->get();

        foreach ($exams as $exam) {
            $examStart = $exam->exam_at;
            $examEnd = $examStart->copy()->addSeconds(
                (int) round((float) $exam->duration_hours * 3600),
            );
            if ($this->intervalsOverlap($start, $end, $examStart, $examEnd)) {
                return true;
            }
        }

        return false;
    }

    private function intervalsOverlap(
        CarbonInterface $firstStart,
        CarbonInterface $firstEnd,
        CarbonInterface $secondStart,
        CarbonInterface $secondEnd,
    ): bool {
        return $firstStart < $secondEnd && $firstEnd > $secondStart;
    }

    private function reserveHours(
        Student $student,
        TrainingVehicle $vehicle,
        CarbonInterface $useDate,
        int $hoursToReserve,
    ): StudentPackage {
        $packages = StudentPackage::query()
            ->with('hourPackage')
            ->where('student_id', $student->id)
            ->where('status', StudentPackage::STATUS_ACTIVE)
            ->where('remaining_hours', '>=', $this->fromUnits($hoursToReserve))
            ->where(function ($query) use ($useDate) {
                $query->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', $useDate->toDateString());
            })
            ->whereHas('hourPackage', function ($query) use ($vehicle) {
                $query->whereIn('transmission_supported', [
                    $vehicle->transmission_type,
                    HourPackage::TRANSMISSION_BOTH,
                ]);
            })
            ->orderBy('expires_at')
            ->lockForUpdate()
            ->get();

        foreach ($packages as $package) {
            if ($this->toUnits((float) $package->remaining_hours) >= $hoursToReserve) {
                $this->consumeHours($student, $package, $hoursToReserve);

                return $package->refresh();
            }
        }

        throw new DomainException('Tidak ada paket aktif yang cukup dan sesuai dengan transmisi kendaraan.');
    }

    private function consumeHours(Student $student, StudentPackage $package, int $hours): void
    {
        $packageRemaining = $this->toUnits((float) $package->remaining_hours);
        if ($packageRemaining < $hours) {
            throw new DomainException('Sisa kuota paket jam tidak mencukupi.');
        }

        $package->used_hours = $this->fromUnits(
            $this->toUnits((float) $package->used_hours) + $hours,
        );
        $package->remaining_hours = $this->fromUnits($packageRemaining - $hours);
        if ($packageRemaining === $hours) {
            $package->status = StudentPackage::STATUS_EXHAUSTED;
        }
        $package->save();

        $this->syncStudentRemainingHours($student);
    }

    private function restoreHours(Student $student, StudentPackage $package, float $hours): void
    {
        $units = $this->toUnits($hours);
        $package->used_hours = $this->fromUnits(max(0, $this->toUnits((float) $package->used_hours) - $units));
        $package->remaining_hours = $this->fromUnits(
            $this->toUnits((float) $package->remaining_hours) + $units,
        );

        if ($package->expires_at !== null && $package->expires_at->lt(Carbon::today())) {
            $package->status = StudentPackage::STATUS_EXPIRED;
        } else {
            $package->status = StudentPackage::STATUS_ACTIVE;
        }
        $package->save();
        $this->syncStudentRemainingHours($student);
    }

    private function syncStudentRemainingHours(Student $student): void
    {
        $activePackages = StudentPackage::query()
            ->where('student_id', $student->id)
            ->where('status', StudentPackage::STATUS_ACTIVE)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', Carbon::today()->toDateString());
            })
            ->get(['remaining_hours']);
        $remainingUnits = $activePackages->sum(
            fn (StudentPackage $package) => $this->toUnits((float) $package->remaining_hours),
        );

        $student->remaining_hours = $this->fromUnits($remainingUnits);
        $student->save();
    }

    private function assertPackageSupportsVehicle(
        StudentPackage $package,
        Student $student,
        TrainingVehicle $vehicle,
        CarbonInterface $useDate,
    ): void {
        if ($package->student_id !== $student->id
            || ($package->expires_at !== null && $package->expires_at->lt($useDate->toDateString()))
            || ! in_array($package->hourPackage->transmission_supported, [
                $vehicle->transmission_type,
                HourPackage::TRANSMISSION_BOTH,
            ], true)) {
            throw new DomainException('Paket siswa tidak berlaku untuk tanggal atau transmisi kendaraan ini.');
        }
    }

    private function dateTimeFor(CarbonInterface $date, string $time): Carbon
    {
        $parsedTime = $this->parseTime($time);

        return Carbon::parse(
            $date->toDateString().' '.$parsedTime->format('H:i:s'),
            $date->getTimezone(),
        );
    }

    private function validateDuration(float $hours): float
    {
        if (! is_finite($hours) || $hours < 0.5 || $hours > 4) {
            throw new InvalidArgumentException('Durasi harus antara 0,5 dan 4 jam.');
        }

        return $hours;
    }

    private function toUnits(float $hours): int
    {
        if (! is_finite($hours) || $hours < 0) {
            throw new DomainException('Kuota jam harus berupa nilai positif yang valid.');
        }

        return (int) round($hours * 100);
    }

    private function fromUnits(int $units): float
    {
        return $units / 100;
    }

    private function parseTime(string $time): DateTimeImmutable
    {
        foreach (['!H:i', '!H:i:s'] as $format) {
            $parsed = DateTimeImmutable::createFromFormat($format, $time);
            $errors = DateTimeImmutable::getLastErrors();

            if ($parsed !== false && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))) {
                return $parsed;
            }
        }

        throw new InvalidArgumentException('Format waktu harus HH:MM atau HH:MM:SS.');
    }
}
