<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HourPackageController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\PracticeScheduleController;
use App\Http\Controllers\SimulationExamController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TrainingVehicleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\MemberRegistrationController;
use App\Http\Controllers\MemberPracticeBookingController;
use App\Http\Controllers\MemberDashboardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/login', '/login/admin')->name('login');
Route::get('/login/admin', [LoginController::class, 'admin'])->name('login.admin');
Route::get('/login/member', [LoginController::class, 'member'])->name('login.member');
Route::get('/register/member', [MemberRegistrationController::class, 'create'])->name('register.member');
Route::post('/register/member', [MemberRegistrationController::class, 'store'])->name('register.member.store');
Route::view('/profil-usaha', 'business-profile')->name('business-profile');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:member'])->group(function () {
    Route::get('/member', MemberDashboardController::class)->name('member.dashboard');
    Route::get('/member/bookings/create', [MemberPracticeBookingController::class, 'create'])
        ->name('member.bookings.create');
    Route::post('/member/bookings', [MemberPracticeBookingController::class, 'store'])
        ->name('member.bookings.store');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
Route::get('/', DashboardController::class)->name('dashboard');

Route::resource('students', StudentController::class);
Route::post('/students/{student}/packages', [StudentController::class, 'purchasePackage'])
    ->name('students.packages.store');

Route::resource('instructors', InstructorController::class)->except('show');
Route::resource('training-vehicles', TrainingVehicleController::class);
Route::post('/training-vehicles/{training_vehicle}/maintenances', [TrainingVehicleController::class, 'storeMaintenance'])
    ->name('training-vehicles.maintenances.store');
Route::patch('/training-vehicles/{training_vehicle}/maintenances/{maintenance}/complete', [TrainingVehicleController::class, 'completeMaintenance'])
    ->name('training-vehicles.maintenances.complete');
Route::resource('hour-packages', HourPackageController::class)->except('show');

Route::resource('practice-schedules', PracticeScheduleController::class)
    ->only(['index', 'create', 'store']);
Route::patch('/practice-schedules/{practice_schedule}/complete', [PracticeScheduleController::class, 'complete'])
    ->name('practice-schedules.complete');
Route::patch('/practice-schedules/{practice_schedule}/cancel', [PracticeScheduleController::class, 'cancel'])
    ->name('practice-schedules.cancel');

Route::resource('simulation-exams', SimulationExamController::class)
    ->only(['index', 'create', 'store']);
Route::get('/simulation-exams/{simulation_exam}/result/edit', [SimulationExamController::class, 'editResult'])
    ->name('simulation-exams.result.edit');
Route::patch('/simulation-exams/{simulation_exam}/result', [SimulationExamController::class, 'result'])
    ->name('simulation-exams.result');
Route::patch('/simulation-exams/{simulation_exam}/cancel', [SimulationExamController::class, 'cancel'])
    ->name('simulation-exams.cancel');
});
