<?php

namespace Tests\Feature;

use App\Models\PracticeSchedule;
use App\Models\Student;
use App\Models\TrainingVehicle;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DrivingSchoolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberPracticeBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_book_for_their_own_student_profile_and_admin_sees_who_booked(): void
    {
        $this->seed(DrivingSchoolSeeder::class);
        $student = Student::query()->where('email', 'nadia.putri@example.test')->firstOrFail();
        $member = User::query()->where('email', $student->email)->firstOrFail();
        $otherStudent = Student::query()->where('email', 'rizky.pratama@example.test')->firstOrFail();
        $vehicle = TrainingVehicle::query()->where('plate_number', 'D 1234 ABC')->firstOrFail();

        $this->actingAs($member)
            ->get(route('member.bookings.create'))
            ->assertOk()
            ->assertSee('Booking latihan')
            ->assertSee('Unit Manual 01');

        $this->post(route('member.bookings.store'), [
            'student_id' => $otherStudent->id,
            'instructor_id' => $student->practiceSchedules()->first()->instructor_id,
            'training_vehicle_id' => $vehicle->id,
            'schedule_date' => Carbon::today()->addDays(10)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'notes' => 'Latihan parkir',
        ])
            ->assertRedirect(route('member.dashboard'))
            ->assertSessionHas('success');

        $booking = PracticeSchedule::query()
            ->whereDate('schedule_date', Carbon::today()->addDays(10)->toDateString())
            ->firstOrFail();
        $this->assertSame($student->id, $booking->student_id);
        $this->assertSame('6.00', $student->fresh()->remaining_hours);

        $admin = User::query()->where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)
            ->get(route('practice-schedules.index'))
            ->assertOk()
            ->assertSee('Siswa / pemesan')
            ->assertSee('Nadia Putri')
            ->assertSee('nadia.putri@example.test');
    }

    public function test_member_without_a_linked_student_cannot_book_a_session(): void
    {
        $this->seed(DrivingSchoolSeeder::class);
        $member = User::factory()->create(['role' => 'member']);
        $vehicle = TrainingVehicle::query()->where('plate_number', 'D 1234 ABC')->firstOrFail();
        $instructorId = Student::query()
            ->where('email', 'nadia.putri@example.test')
            ->firstOrFail()
            ->practiceSchedules()
            ->firstOrFail()
            ->instructor_id;
        $scheduleCount = PracticeSchedule::query()->count();

        $this->actingAs($member)
            ->get(route('member.bookings.create'))
            ->assertOk()
            ->assertSee('Akun belum terhubung dengan data siswa');

        $this->post(route('member.bookings.store'), [
            'instructor_id' => $instructorId,
            'training_vehicle_id' => $vehicle->id,
            'schedule_date' => Carbon::today()->addDays(10)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
        ])->assertSessionHasErrors('booking');

        $this->assertSame($scheduleCount, PracticeSchedule::query()->count());
    }
}
