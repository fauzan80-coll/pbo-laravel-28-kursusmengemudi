@extends('layouts.app')

@section('title', 'Dashboard')
@section('eyebrow', 'RINGKASAN OPERASIONAL')

@section('content')
    <div class="page-heading">
        <div>
            <span class="welcome-label">OVERVIEW</span>
            <h2>Selamat datang kembali 👋</h2>
            <p>Ringkasan operasional kursus mengemudi hari ini.</p>
        </div>
        <div class="actions">
            <a class="button secondary" href="{{ route('students.create') }}">+ Siswa baru</a>
            <a class="button" href="{{ route('practice-schedules.create') }}">+ Buat jadwal</a>
        </div>
    </div>

    <section class="metric-grid" aria-label="Metrik utama">
        <article class="card metric-card metric-card-students">
            <div class="metric-top"><span>Siswa aktif</span><span class="metric-icon">♙</span></div>
            <div class="metric-value">{{ number_format($metrics['students']) }}</div>
            <div class="metric-foot">Terdaftar dan mengikuti kursus</div>
        </article>
        <article class="card metric-card metric-card-instructors">
            <div class="metric-top"><span>Instruktur aktif</span><span class="metric-icon">♧</span></div>
            <div class="metric-value">{{ number_format($metrics['instructors']) }}</div>
            <div class="metric-foot">Siap mendampingi siswa</div>
        </article>
        <article class="card metric-card metric-card-vehicles">
            <div class="metric-top"><span>Kendaraan tersedia</span><span class="metric-icon">▰</span></div>
            <div class="metric-value">{{ number_format($metrics['vehicles']) }}</div>
            <div class="metric-foot">Unit dengan status siap digunakan</div>
        </article>
        <article class="card metric-card metric-card-quota">
            <div class="metric-top"><span>Sisa kuota siswa</span><span class="metric-icon">◷</span></div>
            <div class="metric-value">{{ number_format((float) $metrics['remaining_hours'], 1, ',', '.') }}<small style="font-size:12px;letter-spacing:0"> jam</small></div>
            <div class="metric-foot">Akumulasi kuota seluruh siswa</div>
        </article>
    </section>

    <div class="dashboard-grid">
        <section class="card">
            <div class="card-header">
                <div><h3>Jadwal praktik mendatang</h3><p>Sesi yang membutuhkan perhatian berikutnya</p></div>
                <a class="button secondary small" href="{{ route('practice-schedules.index') }}">Semua jadwal</a>
            </div>
            <div class="card-body">
                @forelse ($upcomingSchedules as $schedule)
                    <div class="list-row">
                        <div class="list-main">
                            <strong>{{ $schedule->student->name }}</strong>
                            <small>{{ $schedule->instructor->name }} · {{ $schedule->trainingVehicle->unit_name }}</small>
                        </div>
                        <div class="list-time">
                            {{ $schedule->start_time }}–{{ $schedule->end_time }}
                            <small>{{ $schedule->schedule_date->translatedFormat('d M Y') }}</small>
                        </div>
                    </div>
                @empty
                    <div class="empty-state"><strong>Belum ada jadwal praktik</strong><p>Jadwal yang akan datang akan muncul di sini.</p></div>
                @endforelse
            </div>
        </section>

        <div class="stack">
            <section class="card">
                <div class="card-header">
                    <div><h3>Ujian terbaru</h3><p>Jadwal dan hasil simulasi terkini</p></div>
                    <a class="button secondary small" href="{{ route('simulation-exams.index') }}">Lihat</a>
                </div>
                <div class="card-body">
                    @forelse ($recentExams as $exam)
                        <div class="list-row">
                            <div class="list-main">
                                <strong>{{ $exam->student->name }}</strong>
                                <small>{{ $exam->trainingVehicle->unit_name }} · {{ $exam->instructor->name }} · {{ ['scheduled' => 'Terjadwal', 'passed' => 'Lulus', 'failed' => 'Belum lulus', 'cancelled' => 'Dibatalkan'][$exam->status] ?? $exam->status }}</small>
                            </div>
                            <div class="list-time">
                                {{ $exam->score !== null ? number_format((float) $exam->score, 0) : $exam->exam_at->format('H:i') }}
                                <small>{{ $exam->exam_at->translatedFormat('d M Y') }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state"><strong>Belum ada ujian simulasi</strong><p>Jadwal dan hasil ujian terbaru tampil di sini.</p></div>
                    @endforelse
                </div>
            </section>

            <section class="card">
                <div class="card-header"><div><h3>Akses cepat</h3><p>Kelola operasional kursus</p></div></div>
                <div class="card-body actions">
                    <a class="button secondary" href="{{ route('hour-packages.index') }}">Kelola paket jam</a>
                    <a class="button secondary" href="{{ route('training-vehicles.index') }}">Kelola kendaraan</a>
                </div>
            </section>
        </div>
    </div>
@endsection
