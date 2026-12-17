<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Anggota · DRIVEMASTER</title>
    <link rel="stylesheet" href="{{ asset('css/school.css') }}">
    <script src="{{ asset('theme.js') }}"></script>
</head>
<body class="member-page">
    <header class="member-header">
        <a class="auth-brand" href="{{ route('member.dashboard') }}">
            <span class="brand-mark">DM</span>
            <span><strong>DRIVE<span>MASTER</span></strong><small>Portal anggota</small></span>
        </a>
        <div class="member-header-actions">
            <button class="button secondary theme-toggle" type="button" data-theme-toggle aria-label="Aktifkan mode gelap" aria-pressed="false">
                <span data-theme-icon aria-hidden="true">☾</span><span data-theme-label>Mode gelap</span>
            </button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="button secondary">Keluar</button>
            </form>
        </div>
    </header>

    <main class="member-main">
        <div class="member-welcome">
            <div>
                <span class="welcome-label">PORTAL ANGGOTA</span>
                <h1>Halo, {{ $student->name ?? auth()->user()->name }} 👋</h1>
                <p>Ringkasan aktivitas kursus mengemudi Anda.</p>
            </div>
            <a class="button" href="{{ route('member.bookings.create') }}">+ Booking latihan</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">
                <span class="alert-symbol">✓</span><span>{{ session('success') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <span class="alert-symbol">!</span>
                <div><strong>Periksa kembali data booking.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            </div>
        @endif

        <section class="metric-grid member-metrics">
            <article class="card metric-card">
                <div class="metric-top"><span>Sisa kuota</span><span class="metric-icon">◷</span></div>
                <div class="metric-value">{{ number_format((float) ($student->remaining_hours ?? 0), 1, ',', '.') }} <small>jam</small></div>
                <div class="metric-foot">Kuota latihan tersedia</div>
            </article>
            <article class="card metric-card">
                <div class="metric-top"><span>Status akun</span><span class="metric-icon">✓</span></div>
                <div class="metric-value">{{ ($student->is_active ?? false) ? 'Aktif' : 'Tidak aktif' }}</div>
                <div class="metric-foot">Status keanggotaan kursus</div>
            </article>
        </section>

        <div class="dashboard-grid">
            <section class="card">
                <div class="card-header"><div><h3>Jadwal praktik</h3><p>Riwayat dan jadwal mendatang</p></div></div>
                <div class="card-body">
                    @forelse ($schedules as $schedule)
                        <div class="list-row">
                            <div class="list-main">
                                <strong>{{ $schedule->instructor->name ?? 'Instruktur belum ditetapkan' }}</strong>
                                <small>{{ $schedule->trainingVehicle->unit_name ?? '-' }} · {{ $schedule->status }}</small>
                            </div>
                            <div class="list-time">
                                {{ $schedule->start_time }}–{{ $schedule->end_time }}
                                <small>{{ $schedule->schedule_date->translatedFormat('d M Y') }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state"><strong>Belum ada jadwal praktik</strong></div>
                    @endforelse
                </div>
            </section>

            <section class="card">
                <div class="card-header"><div><h3>Ujian simulasi</h3><p>Jadwal dan hasil ujian</p></div></div>
                <div class="card-body">
                    @forelse ($exams as $exam)
                        <div class="list-row">
                            <div class="list-main">
                                <strong>{{ $exam->trainingVehicle->unit_name ?? 'Unit ujian' }}</strong>
                                <small>{{ $exam->status }} · {{ $exam->instructor->name ?? '-' }}</small>
                            </div>
                            <div class="list-time">
                                {{ $exam->score !== null ? number_format((float) $exam->score, 0) : '-' }}
                                <small>{{ $exam->exam_at->translatedFormat('d M Y') }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state"><strong>Belum ada ujian simulasi</strong></div>
                    @endforelse
                </div>
            </section>
        </div>
    </main>
</body>
</html>
