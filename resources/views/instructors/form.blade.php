@extends('layouts.app')

@php($editing = $instructor->exists)
@section('title', $editing ? 'Edit instruktur' : 'Tambah instruktur')
@section('eyebrow', 'MANAJEMEN INSTRUKTUR')

@section('content')
    <div class="page-heading">
        <div><h2>{{ $editing ? 'Perbarui instruktur' : 'Instruktur baru' }}</h2><p>Masukkan informasi lisensi dan kemampuan mengajar.</p></div>
        <a class="button secondary" href="{{ route('instructors.index') }}">Kembali</a>
    </div>
    <section class="card form-card">
        <div class="card-header"><div><h3>Informasi instruktur</h3><p>Pastikan spesialisasi sesuai dengan jenis kendaraan yang diajar.</p></div></div>
        <div class="card-body">
            <form method="POST" action="{{ $editing ? route('instructors.update', $instructor) : route('instructors.store') }}">
                @csrf
                @if ($editing) @method('PUT') @endif
                <div class="form-grid">
                    <div class="field"><label for="name">Nama lengkap *</label><input id="name" name="name" value="{{ old('name', $instructor->name) }}" required></div>
                    <div class="field"><label for="phone">Nomor telepon *</label><input id="phone" name="phone" value="{{ old('phone', $instructor->phone) }}" required></div>
                    <div class="field"><label for="license_number">Nomor SIM *</label><input id="license_number" name="license_number" value="{{ old('license_number', $instructor->license_number) }}" required></div>
                    <div class="field"><label for="transmission_specialization">Spesialisasi transmisi *</label>
                        <select id="transmission_specialization" name="transmission_specialization" required>
                            @foreach (['manual' => 'Manual', 'automatic' => 'Otomatis', 'both' => 'Manual & Otomatis'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('transmission_specialization', $instructor->transmission_specialization) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field full"><label for="certification">Sertifikasi</label><input id="certification" name="certification" value="{{ old('certification', $instructor->certification) }}" placeholder="Contoh: Instruktur Mengemudi Bersertifikat"></div>
                    <label class="checkbox-field field full"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $instructor->exists ? $instructor->is_active : true))> Instruktur aktif dan dapat menerima jadwal</label>
                </div>
                <div class="form-footer"><a class="button secondary" href="{{ route('instructors.index') }}">Batal</a><button class="button" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan instruktur' }}</button></div>
            </form>
        </div>
    </section>
@endsection
