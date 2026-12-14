@extends('layouts.app')

@section('title', 'Ujian simulasi')
@section('eyebrow', 'EVALUASI KESIAPAN SISWA')

@section('content')
    <div class="page-heading">
        <div><h2>Ujian simulasi</h2><p>Atur ujian, catat nilai, dan tinjau hasil evaluasi siswa.</p></div>
        <a class="button" href="{{ route('simulation-exams.create') }}">+ Jadwalkan ujian</a>
    </div>
    <section class="card">
        <div class="card-header"><div><h3>Daftar ujian</h3><p>{{ $exams->total() }} ujian tercatat</p></div></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Siswa</th><th>Waktu ujian</th><th>Instruktur</th><th>Kendaraan</th><th>Nilai</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($exams as $exam)
                    <tr>
                        <td class="cell-primary">{{ $exam->student->name }}</td>
                        <td>{{ $exam->exam_at->translatedFormat('d M Y') }}<span class="cell-secondary">{{ $exam->exam_at->format('H:i') }} · {{ number_format((float) $exam->duration_hours, 2, ',', '.') }} jam</span></td>
                        <td>{{ $exam->instructor?->name ?? 'Belum ditentukan' }}</td>
                        <td>{{ $exam->trainingVehicle?->unit_name ?? 'Belum ditentukan' }}</td>
                        <td>{{ $exam->score !== null ? number_format((float) $exam->score, 1, ',', '.') : '—' }}</td>
                        <td><span class="badge {{ $exam->status === 'passed' ? 'success' : ($exam->status === 'failed' ? 'danger' : ($exam->status === 'scheduled' ? 'warning' : 'neutral')) }}">{{ ['scheduled' => 'Terjadwal', 'passed' => 'Lulus', 'failed' => 'Belum lulus', 'cancelled' => 'Dibatalkan'][$exam->status] ?? $exam->status }}</span></td>
                        <td>
                            @if ($exam->status === 'scheduled')
                                <div class="row-actions">
                                    <a class="button secondary small" href="{{ route('simulation-exams.result.edit', $exam) }}">Catat hasil</a>
                                    <form class="inline-form" method="POST" action="{{ route('simulation-exams.cancel', $exam) }}" onsubmit="return confirm('Batalkan ujian dan kembalikan kuota?')">
                                        @csrf @method('PATCH')
                                        <button class="button danger small" type="submit">Batalkan</button>
                                    </form>
                                </div>
                            @else
                                <span class="cell-secondary">{{ $exam->evaluator_notes ?: '—' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state"><strong>Belum ada ujian simulasi</strong><p>Jadwalkan ujian untuk mengevaluasi kesiapan siswa.</p><a class="button" href="{{ route('simulation-exams.create') }}">Jadwalkan ujian</a></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $exams->links('pagination::simple-tailwind') }}
    </section>
@endsection
