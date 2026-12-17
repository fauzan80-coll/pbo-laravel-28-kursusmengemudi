<?php

namespace App\Http\Controllers;

use App\Domain\Scheduling\LessonSchedulerInterface;
use App\Http\Requests\StoreMemberPracticeBookingRequest;
use App\Models\Instructor;
use App\Models\PracticeSchedule;
use App\Models\Student;
use App\Models\StudentPackage;
use App\Models\TrainingVehicle;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use InvalidArgumentException;

class MemberPracticeBookingController extends Controller
{
    public function __construct(private readonly LessonSchedulerInterface $scheduler) {}

    public function create(Request $request): View
    {
        $student = $this->studentForMember($request);
        $hasUsablePackage = false;

        if ($student !== null && $student->is_active) {
            $hasUsablePackage = $student->packages()
                ->where('status', StudentPackage::STATUS_ACTIVE)
                ->where('remaining_hours', '>=', 0.5)
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhereDate('expires_at', '>=', Carbon::today()->toDateString());
                })
                ->exists();
        }

        return view('member.bookings.create', [
            'student' => $student,
            'hasUsablePackage' => $hasUsablePackage,
            'instructors' => Instructor::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'vehicles' => TrainingVehicle::query()
                ->where('status', TrainingVehicle::STATUS_AVAILABLE)
                ->orderBy('unit_name')
                ->get(),
        ]);
    }

    public function store(StoreMemberPracticeBookingRequest $request): RedirectResponse
    {
        $student = $this->studentForMember($request);
        if ($student === null || ! $student->is_active) {
            throw ValidationException::withMessages([
                'booking' => 'Akun Anda belum terhubung dengan data siswa aktif. Silakan hubungi admin.',
            ]);
        }

        $data = $request->validated();

        try {
            $this->scheduler->scheduleLesson(
                $student->id,
                (int) $data['instructor_id'],
                (int) $data['training_vehicle_id'],
                Carbon::parse($data['schedule_date']),
                $data['start_time'],
                $data['end_time'],
                $data['notes'] ?? null,
            );
        } catch (DomainException|InvalidArgumentException $exception) {
            throw ValidationException::withMessages(['booking' => $exception->getMessage()]);
        }

        return redirect()->route('member.dashboard')
            ->with('success', 'Booking latihan berhasil dibuat dan kuota jam telah dipesan.');
    }

    private function studentForMember(Request $request): ?Student
    {
        return Student::query()
            ->where('email', $request->user()->email)
            ->first();
    }
}
