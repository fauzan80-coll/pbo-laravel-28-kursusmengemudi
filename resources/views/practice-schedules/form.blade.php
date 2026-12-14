@extends('layouts.app')

@section('title', 'Buat jadwal praktik')
@section('eyebrow', 'SESI LATIHAN MENGEMUDI')

@section('content')
    <div class="page-heading">
        <div><h2>Jadwalkan sesi praktik</h2><p>Kuota akan dipesan setelah jadwal berhasil disimpan.</p></div>
        <a class="button secondary" href="{{ route('practice-schedules.index') }}">Kembali</a>
    </div>
    <section class="card form-card">
        <div class="card-header"><div><h3>Detail sesi</h3><p>Sistem akan memeriksa bentrok jadwal, transmisi, dan kuota siswa.</p></div></div>
        <div class="card-body">
            <form method="POST" action="{{ route('practice-schedules.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="field"><label for="student_id">Siswa *</label>
                        <select id="student_id" name="student_id" required>
                            <option value="">Pilih siswa</option>
                            @foreach ($students as $student)
                                <option value="{{ $student->id }}" @selected(old('student_id') == $student->id)>{{ $student->name }} · {{ number_format((float) $student->remaining_hours, 2, ',', '.') }} jam</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label for="instructor_id">Instruktur *</label>
                        <select id="instructor_id" name="instructor_id" required>
                            <option value="">Pilih instruktur</option>
                            @foreach ($instructors as $instructor)
                                <option value="{{ $instructor->id }}" @selected(old('instructor_id') == $instructor->id)>{{ $instructor->name }} · {{ $instructor->transmission_specialization }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label for="training_vehicle_id">Kendaraan *</label>
                        <select id="training_vehicle_id" name="training_vehicle_id" required>
                            <option value="">Pilih unit kendaraan</option>
                            @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" @selected(old('training_vehicle_id') == $vehicle->id)>{{ $vehicle->unit_name }} · {{ $vehicle->make_and_model }} · {{ $vehicle->transmission_type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label for="schedule_date">Tanggal latihan *</label><input id="schedule_date" type="date" name="schedule_date" value="{{ old('schedule_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" required></div>
                    <div class="field"><label for="start_time">Jam mulai *</label><input id="start_time" type="time" name="start_time" value="{{ old('start_time', '09:00') }}" required></div>
                    <div class="field"><label for="end_time">Jam selesai *</label><input id="end_time" type="time" name="end_time" value="{{ old('end_time', '11:00') }}" required><span class="field-hint">Durasi latihan harus 0,5–4 jam.</span></div>
                    <div class="field full"><label for="notes">Catatan latihan</label><textarea id="notes" name="notes" placeholder="Tujuan atau materi latihan">{{ old('notes') }}</textarea></div>
                </div>
                <div class="form-footer"><a class="button secondary" href="{{ route('practice-schedules.index') }}">Batal</a><button class="button" type="submit">Simpan jadwal</button></div>
            </form>
        </div>
    </section>
@endsection
