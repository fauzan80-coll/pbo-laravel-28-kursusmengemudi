<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveTrainingVehicleRequest;
use App\Http\Requests\SaveVehicleMaintenanceRequest;
use App\Models\TrainingVehicle;
use App\Models\VehicleMaintenance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TrainingVehicleController extends Controller
{
    public function index(\Illuminate\Http\Request $request): View
    {
        $vehicles = TrainingVehicle::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->input('search'));
                $query->where(function ($query) use ($search) {
                    $query->where('unit_name', 'like', "%{$search}%")
                        ->orWhere('plate_number', 'like', "%{$search}%")
                        ->orWhere('make_and_model', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('transmission'), fn ($query) => $query->where('transmission_type', $request->input('transmission')))
            ->orderBy('unit_name')
            ->paginate(10)
            ->withQueryString();

        return view('training-vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('training-vehicles.form', ['vehicle' => new TrainingVehicle]);
    }

    public function show(TrainingVehicle $trainingVehicle): View
    {
        $trainingVehicle->load([
            'practiceSchedules.student',
            'practiceSchedules.instructor',
            'simulationExams.student',
            'simulationExams.instructor',
            'maintenances',
        ]);

        return view('training-vehicles.show', ['vehicle' => $trainingVehicle]);
    }

    public function storeMaintenance(SaveVehicleMaintenanceRequest $request, TrainingVehicle $trainingVehicle): RedirectResponse
    {
        $trainingVehicle->maintenances()->create($request->validated());
        $trainingVehicle->update(['status' => TrainingVehicle::STATUS_MAINTENANCE]);

        return redirect()->route('training-vehicles.show', $trainingVehicle)
            ->with('success', 'Riwayat perawatan kendaraan berhasil ditambahkan.');
    }

    public function completeMaintenance(TrainingVehicle $trainingVehicle, VehicleMaintenance $maintenance): RedirectResponse
    {
        abort_unless($maintenance->training_vehicle_id === $trainingVehicle->id, 404);

        $maintenance->update(['completed_at' => now()]);
        $trainingVehicle->update(['status' => TrainingVehicle::STATUS_AVAILABLE]);

        return redirect()->route('training-vehicles.show', $trainingVehicle)
            ->with('success', 'Perawatan kendaraan telah selesai.');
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
