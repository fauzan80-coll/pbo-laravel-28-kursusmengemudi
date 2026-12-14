<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveInstructorRequest;
use App\Models\Instructor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function index(): View
    {
        return view('instructors.index', [
            'instructors' => Instructor::query()->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('instructors.form', ['instructor' => new Instructor]);
    }

    public function store(SaveInstructorRequest $request): RedirectResponse
    {
        Instructor::query()->create($request->validated());

        return redirect()->route('instructors.index')->with('success', 'Data instruktur berhasil ditambahkan.');
    }

    public function edit(Instructor $instructor): View
    {
        return view('instructors.form', compact('instructor'));
    }

    public function update(SaveInstructorRequest $request, Instructor $instructor): RedirectResponse
    {
        $instructor->update($request->validated());

        return redirect()->route('instructors.index')->with('success', 'Data instruktur berhasil diperbarui.');
    }

    public function destroy(Instructor $instructor): RedirectResponse
    {
        if ($instructor->practiceSchedules()->exists() || $instructor->simulationExams()->exists()) {
            throw ValidationException::withMessages([
                'instructor' => 'Instruktur memiliki riwayat jadwal sehingga tidak dapat dihapus.',
            ]);
        }

        $instructor->delete();

        return redirect()->route('instructors.index')->with('success', 'Data instruktur berhasil dihapus.');
    }
}
