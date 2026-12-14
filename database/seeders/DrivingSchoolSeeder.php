<?php

namespace Database\Seeders;

use App\Models\HourPackage;
use App\Models\Instructor;
use App\Models\PracticeSchedule;
use App\Models\SimulationExam;
use App\Models\Student;
use App\Models\StudentPackage;
use App\Models\TrainingVehicle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DrivingSchoolSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@drivemaster.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'nadia.putri@example.test'],
            [
                'name' => 'Nadia Putri',
                'password' => Hash::make('member123'),
                'role' => 'member',
            ]
        );

        $students = collect([
            [
                'name' => 'Nadia Putri',
                'phone' => '081234567801',
                'email' => 'nadia.putri@example.test',
                'address' => 'Jl. Melati No. 12, Bandung',
                'is_active' => true,
                'remaining_hours' => 8,
            ],
            [
                'name' => 'Rizky Pratama',
                'phone' => '081234567802',
                'email' => 'rizky.pratama@example.test',
                'address' => 'Jl. Kenanga No. 8, Bandung',
                'is_active' => true,
                'remaining_hours' => 5,
            ],
            [
                'name' => 'Siti Rahmawati',
                'phone' => '081234567803',
                'email' => 'siti.rahmawati@example.test',
                'address' => 'Jl. Cempaka No. 21, Cimahi',
                'is_active' => true,
                'remaining_hours' => 12,
            ],
        ])->mapWithKeys(fn (array $attributes) => [
            $attributes['email'] => Student::query()->updateOrCreate(
                ['email' => $attributes['email']],
                $attributes,
            ),
        ]);

        $instructors = collect([
            [
                'name' => 'Budi Santoso',
                'phone' => '081298765401',
                'license_number' => 'SIM-BDG-00128',
                'certification' => 'Instruktur Mengemudi Bersertifikat',
                'transmission_specialization' => Instructor::SPECIALIZATION_MANUAL,
                'is_active' => true,
            ],
            [
                'name' => 'Dewi Anggraini',
                'phone' => '081298765402',
                'license_number' => 'SIM-BDG-00145',
                'certification' => 'Instruktur Mengemudi Bersertifikat',
                'transmission_specialization' => Instructor::SPECIALIZATION_AUTOMATIC,
                'is_active' => true,
            ],
            [
                'name' => 'Agus Firmansyah',
                'phone' => '081298765403',
                'license_number' => 'SIM-BDG-00161',
                'certification' => 'Instruktur Mengemudi Senior',
                'transmission_specialization' => Instructor::SPECIALIZATION_BOTH,
                'is_active' => true,
            ],
        ])->mapWithKeys(fn (array $attributes) => [
            $attributes['license_number'] => Instructor::query()->updateOrCreate(
                ['license_number' => $attributes['license_number']],
                $attributes,
            ),
        ]);

        $vehicles = collect([
            [
                'plate_number' => 'D 1234 ABC',
                'unit_name' => 'Unit Manual 01',
                'make_and_model' => 'Toyota Avanza',
                'transmission_type' => 'manual',
                'year' => 2022,
                'status' => TrainingVehicle::STATUS_AVAILABLE,
                'hourly_rate' => 125000,
                'additional_hourly_charge' => 0,
            ],
            [
                'plate_number' => 'D 1567 DEF',
                'unit_name' => 'Unit Manual 02',
                'make_and_model' => 'Honda Brio Satya',
                'transmission_type' => 'manual',
                'year' => 2023,
                'status' => TrainingVehicle::STATUS_AVAILABLE,
                'hourly_rate' => 130000,
                'additional_hourly_charge' => 0,
            ],
            [
                'plate_number' => 'D 1890 GHI',
                'unit_name' => 'Unit Matic 01',
                'make_and_model' => 'Toyota Agya',
                'transmission_type' => 'automatic',
                'year' => 2024,
                'status' => TrainingVehicle::STATUS_AVAILABLE,
                'hourly_rate' => 140000,
                'additional_hourly_charge' => 15000,
            ],
        ])->mapWithKeys(fn (array $attributes) => [
            $attributes['plate_number'] => TrainingVehicle::query()->updateOrCreate(
                ['plate_number' => $attributes['plate_number']],
                $attributes,
            ),
        ]);

        $packages = collect([
            [
                'name' => 'Paket Dasar Manual 10 Jam',
                'hours' => 10,
                'price' => 1200000,
                'transmission_supported' => HourPackage::TRANSMISSION_MANUAL,
                'validity_days' => 60,
                'notes' => 'Sepuluh sesi latihan transmisi manual.',
            ],
            [
                'name' => 'Paket Intensif 15 Jam',
                'hours' => 15,
                'price' => 1950000,
                'transmission_supported' => HourPackage::TRANSMISSION_BOTH,
                'validity_days' => 90,
                'notes' => 'Dapat digunakan untuk kendaraan manual atau otomatis.',
            ],
            [
                'name' => 'Paket Matic 12 Jam',
                'hours' => 12,
                'price' => 1680000,
                'transmission_supported' => HourPackage::TRANSMISSION_AUTOMATIC,
                'validity_days' => 75,
                'notes' => 'Dua belas sesi latihan transmisi otomatis.',
            ],
        ])->mapWithKeys(fn (array $attributes) => [
            $attributes['name'] => HourPackage::query()->updateOrCreate(
                ['name' => $attributes['name']],
                $attributes,
            ),
        ]);

        $purchases = [
            [$students['nadia.putri@example.test'], $packages['Paket Dasar Manual 10 Jam'], 10, 2, 'active'],
            [$students['rizky.pratama@example.test'], $packages['Paket Intensif 15 Jam'], 15, 10, 'active'],
            [$students['siti.rahmawati@example.test'], $packages['Paket Matic 12 Jam'], 12, 0, 'active'],
        ];

        foreach ($purchases as [$student, $package, $total, $used, $status]) {
            $purchasedAt = now()->subDays(12)->toDateString();
            $studentPackage = StudentPackage::query()
                ->where('student_id', $student->id)
                ->where('hour_package_id', $package->id)
                ->whereDate('purchased_at', $purchasedAt)
                ->first() ?? new StudentPackage([
                    'student_id' => $student->id,
                    'hour_package_id' => $package->id,
                    'purchased_at' => $purchasedAt,
                ]);
            $studentPackage->fill([
                'expires_at' => Carbon::parse($purchasedAt)->addDays($package->validity_days)->toDateString(),
                'total_hours' => $total,
                'used_hours' => $used,
                'remaining_hours' => $total - $used,
                'status' => $status,
            ])->save();
        }

        $schedules = [
            [
                'student_id' => $students['nadia.putri@example.test']->id,
                'instructor_id' => $instructors['SIM-BDG-00128']->id,
                'training_vehicle_id' => $vehicles['D 1234 ABC']->id,
                'schedule_date' => now()->subDays(3)->toDateString(),
                'start_time' => '09:00',
                'end_time' => '11:00',
                'duration_hours' => 2,
                'status' => PracticeSchedule::STATUS_COMPLETED,
                'notes' => 'Latihan dasar kopling dan perpindahan gigi.',
            ],
            [
                'student_id' => $students['rizky.pratama@example.test']->id,
                'instructor_id' => $instructors['SIM-BDG-00161']->id,
                'training_vehicle_id' => $vehicles['D 1567 DEF']->id,
                'schedule_date' => now()->addDays(1)->toDateString(),
                'start_time' => '09:00',
                'end_time' => '11:00',
                'duration_hours' => 2,
                'status' => PracticeSchedule::STATUS_SCHEDULED,
                'notes' => 'Latihan parkir paralel dan tanjakan.',
            ],
            [
                'student_id' => $students['siti.rahmawati@example.test']->id,
                'instructor_id' => $instructors['SIM-BDG-00145']->id,
                'training_vehicle_id' => $vehicles['D 1890 GHI']->id,
                'schedule_date' => now()->addDays(2)->toDateString(),
                'start_time' => '13:00',
                'end_time' => '15:00',
                'duration_hours' => 2,
                'status' => PracticeSchedule::STATUS_SCHEDULED,
                'notes' => 'Pengenalan kendaraan otomatis dan latihan jalan raya.',
            ],
        ];

        foreach ($schedules as $attributes) {
            $schedule = PracticeSchedule::query()
                ->where('student_id', $attributes['student_id'])
                ->whereDate('schedule_date', $attributes['schedule_date'])
                ->whereTime('start_time', '=', Carbon::parse($attributes['start_time'])->format('H:i:s'))
                ->first() ?? new PracticeSchedule([
                    'student_id' => $attributes['student_id'],
                    'schedule_date' => $attributes['schedule_date'],
                    'start_time' => $attributes['start_time'],
                ]);
            $schedule->fill($attributes)->save();
        }

        $exams = [
            [
                'student_id' => $students['nadia.putri@example.test']->id,
                'instructor_id' => $instructors['SIM-BDG-00128']->id,
                'training_vehicle_id' => $vehicles['D 1234 ABC']->id,
                'exam_at' => now()->subDays(2)->setTime(10, 0),
                'duration_hours' => 1,
                'score' => 86,
                'status' => SimulationExam::STATUS_PASSED,
                'evaluator_notes' => 'Kontrol kendaraan baik; perlu meningkatkan pemeriksaan spion.',
            ],
            [
                'student_id' => $students['rizky.pratama@example.test']->id,
                'instructor_id' => $instructors['SIM-BDG-00161']->id,
                'training_vehicle_id' => $vehicles['D 1567 DEF']->id,
                'exam_at' => now()->subDays(1)->setTime(13, 30),
                'duration_hours' => 1,
                'score' => 68,
                'status' => SimulationExam::STATUS_FAILED,
                'evaluator_notes' => 'Perlu latihan tambahan untuk parkir dan menjaga jarak aman.',
            ],
        ];

        foreach ($exams as $attributes) {
            SimulationExam::query()->updateOrCreate(
                [
                    'student_id' => $attributes['student_id'],
                    'exam_at' => $attributes['exam_at'],
                ],
                $attributes,
            );
        }
    }
}
