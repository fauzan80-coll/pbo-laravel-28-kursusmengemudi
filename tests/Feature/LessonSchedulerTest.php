<?php

namespace Tests\Feature;

use App\Domain\Scheduling\LessonSchedulerInterface;
use App\Domain\Vehicles\AutomaticCar;
use App\Domain\Vehicles\ManualCar;
use App\Domain\Vehicles\AutomaticCar as DomainAutomaticCar;
use App\Domain\Vehicles\ManualCar as DomainManualCar;
use App\Http\Requests\StorePracticeScheduleRequest;
use App\Http\Requests\StoreSimulationExamRequest;
use App\Models\HourPackage;
use App\Models\Instructor;
use App\Models\PracticeSchedule;
use App\Models\SimulationExam;
use App\Models\Student;
use App\Models\StudentPackage;
use App\Models\TrainingVehicle;
use App\Services\DrivingLessonSchedulerService;
use Carbon\Carbon;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use Tests\TestCase;

class LessonSchedulerTest extends TestCase
{
    use RefreshDatabase;

    public function test_scheduler_interface_is_bound_to_the_concrete_service(): void
    {
        $this->assertInstanceOf(
            DrivingLessonSchedulerService::class,
            $this->scheduler(),
        );
    }

    public function test_duration_is_validated_through_the_interface(): void
    {
        $scheduler = $this->scheduler();
        $this->assertSame(2.0, $scheduler->calculateDurationHours('09:00', '11:00'));

        $this->expectException(InvalidArgumentException::class);
        $scheduler->calculateDurationHours('11:00', '09:00');
    }

    public function test_a_zero_length_lesson_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->scheduler()->calculateDurationHours('09:00', '09:00');
    }

    public function test_package_purchase_adds_student_quota_and_creates_an_active_package(): void
    {
        [$student, , , $package] = $this->createResources();

        $studentPackage = $this->scheduler()->purchasePackage($student->id, $package->id);

        $this->assertSame(StudentPackage::STATUS_ACTIVE, $studentPackage->status);
        $this->assertSame('8.00', $studentPackage->remaining_hours);
        $this->assertSame('8.00', $student->fresh()->remaining_hours);
        $this->assertSame('0.00', $studentPackage->used_hours);
    }

    public function test_practice_booking_reserves_quota_and_cancellation_refunds_it(): void
    {
        [$student, $instructor, $vehicle, $package] = $this->createResources();
        $studentPackage = $this->scheduler()->purchasePackage($student->id, $package->id);
        $schedule = $this->scheduler()->scheduleLesson(
            $student->id,
            $instructor->id,
            $vehicle->id,
            Carbon::today()->addDays(3),
            '09:00',
            '11:00',
        );

        $this->assertSame('6.00', $student->fresh()->remaining_hours);
        $this->assertSame('6.00', $studentPackage->fresh()->remaining_hours);
        $this->assertSame('2.00', $studentPackage->fresh()->used_hours);
        $this->assertSame($studentPackage->id, $schedule->student_package_id);

        $this->scheduler()->cancelLesson($schedule->id);

        $this->assertSame(PracticeSchedule::STATUS_CANCELLED, $schedule->fresh()->status);
        $this->assertSame('8.00', $student->fresh()->remaining_hours);
        $this->assertSame('8.00', $studentPackage->fresh()->remaining_hours);
    }

    public function test_student_cannot_book_more_hours_than_their_active_package_contains(): void
    {
        [$student, $instructor, $vehicle] = $this->createResources();
        $package = $this->createPackage(HourPackage::TRANSMISSION_MANUAL, 1);
        $this->scheduler()->purchasePackage($student->id, $package->id);

        $this->expectException(DomainException::class);
        $this->scheduler()->scheduleLesson(
            $student->id,
            $instructor->id,
            $vehicle->id,
            Carbon::today()->addDays(3),
            '09:00',
            '11:00',
        );
    }

    public function test_using_the_exact_package_balance_exhausts_it_without_negative_quota(): void
    {
        [$student, $instructor, $vehicle] = $this->createResources();
        $package = $this->createPackage(HourPackage::TRANSMISSION_MANUAL, 1);
        $studentPackage = $this->scheduler()->purchasePackage($student->id, $package->id);

        $this->scheduler()->scheduleLesson(
            $student->id,
            $instructor->id,
            $vehicle->id,
            Carbon::today()->addDays(3),
            '09:00',
            '10:00',
        );

        $this->assertSame(StudentPackage::STATUS_EXHAUSTED, $studentPackage->fresh()->status);
        $this->assertSame('0.00', $studentPackage->fresh()->remaining_hours);
        $this->assertSame('0.00', $student->fresh()->remaining_hours);
    }

    public function test_package_transmission_must_match_the_selected_vehicle(): void
    {
        [$student, $instructor, $vehicle] = $this->createResources();
        $package = $this->createPackage(HourPackage::TRANSMISSION_AUTOMATIC);
        $this->scheduler()->purchasePackage($student->id, $package->id);

        $this->expectException(DomainException::class);
        $this->scheduler()->scheduleLesson(
            $student->id,
            $instructor->id,
            $vehicle->id,
            Carbon::today()->addDays(3),
            '09:00',
            '10:00',
        );
    }

    public function test_instructor_specialization_must_match_the_selected_vehicle(): void
    {
        [$student, $instructor, $vehicle, $package] = $this->createResources('automatic');
        $instructor->update([
            'transmission_specialization' => Instructor::SPECIALIZATION_MANUAL,
        ]);
        $this->scheduler()->purchasePackage($student->id, $package->id);

        $this->expectException(DomainException::class);
        $this->scheduler()->scheduleLesson(
            $student->id,
            $instructor->id,
            $vehicle->id,
            Carbon::today()->addDays(3),
            '09:00',
            '10:00',
        );
    }

    public function test_practice_and_simulation_exam_slots_block_each_other(): void
    {
        [$student, $instructor, $vehicle, $package] = $this->createResources();
        $this->scheduler()->purchasePackage($student->id, $package->id);
        $exam = $this->scheduler()->scheduleExam(
            $student->id,
            $instructor->id,
            $vehicle->id,
            Carbon::today()->addDays(3)->setTime(10, 0),
            1,
        );

        $this->assertSame(SimulationExam::STATUS_SCHEDULED, $exam->status);
        $this->assertFalse($this->scheduler()->isSlotAvailable(
            $student->id,
            $instructor->id,
            $vehicle->id,
            Carbon::today()->addDays(3),
            '10:30',
            '11:30',
        ));

        $this->expectException(DomainException::class);
        $this->scheduler()->scheduleLesson(
            $student->id,
            $instructor->id,
            $vehicle->id,
            Carbon::today()->addDays(3),
            '10:30',
            '11:30',
        );
    }

    public function test_back_to_back_practice_slots_do_not_conflict(): void
    {
        [$student, $instructor, $vehicle, $package] = $this->createResources();
        $this->scheduler()->purchasePackage($student->id, $package->id);
        $date = Carbon::today()->addDays(3);

        $this->scheduler()->scheduleLesson(
            $student->id,
            $instructor->id,
            $vehicle->id,
            $date,
            '09:00',
            '10:00',
        );
        $nextSchedule = $this->scheduler()->scheduleLesson(
            $student->id,
            $instructor->id,
            $vehicle->id,
            $date,
            '10:00',
            '11:00',
        );

        $this->assertSame(PracticeSchedule::STATUS_SCHEDULED, $nextSchedule->status);
    }

    public function test_exam_booking_detects_an_existing_practice_and_refunds_on_cancellation(): void
    {
        [$student, $instructor, $vehicle, $package] = $this->createResources();
        $studentPackage = $this->scheduler()->purchasePackage($student->id, $package->id);
        $schedule = $this->scheduler()->scheduleLesson(
            $student->id,
            $instructor->id,
            $vehicle->id,
            Carbon::today()->addDays(3),
            '09:00',
            '11:00',
        );
        $otherStudent = Student::query()->create([
            'name' => 'Siswa Kedua',
            'phone' => '081111111111',
            'address' => 'Bandung',
            'is_active' => true,
            'remaining_hours' => 0,
        ]);
        $this->scheduler()->purchasePackage($otherStudent->id, $package->id);

        try {
            $this->scheduler()->scheduleExam(
                $otherStudent->id,
                $instructor->id,
                $vehicle->id,
                Carbon::today()->addDays(3)->setTime(10, 0),
                1,
            );
            $this->fail('An exam must not overlap a practice using the same instructor or vehicle.');
        } catch (DomainException $exception) {
            $this->assertStringContainsString('jadwal', $exception->getMessage());
        }

        $this->scheduler()->cancelLesson($schedule->id);
        $this->assertSame('8.00', $studentPackage->fresh()->remaining_hours);
    }

    public function test_exam_booking_checks_shared_instructor_and_vehicle_independently(): void
    {
        [$student, $instructor, $vehicle, $package] = $this->createResources();
        $this->scheduler()->purchasePackage($student->id, $package->id);
        $date = Carbon::today()->addDays(3);
        $this->scheduler()->scheduleExam(
            $student->id,
            $instructor->id,
            $vehicle->id,
            $date->copy()->setTime(10, 0),
        );

        $otherStudent = Student::query()->create([
            'name' => 'Siswa Kedua',
            'phone' => '081111111111',
            'address' => 'Bandung',
            'is_active' => true,
            'remaining_hours' => 0,
        ]);
        $otherPackage = $this->createPackage(HourPackage::TRANSMISSION_MANUAL);
        $this->scheduler()->purchasePackage($otherStudent->id, $otherPackage->id);
        $otherInstructor = Instructor::query()->create([
            'name' => 'Instruktur Kedua',
            'phone' => '081111111112',
            'license_number' => 'SIM-BDG-'.fake()->unique()->numerify('#####'),
            'transmission_specialization' => Instructor::SPECIALIZATION_MANUAL,
            'is_active' => true,
        ]);
        $otherVehicle = TrainingVehicle::query()->create([
            'plate_number' => 'D '.fake()->unique()->numerify('####').' XYZ',
            'unit_name' => 'Unit Manual Lain',
            'make_and_model' => 'Honda Brio',
            'transmission_type' => 'manual',
            'year' => 2023,
            'status' => TrainingVehicle::STATUS_AVAILABLE,
            'hourly_rate' => 125000,
            'additional_hourly_charge' => 0,
        ]);

        $this->assertFalse($this->scheduler()->isSlotAvailable(
            $otherStudent->id,
            $instructor->id,
            $otherVehicle->id,
            $date,
            '10:30',
            '11:30',
        ));
        $this->assertFalse($this->scheduler()->isSlotAvailable(
            $otherStudent->id,
            $otherInstructor->id,
            $vehicle->id,
            $date,
            '10:30',
            '11:30',
        ));
    }

    public function test_cancelling_a_simulation_exam_restores_reserved_hours(): void
    {
        [$student, $instructor, $vehicle, $package] = $this->createResources();
        $studentPackage = $this->scheduler()->purchasePackage($student->id, $package->id);
        $exam = $this->scheduler()->scheduleExam(
            $student->id,
            $instructor->id,
            $vehicle->id,
            Carbon::today()->addDays(3)->setTime(10, 0),
            1,
        );

        $this->assertSame('7.00', $student->fresh()->remaining_hours);
        $this->scheduler()->cancelExam($exam->id);

        $this->assertSame(SimulationExam::STATUS_CANCELLED, $exam->fresh()->status);
        $this->assertSame('8.00', $student->fresh()->remaining_hours);
        $this->assertSame('8.00', $studentPackage->fresh()->remaining_hours);
    }

    public function test_practice_form_request_rejects_durations_shorter_than_half_an_hour(): void
    {
        [, $instructor, $vehicle] = $this->createResources();
        $request = new StorePracticeScheduleRequest;
        $request->merge([
            'instructor_id' => $instructor->id,
            'training_vehicle_id' => $vehicle->id,
            'schedule_date' => Carbon::tomorrow()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '09:15',
        ]);
        $validator = Validator::make($request->all(), $request->rules());
        $request->withValidator($validator);

        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('end_time', $validator->errors()->toArray());
    }

    public function test_exam_form_request_validates_date_and_duration(): void
    {
        [, $instructor, $vehicle] = $this->createResources();
        $request = new StoreSimulationExamRequest;
        $request->merge([
            'instructor_id' => $instructor->id,
            'training_vehicle_id' => $vehicle->id,
            'exam_at' => Carbon::tomorrow()->setTime(10, 0)->format('Y-m-d\TH:i'),
            'duration_hours' => 5,
        ]);
        $validator = Validator::make($request->all(), $request->rules());

        $this->assertFalse($validator->passes());
        $this->assertArrayHasKey('duration_hours', $validator->errors()->toArray());
        $this->assertArrayNotHasKey('exam_at', $validator->errors()->toArray());
    }

    public function test_vehicle_subclasses_report_transmission_and_calculate_rates(): void
    {
        $manual = new ManualCar('D 1234 ABC', 'Toyota Avanza', true, 125000);
        $automatic = new AutomaticCar('D 5678 DEF', 'Toyota Agya', true, 140000, 15000);

        $this->assertSame('manual', $manual->getTransmissionType());
        $this->assertSame(125000.0, $manual->calculateHourlyRate());
        $this->assertSame('automatic', $automatic->getTransmissionType());
        $this->assertSame(155000.0, $automatic->calculateHourlyRate());
    }

    public function test_eloquent_vehicle_maps_to_the_matching_domain_vehicle(): void
    {
        [, , $manualVehicle] = $this->createResources();
        $automaticVehicle = TrainingVehicle::query()->create([
            'plate_number' => 'D '.fake()->unique()->numerify('####').' XYZ',
            'unit_name' => 'Unit Otomatis',
            'make_and_model' => 'Toyota Agya',
            'transmission_type' => 'automatic',
            'year' => 2024,
            'status' => TrainingVehicle::STATUS_AVAILABLE,
            'hourly_rate' => 140000,
            'additional_hourly_charge' => 15000,
        ]);

        $this->assertInstanceOf(DomainManualCar::class, $manualVehicle->toDomainVehicle());
        $this->assertInstanceOf(DomainAutomaticCar::class, $automaticVehicle->toDomainVehicle());
        $this->assertSame(155000.0, $automaticVehicle->calculateHourlyRate());

        $automaticVehicle->update(['status' => TrainingVehicle::STATUS_MAINTENANCE]);
        $this->assertFalse($automaticVehicle->canBeUsedForSimulation());
    }

    private function scheduler(): LessonSchedulerInterface
    {
        return $this->app->make(LessonSchedulerInterface::class);
    }

    private function createResources(string $transmission = 'manual'): array
    {
        $student = Student::query()->create([
            'name' => 'Nadia Putri',
            'phone' => '081234567801',
            'address' => 'Bandung',
            'is_active' => true,
            'remaining_hours' => 0,
        ]);
        $instructor = Instructor::query()->create([
            'name' => 'Budi Santoso',
            'phone' => '081298765401',
            'license_number' => 'SIM-BDG-'.fake()->unique()->numerify('#####'),
            'certification' => 'Bersertifikat',
            'transmission_specialization' => $transmission,
            'is_active' => true,
        ]);
        $vehicle = TrainingVehicle::query()->create([
            'plate_number' => 'D '.fake()->unique()->numerify('####').' ABC',
            'unit_name' => 'Unit '.ucfirst($transmission),
            'make_and_model' => $transmission === 'manual' ? 'Toyota Avanza' : 'Toyota Agya',
            'transmission_type' => $transmission,
            'year' => 2022,
            'status' => TrainingVehicle::STATUS_AVAILABLE,
            'hourly_rate' => 125000,
            'additional_hourly_charge' => 0,
        ]);
        $package = $this->createPackage($transmission);

        return [$student, $instructor, $vehicle, $package];
    }

    private function createPackage(string $transmission, int $hours = 8): HourPackage
    {
        return HourPackage::query()->create([
            'name' => 'Paket '.fake()->unique()->numerify('###'),
            'hours' => $hours,
            'price' => 1000000,
            'transmission_supported' => $transmission,
            'validity_days' => 60,
            'notes' => 'Paket uji scheduler.',
        ]);
    }
}
