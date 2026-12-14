@extends('layouts.app')

@section('title', 'Jadwalkan ujian')
@section('eyebrow', 'EVALUASI KESIAPAN SISWA')

@section('content')
    <div class="page-heading">
        <div><h2>Jadwalkan ujian simulasi</h2><p>Ujian menggunakan kuota paket dan mengikuti aturan bentrok jadwal.</p></div>
        <a class="button secondary" href="{{ route('simulation-exams.index') }}">Kembali</a>
    </div>
    <section class="card form-card">
        <div class="card-header"><div><h3>Detail ujian</h3><p>Pastikan siswa memiliki paket aktif yang sesuai dengan transmisi kendaraan.</p></div></div>
        <div class="card-body">
            <form method="POST" action="{{ route('simulation-exams.store') }}">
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
                                <option value="{{ $vehicle->id }}" @selected(old('training_vehicle_id') == $vehicle->id)>{{ $vehicle->unit_name }} · {{ $vehicle->transmission_type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label for="exam_at">Tanggal dan waktu *</label><input id="exam_at" type="datetime-local" name="exam_at" value="{{ old('exam_at', now()->addDay()->setTime(10, 0)->format('Y-m-d\TH:i')) }}" min="{{ now()->format('Y-m-d\TH:i') }}" required></div>
                    <div class="field"><label for="duration_hours">Durasi ujian (jam) *</label><input id="duration_hours" type="number" step="0.5" min="0.5" max="4" name="duration_hours" value="{{ old('duration_hours', 1) }}" required></div>
                    <div class="field full"><label for="evaluator_notes">Catatan awal</label><textarea id="evaluator_notes" name="evaluator_notes" placeholder="Catatan untuk evaluator">{{ old('evaluator_notes') }}</textarea></div>
                </div>
                <div class="form-footer"><a class="button secondary" href="{{ route('simulation-exams.index') }}">Batal</a><button class="button" type="submit">Simpan ujian</button></div>
            </form>
        </div>
    </section>
@endsection
