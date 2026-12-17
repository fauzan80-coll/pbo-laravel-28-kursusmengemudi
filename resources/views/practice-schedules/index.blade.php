@extends('layouts.app')

@section('title', 'Jadwal praktik')
@section('eyebrow', 'SESI LATIHAN MENGEMUDI')

@section('content')
    <div class="page-heading">
        <div><h2>Jadwal praktik</h2><p>Kelola jadwal dari admin maupun booking anggota dan pantau kuotanya.</p></div>
        <a class="button" href="{{ route('practice-schedules.create') }}">+ Buat jadwal</a>
    </div>
    <section class="card">
        <div class="card-header"><div><h3>Semua sesi praktik</h3><p>{{ $schedules->total() }} jadwal</p></div></div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Siswa / pemesan</th><th>Tanggal & waktu</th><th>Instruktur</th><th>Kendaraan</th><th>Durasi</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($schedules as $schedule)
                    <tr>
                        <td class="cell-primary">{{ $schedule->student->name }}<span class="cell-secondary">{{ $schedule->student->email }}</span></td>
                        <td>{{ $schedule->schedule_date->format('d M Y') }}<span class="cell-secondary">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</span></td>
                        <td>{{ $schedule->instructor?->name ?? 'Belum ditentukan' }}</td>
                        <td>{{ $schedule->trainingVehicle?->unit_name ?? 'Belum ditentukan' }}</td>
                        <td>{{ number_format((float) $schedule->duration_hours, 2, ',', '.') }} jam</td>
                        <td><span class="badge {{ $schedule->status === 'scheduled' ? 'success' : ($schedule->status === 'completed' ? 'neutral' : 'warning') }}">{{ ['scheduled' => 'Terjadwal', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$schedule->status] ?? $schedule->status }}</span></td>
                        <td>
                            @if ($schedule->status === 'scheduled')
                                <div class="row-actions">
                                    <form class="inline-form" method="POST" action="{{ route('practice-schedules.complete', $schedule) }}" onsubmit="return confirm('Tandai sesi ini selesai?')">
                                        @csrf @method('PATCH')
                                        <button class="button secondary small" type="submit">Selesai</button>
                                    </form>
                                    <form class="inline-form" method="POST" action="{{ route('practice-schedules.cancel', $schedule) }}" onsubmit="return confirm('Batalkan jadwal dan kembalikan kuota?')">
                                        @csrf @method('PATCH')
                                        <button class="button danger small" type="submit">Batalkan</button>
                                    </form>
                                </div>
                            @else
                                <span class="cell-secondary">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state"><strong>Belum ada jadwal praktik</strong><p>Buat jadwal dengan siswa, instruktur, dan unit kendaraan yang tersedia.</p><a class="button" href="{{ route('practice-schedules.create') }}">Buat jadwal</a></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $schedules->links('pagination::simple-tailwind') }}
    </section>
@endsection
