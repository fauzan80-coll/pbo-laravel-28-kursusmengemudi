<?php

namespace App\Http\Controllers;

use App\Domain\Scheduling\LessonSchedulerInterface;
use App\Http\Requests\PurchaseHourPackageRequest;
use App\Http\Requests\SaveStudentRequest;
use App\Models\HourPackage;
use App\Models\Student;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(private readonly LessonSchedulerInterface $scheduler) {}

    public function index(): View
    {
        return view('students.index', [
            'students' => Student::query()->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('students.form', ['student' => new Student]);
    }

    public function store(SaveStudentRequest $request): RedirectResponse
    {
        $student = Student::query()->create($request->validated());

        return redirect()->route('students.show', $student)
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Student $student): View
    {
        $student->load([
            'packages' => fn ($query) => $query->with('hourPackage')->orderByDesc('created_at'),
        ]);

        return view('students.show', [
            'student' => $student,
            'hourPackages' => HourPackage::query()->orderBy('name')->get(),
        ]);
    }

    public function purchasePackage(PurchaseHourPackageRequest $request, Student $student): RedirectResponse
    {
        try {
            $this->scheduler->purchasePackage(
                $student->id,
                (int) $request->validated('hour_package_id'),
            );
        } catch (DomainException $exception) {
            throw ValidationException::withMessages(['hour_package_id' => $exception->getMessage()]);
        }

        return redirect()->route('students.show', $student)
            ->with('success', 'Paket jam berhasil diaktifkan dan kuota siswa telah diperbarui.');
    }

    public function edit(Student $student): View
    {
        return view('students.form', ['student' => $student]);
    }

    public function update(SaveStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return redirect()->route('students.show', $student)
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        if ($student->packages()->exists()
            || $student->practiceSchedules()->exists()
            || $student->simulationExams()->exists()) {
            throw ValidationException::withMessages([
                'student' => 'Siswa memiliki riwayat paket atau jadwal sehingga tidak dapat dihapus.',
            ]);
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
