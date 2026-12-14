<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveTrainingVehicleRequest;
use App\Models\TrainingVehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TrainingVehicleController extends Controller
{
    public function index(): View
    {
        return view('training-vehicles.index', [
            'vehicles' => TrainingVehicle::query()->orderBy('unit_name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('training-vehicles.form', ['vehicle' => new TrainingVehicle]);
    }

    public function store(SaveTrainingVehicleRequest $request): RedirectResponse
    {
        TrainingVehicle::query()->create($request->validated());

        return redirect()->route('training-vehicles.index')->with('success', 'Unit kendaraan berhasil ditambahkan.');
    }

    public function edit(TrainingVehicle $trainingVehicle): View
    {
        return view('training-vehicles.form', ['vehicle' => $trainingVehicle]);
    }

    public function update(SaveTrainingVehicleRequest $request, TrainingVehicle $trainingVehicle): RedirectResponse
    {
        $trainingVehicle->update($request->validated());

        return redirect()->route('training-vehicles.index')->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(TrainingVehicle $trainingVehicle): RedirectResponse
    {
        if ($trainingVehicle->practiceSchedules()->exists() || $trainingVehicle->simulationExams()->exists()) {
            throw ValidationException::withMessages([
                'vehicle' => 'Kendaraan memiliki riwayat jadwal sehingga tidak dapat dihapus.',
            ]);
        }

        $trainingVehicle->delete();

        return redirect()->route('training-vehicles.index')->with('success', 'Data kendaraan berhasil dihapus.');
    }
}
