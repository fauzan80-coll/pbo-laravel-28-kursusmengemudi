<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use App\Models\SimulationExam;
use App\Models\Student;
use App\Models\TrainingVehicle;

class DashboardController extends Controller
{
    public function __invoke()
    {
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
            'recentExams' => $recentExams,
        ]);
    }
}
