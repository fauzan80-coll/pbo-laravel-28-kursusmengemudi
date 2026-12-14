@extends('layouts.app')

@php($editing = $hourPackage->exists)
@section('title', $editing ? 'Edit paket' : 'Tambah paket')
@section('eyebrow', 'PAKET KURSUS')

@section('content')
    <div class="page-heading">
        <div><h2>{{ $editing ? 'Perbarui paket jam' : 'Paket jam baru' }}</h2><p>Tentukan kuota latihan dan transmisi kendaraan yang dapat digunakan.</p></div>
        <a class="button secondary" href="{{ route('hour-packages.index') }}">Kembali</a>
    </div>
    <section class="card form-card">
        <div class="card-header"><div><h3>Detail paket</h3><p>Kuota paket menjadi saldo latihan saat diaktifkan untuk siswa.</p></div></div>
        <div class="card-body">
            <form method="POST" action="{{ $editing ? route('hour-packages.update', $hourPackage) : route('hour-packages.store') }}">
                @csrf
                @if ($editing) @method('PUT') @endif
                <div class="form-grid">
                    <div class="field full"><label for="name">Nama paket *</label><input id="name" name="name" value="{{ old('name', $hourPackage->name) }}" required maxlength="255" placeholder="Paket Dasar Manual 10 Jam"></div>
                    <div class="field"><label for="hours">Jumlah jam *</label><input id="hours" type="number" step="0.5" min="0.5" name="hours" value="{{ old('hours', $hourPackage->hours) }}" required></div>
                    <div class="field"><label for="price">Harga paket (Rp) *</label><input id="price" type="number" step="1000" min="0" name="price" value="{{ old('price', $hourPackage->price ?? 0) }}" required></div>
                    <div class="field"><label for="transmission_supported">Transmisi yang didukung *</label>
                        <select id="transmission_supported" name="transmission_supported" required>
                            @foreach (['manual' => 'Manual', 'automatic' => 'Otomatis', 'both' => 'Manual & Otomatis'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('transmission_supported', $hourPackage->transmission_supported) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label for="validity_days">Masa berlaku (hari)</label><input id="validity_days" type="number" min="1" max="3650" name="validity_days" value="{{ old('validity_days', $hourPackage->validity_days) }}" placeholder="Kosongkan untuk tanpa batas"></div>
                    <div class="field full"><label for="notes">Catatan paket</label><textarea id="notes" name="notes">{{ old('notes', $hourPackage->notes) }}</textarea></div>
                </div>
                <div class="form-footer"><a class="button secondary" href="{{ route('hour-packages.index') }}">Batal</a><button class="button" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan paket' }}</button></div>
            </form>
        </div>
    </section>
@endsection
