<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\PracticeSchedule;
use App\Models\SimulationExam;
use App\Models\Student;
use App\Models\TrainingVehicle;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $upcomingSchedules = PracticeSchedule::query()
            ->with(['student', 'instructor', 'trainingVehicle'])
            ->where('status', PracticeSchedule::STATUS_SCHEDULED)
            ->whereDate('schedule_date', '>=', Carbon::today())
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        $recentExams = SimulationExam::query()
            ->with(['student', 'instructor', 'trainingVehicle'])
            ->orderByDesc('exam_at')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'metrics' => [
                'students' => Student::query()->where('is_active', true)->count(),
                'instructors' => Instructor::query()->where('is_active', true)->count(),
                'vehicles' => TrainingVehicle::query()
                    ->where('status', TrainingVehicle::STATUS_AVAILABLE)
                    ->count(),
                'remaining_hours' => Student::query()->sum('remaining_hours'),
            ],
            'upcomingSchedules' => $upcomingSchedules,
            'recentExams' => $recentExams,
        ]);
    }
}
