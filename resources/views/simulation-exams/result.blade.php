@extends('layouts.app')

@section('title', 'Hasil ujian')
@section('eyebrow', 'EVALUASI KESIAPAN SISWA')

@section('content')
    <div class="page-heading">
        <div><h2>Catat hasil ujian</h2><p>{{ $simulationExam->student->name }} · {{ $simulationExam->exam_at->translatedFormat('d M Y, H:i') }}</p></div>
        <a class="button secondary" href="{{ route('simulation-exams.index') }}">Kembali</a>
    </div>
    <section class="card form-card">
        <div class="card-header"><div><h3>Hasil evaluasi</h3><p>Nilai harus berada dalam rentang 0–100.</p></div></div>
        <div class="card-body">
            <form method="POST" action="{{ route('simulation-exams.result', $simulationExam) }}">
                @csrf @method('PATCH')
                <div class="form-grid">
                    <div class="field"><label for="score">Nilai *</label><input id="score" type="number" step="0.01" min="0" max="100" name="score" value="{{ old('score', $simulationExam->score) }}" required></div>
                    <div class="field"><label for="status">Status kelulusan *</label>
                        <select id="status" name="status" required>
                            <option value="passed" @selected(old('status') === 'passed')>Lulus</option>
                            <option value="failed" @selected(old('status') === 'failed')>Belum lulus</option>
                        </select>
                    </div>
                    <div class="field full"><label for="evaluator_notes">Catatan evaluator</label><textarea id="evaluator_notes" name="evaluator_notes">{{ old('evaluator_notes', $simulationExam->evaluator_notes) }}</textarea></div>
                </div>
                <div class="form-footer"><a class="button secondary" href="{{ route('simulation-exams.index') }}">Batal</a><button class="button" type="submit">Simpan hasil</button></div>
            </form>
        </div>
    </section>
@endsection
