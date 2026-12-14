@extends('layouts.app')

@php($editing = $vehicle->exists)
@section('title', $editing ? 'Edit kendaraan' : 'Tambah kendaraan')
@section('eyebrow', 'ARMADA KENDARAAN')

@section('content')
    <div class="page-heading">
        <div><h2>{{ $editing ? 'Perbarui unit kendaraan' : 'Unit kendaraan baru' }}</h2><p>Catat identitas, transmisi, dan tarif unit latihan.</p></div>
        <a class="button secondary" href="{{ route('training-vehicles.index') }}">Kembali</a>
    </div>
    <section class="card form-card">
        <div class="card-header"><div><h3>Informasi kendaraan</h3><p>Gunakan nomor plat yang unik dan status armada terkini.</p></div></div>
        <div class="card-body">
            <form method="POST" action="{{ $editing ? route('training-vehicles.update', $vehicle) : route('training-vehicles.store') }}">
                @csrf
                @if ($editing) @method('PUT') @endif
                <div class="form-grid">
                    <div class="field"><label for="unit_name">Nama unit *</label><input id="unit_name" name="unit_name" value="{{ old('unit_name', $vehicle->unit_name) }}" required placeholder="Unit Manual 01"></div>
                    <div class="field"><label for="plate_number">Nomor plat *</label><input id="plate_number" name="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" required placeholder="D 1234 ABC"></div>
                    <div class="field"><label for="make_and_model">Merek dan model *</label><input id="make_and_model" name="make_and_model" value="{{ old('make_and_model', $vehicle->make_and_model) }}" required placeholder="Toyota Avanza"></div>
                    <div class="field"><label for="transmission_type">Tipe transmisi *</label>
                        <select id="transmission_type" name="transmission_type" required>
                            @foreach (['manual' => 'Manual', 'automatic' => 'Otomatis'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('transmission_type', $vehicle->transmission_type) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label for="year">Tahun kendaraan *</label><input id="year" type="number" name="year" value="{{ old('year', $vehicle->year ?: now()->year) }}" required min="1990" max="{{ now()->year + 1 }}"></div>
                    <div class="field"><label for="status">Status kendaraan *</label>
                        <select id="status" name="status" required>
                            @foreach (['available' => 'Tersedia', 'maintenance' => 'Perawatan', 'unavailable' => 'Tidak tersedia'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $vehicle->status ?: 'available') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label for="hourly_rate">Tarif dasar per jam (Rp) *</label><input id="hourly_rate" type="number" step="1000" min="0" name="hourly_rate" value="{{ old('hourly_rate', $vehicle->hourly_rate ?? 0) }}" required></div>
                    <div class="field"><label for="additional_hourly_charge">Biaya tambahan per jam (Rp)</label><input id="additional_hourly_charge" type="number" step="1000" min="0" name="additional_hourly_charge" value="{{ old('additional_hourly_charge', $vehicle->additional_hourly_charge ?? 0) }}"></div>
                </div>
                <div class="form-footer"><a class="button secondary" href="{{ route('training-vehicles.index') }}">Batal</a><button class="button" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan kendaraan' }}</button></div>
            </form>
        </div>
    </section>
@endsection
