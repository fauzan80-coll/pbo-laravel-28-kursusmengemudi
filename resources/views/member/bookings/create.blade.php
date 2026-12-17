<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Latihan · DRIVEMASTER</title>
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
            <a class="button secondary" href="{{ route('member.dashboard') }}">Kembali</a>
        </div>
    </header>

    <main class="member-main">
        <div class="member-welcome">
            <div>
                <span class="welcome-label">PORTAL ANGGOTA</span>
                <h1>Booking latihan</h1>
                <p>Pilih jadwal latihan mengemudi yang Anda inginkan.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <span class="alert-symbol">!</span>
                <div>
                    <strong>Booking belum dapat diproses.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <section class="card form-card">
            <div class="card-header">
                <div>
                    <h3>Detail latihan</h3>
                    <p>Kuota paket akan dipesan setelah booking berhasil.</p>
                </div>
            </div>
            <div class="card-body">
                @if (! $student)
                    <div class="empty-state">
                        <strong>Akun belum terhubung dengan data siswa</strong>
                        <p>Hubungi admin untuk menghubungkan akun anggota Anda ke data kursus.</p>
                    </div>
                @elseif (! $student->is_active)
                    <div class="empty-state">
                        <strong>Status keanggotaan tidak aktif</strong>
                        <p>Hubungi admin untuk mengaktifkan keanggotaan sebelum booking.</p>
                    </div>
                @elseif (! $hasUsablePackage)
                    <div class="empty-state">
                        <strong>Kuota latihan belum tersedia</strong>
                        <p>Booking memerlukan paket aktif dengan sisa kuota. Silakan hubungi admin untuk membeli atau mengaktifkan paket.</p>
                    </div>
                @else
                    <p class="metric-foot">Nama anggota: <strong>{{ $student->name }}</strong> · Sisa kuota: <strong>{{ number_format((float) $student->remaining_hours, 2, ',', '.') }} jam</strong></p>
                    <form method="POST" action="{{ route('member.bookings.store') }}">
                        @csrf
                        <div class="form-grid">
                            <div class="field">
                                <label for="instructor_id">Instruktur *</label>
                                <select id="instructor_id" name="instructor_id" required>
                                    <option value="">Pilih instruktur</option>
                                    @foreach ($instructors as $instructor)
                                        <option value="{{ $instructor->id }}" @selected(old('instructor_id') == $instructor->id)>{{ $instructor->name }} · {{ $instructor->transmission_specialization }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label for="training_vehicle_id">Kendaraan *</label>
                                <select id="training_vehicle_id" name="training_vehicle_id" required>
                                    <option value="">Pilih kendaraan</option>
                                    @foreach ($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}" @selected(old('training_vehicle_id') == $vehicle->id)>{{ $vehicle->unit_name }} · {{ $vehicle->transmission_type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label for="schedule_date">Tanggal latihan *</label>
                                <input id="schedule_date" type="date" name="schedule_date" value="{{ old('schedule_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" required>
                            </div>
                            <div class="field">
                                <label for="start_time">Jam mulai *</label>
                                <input id="start_time" type="time" name="start_time" value="{{ old('start_time', '09:00') }}" required>
                            </div>
                            <div class="field">
                                <label for="end_time">Jam selesai *</label>
                                <input id="end_time" type="time" name="end_time" value="{{ old('end_time', '11:00') }}" required>
                                <span class="field-hint">Durasi latihan 0,5–4 jam. Jadwal dan kecocokan paket akan diperiksa otomatis.</span>
                            </div>
                            <div class="field full">
                                <label for="notes">Catatan latihan</label>
                                <textarea id="notes" name="notes" placeholder="Tujuan atau materi latihan">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                        <div class="form-footer">
                            <a class="button secondary" href="{{ route('member.dashboard') }}">Batal</a>
                            <button class="button" type="submit">Booking latihan</button>
                        </div>
                    </form>
                @endif
            </div>
        </section>
    </main>
</body>
</html>
