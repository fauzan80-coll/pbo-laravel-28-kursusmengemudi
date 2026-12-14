@extends('layouts.app')

@php($editing = $student->exists)
@section('title', $editing ? 'Edit siswa' : 'Tambah siswa')
@section('eyebrow', 'DATA PESERTA KURSUS')

@section('content')
    <div class="page-heading">
        <div><h2>{{ $editing ? 'Perbarui data siswa' : 'Siswa baru' }}</h2><p>Lengkapi informasi dasar peserta kursus.</p></div>
        <a class="button secondary" href="{{ $editing ? route('students.show', $student) : route('students.index') }}">Kembali</a>
    </div>
    <section class="card form-card">
        <div class="card-header"><div><h3>Informasi siswa</h3><p>Kolom bertanda wajib diisi harus dilengkapi.</p></div></div>
        <div class="card-body">
            <form method="POST" action="{{ $editing ? route('students.update', $student) : route('students.store') }}">
                @csrf
                @if ($editing) @method('PUT') @endif
                <div class="form-grid">
                    <div class="field"><label for="name">Nama lengkap *</label><input id="name" name="name" value="{{ old('name', $student->name) }}" required maxlength="255"></div>
                    <div class="field"><label for="phone">Nomor telepon *</label><input id="phone" name="phone" value="{{ old('phone', $student->phone) }}" required maxlength="30" placeholder="08xxxxxxxxxx"></div>
                    <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" maxlength="255"></div>
                    <div class="field full"><label for="address">Alamat *</label><textarea id="address" name="address" required>{{ old('address', $student->address) }}</textarea></div>
                    <label class="checkbox-field field full"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $student->exists ? $student->is_active : true))> Siswa aktif dan dapat mengikuti sesi latihan</label>
                </div>
                <div class="form-footer"><a class="button secondary" href="{{ $editing ? route('students.show', $student) : route('students.index') }}">Batal</a><button class="button" type="submit">{{ $editing ? 'Simpan perubahan' : 'Simpan siswa' }}</button></div>
            </form>
        </div>
    </section>
@endsection
