<?php

namespace Tests\Feature;

use App\Models\Instructor;
use App\Models\SimulationExam;
use App\Models\Student;
use App\Models\TrainingVehicle;
use Carbon\Carbon;
use Database\Seeders\DrivingSchoolSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DrivingSchoolPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::query()->create([
            'name' => 'Administrator',
            'email' => 'admin@example.test',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]));
    }

    public function test_dashboard_and_primary_management_pages_render(): void
    {
        $this->seed(DrivingSchoolSeeder::class);
        $student = Student::query()->firstOrFail();
        $vehicle = TrainingVehicle::query()->firstOrFail();
        $exam = SimulationExam::query()->create([
            'student_id' => $student->id,
            'instructor_id' => $student->practiceSchedules()->first()->instructor_id,
            'training_vehicle_id' => $vehicle->id,
            'exam_at' => now()->addDay()->setTime(10, 0),
            'duration_hours' => 1,
            'status' => SimulationExam::STATUS_SCHEDULED,
        ]);

        $routes = [
            route('dashboard'),
            route('students.index'),
            route('students.create'),
            route('students.show', $student),
            route('students.edit', $student),
            route('instructors.index'),
            route('instructors.create'),
            route('instructors.edit', $student->practiceSchedules()->first()->instructor_id),
            route('training-vehicles.index'),
            route('training-vehicles.create'),
            route('training-vehicles.show', $vehicle),
            route('training-vehicles.edit', $vehicle),
            route('hour-packages.index'),
            route('hour-packages.create'),
            route('hour-packages.edit', $student->packages()->first()->hour_package_id),
            route('practice-schedules.index'),
            route('practice-schedules.create'),
            route('simulation-exams.index'),
            route('simulation-exams.create'),
            route('simulation-exams.result.edit', $exam),
        ];

        foreach ($routes as $route) {
            $this->get($route)->assertOk();
        }
    }

    public function test_home_page_has_navigation_to_all_primary_sections(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('students.index'))
            ->assertSee(route('instructors.index'))
            ->assertSee(route('training-vehicles.index'))
            ->assertSee(route('hour-packages.index'))
            ->assertSee(route('practice-schedules.index'))
            ->assertSee(route('simulation-exams.index'))
            ->assertSee(route('business-profile'))
            ->assertSee('Akses cepat')
            ->assertSee('data-theme-toggle', false)
            ->assertDontSee('Jadwal praktik mendatang');
    }

    public function test_member_dashboard_has_dark_mode_toggle(): void
    {
        $member = User::query()->create([
            'name' => 'Member',
            'email' => 'member@example.test',
            'password' => Hash::make('member123'),
            'role' => 'member',
        ]);
        $this->actingAs($member);

        $this->get(route('member.dashboard'))
            ->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee('theme.js');
    }

    public function test_business_profile_is_public_and_shows_pringsewu_address(): void
    {
        $this->post(route('logout'));

        $this->get(route('business-profile'))
            ->assertOk()
            ->assertSee('DRIVE MASTER')
            ->assertSee('Gang Pisang, Pringsewu, Kabupaten Pringsewu, Lampung, Indonesia')
            ->assertSee('google.com/maps?q=Gang%20Pisang%2C%20Pringsewu%2C%20Lampung')
            ->assertSee(route('login.member'));
    }

    public function test_training_vehicles_can_be_searched_and_filtered(): void
    {
        $this->seed(DrivingSchoolSeeder::class);

        $this->get(route('training-vehicles.index', [
            'search' => 'D 1234',
            'status' => 'available',
            'transmission' => 'manual',
        ]))
            ->assertOk()
            ->assertSee('Toyota Avanza')
            ->assertSee('D 1234 ABC');
    }

    public function test_vehicle_maintenance_can_be_recorded_and_completed(): void
    {
        $this->seed(DrivingSchoolSeeder::class);
        $vehicle = TrainingVehicle::query()->where('plate_number', 'D 1234 ABC')->firstOrFail();

        $this->post(route('training-vehicles.maintenances.store', $vehicle), [
            'maintenance_type' => 'Ganti oli',
            'maintenance_date' => '2026-12-16',
            'cost' => 500000,
            'odometer' => 45000,
            'notes' => 'Oli mesin dan filter',
        ])
            ->assertRedirect(route('training-vehicles.show', $vehicle))
            ->assertSessionHas('success');

        $maintenance = $vehicle->maintenances()->firstOrFail();
        $this->assertSame(TrainingVehicle::STATUS_MAINTENANCE, $vehicle->fresh()->status);

        $this->patch(route('training-vehicles.maintenances.complete', [$vehicle, $maintenance]))
            ->assertRedirect(route('training-vehicles.show', $vehicle))
            ->assertSessionHas('success');

        $this->assertNotNull($maintenance->fresh()->completed_at);
        $this->assertSame(TrainingVehicle::STATUS_AVAILABLE, $vehicle->fresh()->status);
    }

    public function test_students_can_purchase_a_package_and_practice_form_reports_conflicts(): void
    {
        $this->seed(DrivingSchoolSeeder::class);
        $student = Student::query()->where('email', 'nadia.putri@example.test')->firstOrFail();
        $package = $student->packages()->firstOrFail()->hourPackage;

        $this->post(route('students.packages.store', $student), [
            'hour_package_id' => $package->id,
        ])->assertRedirect(route('students.show', $student))
            ->assertSessionHas('success');

        $instructor = Instructor::query()->where('license_number', 'SIM-BDG-00128')->firstOrFail();
        $vehicle = TrainingVehicle::query()->where('plate_number', 'D 1234 ABC')->firstOrFail();
        $date = Carbon::today()->addDays(5);

        $this->post(route('practice-schedules.store'), [
            'student_id' => $student->id,
            'instructor_id' => $instructor->id,
            'training_vehicle_id' => $vehicle->id,
            'schedule_date' => $date->toDateString(),
            'start_time' => '09:00',
            'end_time' => '11:00',
            'notes' => 'Latihan perkotaan',
        ])->assertRedirect(route('practice-schedules.index'))
            ->assertSessionHas('success');

        $otherStudent = Student::query()->where('email', 'rizky.pratama@example.test')->firstOrFail();
        $this->from(route('simulation-exams.create'))
            ->post(route('simulation-exams.store'), [
                'student_id' => $otherStudent->id,
                'instructor_id' => $instructor->id,
                'training_vehicle_id' => $vehicle->id,
                'exam_at' => $date->copy()->setTime(10, 0)->format('Y-m-d\TH:i'),
                'duration_hours' => 1,
            ])
            ->assertRedirect(route('simulation-exams.create'))
            ->assertSessionHasErrors('exam');
    }

    public function test_simulation_exam_can_be_scheduled_and_evaluated_from_the_web_flow(): void
    {
        $this->seed(DrivingSchoolSeeder::class);
        $student = Student::query()->where('email', 'siti.rahmawati@example.test')->firstOrFail();
        $instructor = Instructor::query()->where('license_number', 'SIM-BDG-00145')->firstOrFail();
        $vehicle = TrainingVehicle::query()->where('plate_number', 'D 1890 GHI')->firstOrFail();

        $this->post(route('simulation-exams.store'), [
            'student_id' => $student->id,
            'instructor_id' => $instructor->id,
            'training_vehicle_id' => $vehicle->id,
            'exam_at' => Carbon::today()->addDays(5)->setTime(10, 0)->format('Y-m-d\TH:i'),
            'duration_hours' => 1,
            'evaluator_notes' => 'Siapkan lintasan ujian.',
        ])->assertRedirect(route('simulation-exams.index'))
            ->assertSessionHas('success');

        $exam = SimulationExam::query()->where('student_id', $student->id)
            ->where('status', SimulationExam::STATUS_SCHEDULED)
            ->firstOrFail();

        $this->get(route('simulation-exams.result.edit', $exam))->assertOk();
        $this->patch(route('simulation-exams.result', $exam), [
            'score' => 88,
            'status' => SimulationExam::STATUS_PASSED,
            'evaluator_notes' => 'Kontrol kendaraan baik.',
        ])->assertRedirect(route('simulation-exams.index'))
            ->assertSessionHas('success');

        $this->assertSame(SimulationExam::STATUS_PASSED, $exam->fresh()->status);
    }
}
