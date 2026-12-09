<?php

namespace Tests\Feature;

use App\Models\Instructor;
use App\Models\PracticeSchedule;
use App\Models\Student;
use App\Models\TrainingVehicle;
use App\Services\LessonScheduler;
use Carbon\Carbon;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class LessonSchedulerTest extends TestCase
{
    use RefreshDatabase;

    public function test_duration_is_validated_and_adjacent_slots_do_not_conflict(): void
    {
        $scheduler = new LessonScheduler;
        $this->assertSame(2.0, $scheduler->calculateDurationHours('09:00', '11:00'));

        $this->expectException(InvalidArgumentException::class);
        $scheduler->calculateDurationHours('11:00', '09:00');
    }

    public function test_overlapping_resource_is_unavailable_but_adjacent_slot_is_available(): void
    {
        [$student, $instructor, $vehicle] = $this->createResources();
        $date = Carbon::parse('2026-12-10');
        $schedule = PracticeSchedule::query()->create([
            'student_id' => $student->id,
            'instructor_id' => $instructor->id,
            'training_vehicle_id' => $vehicle->id,
            'schedule_date' => $date,
            'start_time' => '09:00',
            'end_time' => '11:00',
            'duration_hours' => 2,
            'status' => PracticeSchedule::STATUS_SCHEDULED,
        ]);
        $scheduler = new LessonScheduler;

        $this->assertFalse($scheduler->isSlotAvailable(
            $student->id,
            $instructor->id,
            $vehicle->id,
            $date,
            '10:00',
            '12:00',
        ));
        $this->assertTrue($scheduler->isSlotAvailable(
            $student->id,
            $instructor->id,
            $vehicle->id,
            $date,
            '11:00',
            '13:00',
        ));

        $schedule->update(['status' => PracticeSchedule::STATUS_COMPLETED]);
        $this->assertTrue($scheduler->isSlotAvailable(
            $student->id,
            $instructor->id,
            $vehicle->id,
            $date,
            '10:00',
            '12:00',
        ));
    }

    public function test_resources_cannot_be_assigned_to_a_conflicting_schedule(): void
    {
        [$student, $instructor, $vehicle] = $this->createResources();
        $schedule = PracticeSchedule::query()->create([
            'student_id' => $student->id,
            'schedule_date' => '2026-12-10',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'duration_hours' => 2,
            'status' => PracticeSchedule::STATUS_SCHEDULED,
        ]);
        PracticeSchedule::query()->create([
            'student_id' => Student::query()->create([
                'name' => 'Siswa Lain',
                'phone' => '081111111111',
                'address' => 'Bandung',
                'is_active' => true,
                'remaining_hours' => 4,
            ])->id,
            'instructor_id' => $instructor->id,
            'training_vehicle_id' => $vehicle->id,
            'schedule_date' => '2026-12-10',
            'start_time' => '10:00',
            'end_time' => '12:00',
            'duration_hours' => 2,
            'status' => PracticeSchedule::STATUS_SCHEDULED,
        ]);

        $this->expectException(DomainException::class);
        (new LessonScheduler)->assignResources($schedule->id, $instructor->id, $vehicle->id);
    }

    private function createResources(): array
    {
        $student = Student::query()->create([
            'name' => 'Nadia Putri',
            'phone' => '081234567801',
            'address' => 'Bandung',
            'is_active' => true,
            'remaining_hours' => 8,
        ]);
        $instructor = Instructor::query()->create([
            'name' => 'Budi Santoso',
            'phone' => '081298765401',
            'license_number' => 'SIM-BDG-00128',
            'certification' => 'Bersertifikat',
            'transmission_specialization' => Instructor::SPECIALIZATION_MANUAL,
            'is_active' => true,
        ]);
        $vehicle = TrainingVehicle::query()->create([
            'plate_number' => 'D 1234 ABC',
            'unit_name' => 'Unit Manual 01',
            'make_and_model' => 'Toyota Avanza',
            'transmission_type' => 'manual',
            'year' => 2022,
            'status' => TrainingVehicle::STATUS_AVAILABLE,
            'hourly_rate' => 125000,
            'additional_hourly_charge' => 0,
        ]);

        return [$student, $instructor, $vehicle];
    }
}
