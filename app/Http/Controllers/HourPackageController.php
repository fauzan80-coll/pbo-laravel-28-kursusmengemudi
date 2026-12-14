<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveHourPackageRequest;
use App\Models\HourPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class HourPackageController extends Controller
{
    public function index(): View
    {
        return view('hour-packages.index', [
            'packages' => HourPackage::query()->orderBy('hours')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('hour-packages.form', ['hourPackage' => new HourPackage]);
    }

    public function store(SaveHourPackageRequest $request): RedirectResponse
    {
        HourPackage::query()->create($request->validated());

        return redirect()->route('hour-packages.index')->with('success', 'Paket jam berhasil ditambahkan.');
    }

    public function edit(HourPackage $hourPackage): View
    {
        return view('hour-packages.form', compact('hourPackage'));
    }

    public function update(SaveHourPackageRequest $request, HourPackage $hourPackage): RedirectResponse
    {
        $hourPackage->update($request->validated());

        return redirect()->route('hour-packages.index')->with('success', 'Paket jam berhasil diperbarui.');
    }

    public function destroy(HourPackage $hourPackage): RedirectResponse
    {
        if ($hourPackage->studentPackages()->exists()) {
            throw ValidationException::withMessages([
                'hour_package' => 'Paket sudah dimiliki siswa dan tidak dapat dihapus.',
            ]);
        }

        $hourPackage->delete();

        return redirect()->route('hour-packages.index')->with('success', 'Paket jam berhasil dihapus.');
    }
}
