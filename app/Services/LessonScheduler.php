<?php

namespace App\Services;

use App\Domain\Scheduling\LessonSchedulerInterface;
use App\Models\Instructor;
use App\Models\PracticeSchedule;
use App\Models\TrainingVehicle;
use Carbon\CarbonInterface;
use DateTimeImmutable;
use DomainException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LessonScheduler implements LessonSchedulerInterface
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
        $this->calculateDurationHours($startTime, $endTime);

        return ! PracticeSchedule::query()
            ->whereDate('schedule_date', $date->toDateString())
            ->where('status', PracticeSchedule::STATUS_SCHEDULED)
            ->whereTime('start_time', '<', $this->parseTime($endTime)->format('H:i:s'))
            ->whereTime('end_time', '>', $this->parseTime($startTime)->format('H:i:s'))
            ->where(function ($query) use ($studentId, $instructorId, $vehicleId) {
                $query->where('student_id', $studentId)
                    ->orWhere('instructor_id', $instructorId)
                    ->orWhere('training_vehicle_id', $vehicleId);
            })
            ->when($exceptScheduleId, fn ($query) => $query->whereKeyNot($exceptScheduleId))
            ->exists();
    }

    public function calculateDurationHours(string $startTime, string $endTime): float
    {
        $start = $this->parseTime($startTime);
        $end = $this->parseTime($endTime);

        if ($end <= $start) {
            throw new InvalidArgumentException('Jam selesai harus setelah jam mulai pada hari yang sama.');
        }

        $duration = ($end->getTimestamp() - $start->getTimestamp()) / 3600;

        if ($duration < 0.5 || $duration > 4) {
            throw new InvalidArgumentException('Durasi latihan harus antara 0,5 dan 4 jam.');
        }

        return $duration;
    }

    public function assignResources(
        int $scheduleId,
        int $instructorId,
        int $vehicleId,
    ): PracticeSchedule {
        return DB::transaction(function () use ($scheduleId, $instructorId, $vehicleId) {
            $schedule = PracticeSchedule::query()->lockForUpdate()->findOrFail($scheduleId);
            $instructor = Instructor::query()->findOrFail($instructorId);
            $vehicle = TrainingVehicle::query()->findOrFail($vehicleId);

            if (! $instructor->is_active || $vehicle->status !== TrainingVehicle::STATUS_AVAILABLE) {
                throw new DomainException('Instruktur dan kendaraan harus berstatus aktif/tersedia.');
            }

            if ($instructor->transmission_specialization !== Instructor::SPECIALIZATION_BOTH
                && $instructor->transmission_specialization !== $vehicle->transmission_type) {
                throw new DomainException('Spesialisasi transmisi instruktur tidak sesuai dengan kendaraan.');
            }

            $duration = $this->calculateDurationHours($schedule->start_time, $schedule->end_time);
            $available = $this->isSlotAvailable(
                $schedule->student_id,
                $instructor->id,
                $vehicle->id,
                $schedule->schedule_date,
                $schedule->start_time,
                $schedule->end_time,
                $schedule->id,
            );

            if (! $available) {
                throw new DomainException('Siswa, instruktur, atau kendaraan sudah memiliki jadwal pada slot tersebut.');
            }

            $schedule->instructor()->associate($instructor);
            $schedule->trainingVehicle()->associate($vehicle);
            $schedule->duration_hours = $duration;
            $schedule->save();

            return $schedule->refresh();
        });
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
