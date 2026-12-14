<?php

namespace App\Http\Controllers;

use App\Domain\Scheduling\LessonSchedulerInterface;
use App\Http\Requests\StoreSimulationExamRequest;
use App\Http\Requests\StoreSimulationExamResultRequest;
use App\Models\Instructor;
use App\Models\SimulationExam;
use App\Models\Student;
use App\Models\TrainingVehicle;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use InvalidArgumentException;

class SimulationExamController extends Controller
{
    public function __construct(private readonly LessonSchedulerInterface $scheduler) {}

    public function index(): View
    {
        return view('simulation-exams.index', [
            'exams' => SimulationExam::query()
                ->with(['student', 'instructor', 'trainingVehicle'])
                ->orderByDesc('exam_at')
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('simulation-exams.form', [
            'students' => Student::query()->where('is_active', true)->orderBy('name')->get(),
            'instructors' => Instructor::query()->where('is_active', true)->orderBy('name')->get(),
            'vehicles' => TrainingVehicle::query()
                ->where('status', TrainingVehicle::STATUS_AVAILABLE)
                ->orderBy('unit_name')
                ->get(),
        ]);
    }

    public function store(StoreSimulationExamRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $this->scheduler->scheduleExam(
                (int) $data['student_id'],
                (int) $data['instructor_id'],
                (int) $data['training_vehicle_id'],
                Carbon::createFromFormat('Y-m-d\TH:i', $data['exam_at']),
                (float) ($data['duration_hours'] ?? 1),
                $data['evaluator_notes'] ?? null,
            );
        } catch (DomainException|InvalidArgumentException $exception) {
            throw ValidationException::withMessages(['exam' => $exception->getMessage()]);
        }

        return redirect()->route('simulation-exams.index')
            ->with('success', 'Ujian simulasi berhasil dijadwalkan dan kuota jam telah dipesan.');
    }

    public function editResult(SimulationExam $simulationExam): View
    {
        if ($simulationExam->status !== SimulationExam::STATUS_SCHEDULED) {
            throw ValidationException::withMessages(['exam' => 'Hasil hanya dapat dicatat untuk ujian terjadwal.']);
        }

        $simulationExam->load('student');

        return view('simulation-exams.result', compact('simulationExam'));
    }

    public function result(
        StoreSimulationExamResultRequest $request,
        SimulationExam $simulationExam,
    ): RedirectResponse {
        if ($simulationExam->status !== SimulationExam::STATUS_SCHEDULED) {
            throw ValidationException::withMessages(['exam' => 'Hasil hanya dapat dicatat untuk ujian terjadwal.']);
        }

        $simulationExam->update($request->validated());

        return redirect()->route('simulation-exams.index')->with('success', 'Hasil ujian berhasil disimpan.');
    }

    public function cancel(SimulationExam $simulationExam): RedirectResponse
    {
        try {
            $this->scheduler->cancelExam($simulationExam->id);
        } catch (DomainException $exception) {
            throw ValidationException::withMessages(['exam' => $exception->getMessage()]);
        }

        return redirect()->route('simulation-exams.index')
            ->with('success', 'Ujian dibatalkan; kuota paket diperbarui sesuai masa berlakunya.');
    }
}
