<?php

namespace App\Http\Controllers;

use App\Models\PracticeSchedule;
use App\Models\SimulationExam;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $student = Student::query()
            ->where('email', $request->user()->email)
            ->first();

        return view('member.dashboard', [
            'student' => $student,
            'schedules' => $student
                ? PracticeSchedule::query()->with(['instructor', 'trainingVehicle'])
                    ->where('student_id', $student->id)
                    ->orderByDesc('schedule_date')
                    ->limit(5)
                    ->get()
                : collect(),
            'exams' => $student
                ? SimulationExam::query()->with(['instructor', 'trainingVehicle'])
                    ->where('student_id', $student->id)
                    ->orderByDesc('exam_at')
                    ->limit(5)
                    ->get()
                : collect(),
        ]);
    }
}
