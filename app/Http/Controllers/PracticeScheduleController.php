<?php

namespace App\Http\Controllers;

use App\Domain\Scheduling\LessonSchedulerInterface;
use App\Http\Requests\StorePracticeScheduleRequest;
use App\Models\Instructor;
use App\Models\PracticeSchedule;
use App\Models\Student;
use App\Models\TrainingVehicle;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use InvalidArgumentException;

class PracticeScheduleController extends Controller
{
    public function __construct(private readonly LessonSchedulerInterface $scheduler) {}

    public function index(): View
    {
        return view('practice-schedules.index', [
            'schedules' => PracticeSchedule::query()
                ->with(['student', 'instructor', 'trainingVehicle'])
                ->orderByDesc('schedule_date')
                ->orderByDesc('start_time')
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('practice-schedules.form', [
            'students' => Student::query()->where('is_active', true)->orderBy('name')->get(),
            'instructors' => Instructor::query()->where('is_active', true)->orderBy('name')->get(),
            'vehicles' => TrainingVehicle::query()
                ->where('status', TrainingVehicle::STATUS_AVAILABLE)
                ->orderBy('unit_name')
                ->get(),
        ]);
    }

    public function store(StorePracticeScheduleRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $this->scheduler->scheduleLesson(
                (int) $data['student_id'],
                (int) $data['instructor_id'],
                (int) $data['training_vehicle_id'],
                Carbon::parse($data['schedule_date']),
                $data['start_time'],
                $data['end_time'],
                $data['notes'] ?? null,
            );
        } catch (DomainException|InvalidArgumentException $exception) {
            throw ValidationException::withMessages(['schedule' => $exception->getMessage()]);
        }

        return redirect()->route('practice-schedules.index')
            ->with('success', 'Jadwal praktik berhasil dibuat dan kuota jam telah dipesan.');
    }

    public function complete(PracticeSchedule $practiceSchedule): RedirectResponse
    {
        if ($practiceSchedule->status !== PracticeSchedule::STATUS_SCHEDULED) {
            throw ValidationException::withMessages(['schedule' => 'Hanya jadwal aktif yang dapat diselesaikan.']);
        }

        $practiceSchedule->update(['status' => PracticeSchedule::STATUS_COMPLETED]);

        return redirect()->route('practice-schedules.index')->with('success', 'Latihan ditandai selesai.');
    }

    public function cancel(PracticeSchedule $practiceSchedule): RedirectResponse
    {
        try {
            $this->scheduler->cancelLesson($practiceSchedule->id);
        } catch (DomainException $exception) {
            throw ValidationException::withMessages(['schedule' => $exception->getMessage()]);
        }

        return redirect()->route('practice-schedules.index')
            ->with('success', 'Jadwal dibatalkan; kuota paket diperbarui sesuai masa berlakunya.');
    }
}
