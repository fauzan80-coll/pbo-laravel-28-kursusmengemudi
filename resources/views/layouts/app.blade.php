<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Kursus Mengemudi</title>
    <link rel="stylesheet" href="{{ asset('css/school.css') }}">
    <script src="{{ asset('theme.js') }}"></script>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M4.5 15.5v-4.8c0-.8.5-1.5 1.2-1.8l5.1-2.1c.8-.3 1.7-.3 2.5 0l5.1 2.1c.7.3 1.2 1 1.2 1.8v4.8M3 15.5h18M5.5 15.5l1.2 3M18.5 15.5l-1.2 3M7.5 12.5h9M9.5 18.5h5" /></svg>
            </span>
            <span><strong>DRIVE<span>MASTER</span></strong><small>Admin dashboard</small></span>
        </a>
        <p class="nav-caption">MENU UTAMA</p>
        <nav class="side-nav" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('dashboard')])>
                <span class="nav-icon">⌂</span><span>Dashboard</span>
            </a>
            <a href="{{ route('students.index') }}" @class(['nav-link', 'active' => request()->routeIs('students.*')])>
                <span class="nav-icon">♙</span><span>Siswa</span>
            </a>
            <a href="{{ route('instructors.index') }}" @class(['nav-link', 'active' => request()->routeIs('instructors.*')])>
                <span class="nav-icon">♧</span><span>Instruktur</span>
            </a>
            <a href="{{ route('training-vehicles.index') }}" @class(['nav-link', 'active' => request()->routeIs('training-vehicles.*')])>
                <span class="nav-icon">▰</span><span>Unit Kendaraan</span>
            </a>
            <a href="{{ route('hour-packages.index') }}" @class(['nav-link', 'active' => request()->routeIs('hour-packages.*')])>
                <span class="nav-icon">◷</span><span>Paket Jam</span>
            </a>
            <a href="{{ route('practice-schedules.index') }}" @class(['nav-link', 'active' => request()->routeIs('practice-schedules.*')])>
                <span class="nav-icon">▦</span><span>Jadwal Praktik</span>
            </a>
            <a href="{{ route('simulation-exams.index') }}" @class(['nav-link', 'active' => request()->routeIs('simulation-exams.*')])>
                <span class="nav-icon">✓</span><span>Ujian Simulasi</span>
            </a>
            <a href="{{ route('business-profile') }}" @class(['nav-link', 'active' => request()->routeIs('business-profile')])>
                <span class="nav-icon">⌂</span><span>Profil Usaha</span>
            </a>
        </nav>
        <div class="sidebar-note">
            <span class="admin-avatar">A</span>
            <span><strong>Administrator</strong><small><i class="status-dot"></i> Sistem aktif</small></span>
            <form method="POST" action="{{ route('logout') }}" class="profile-menu">
                @csrf
                <button type="submit" aria-label="Keluar" title="Keluar">↪</button>
            </form>
        </div>
    </aside>

    <div class="main-shell">
        <header class="topbar">
            <details class="mobile-menu">
                <summary aria-label="Buka navigasi">☰</summary>
                <nav aria-label="Navigasi mobile">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('students.index') }}">Siswa</a>
                    <a href="{{ route('instructors.index') }}">Instruktur</a>
                    <a href="{{ route('training-vehicles.index') }}">Unit kendaraan</a>
                    <a href="{{ route('hour-packages.index') }}">Paket jam</a>
                    <a href="{{ route('practice-schedules.index') }}">Jadwal praktik</a>
                    <a href="{{ route('simulation-exams.index') }}">Ujian simulasi</a>
                    <a href="{{ route('business-profile') }}">Profil Usaha</a>
                </nav>
            </details>
            <div class="topbar-title">
                <span class="eyebrow">@yield('eyebrow', 'SEKOLAH MENGEMUDI')</span>
                <h1>@yield('title', 'Dashboard')</h1>
            </div>
            <div class="topbar-tools">
                <button class="button secondary theme-toggle" type="button" data-theme-toggle aria-label="Aktifkan mode gelap" aria-pressed="false">
                    <span data-theme-icon aria-hidden="true">☾</span><span data-theme-label>Mode gelap</span>
                </button>
                <div class="topbar-date">{{ now()->translatedFormat('l, d F Y') }}</div>
            </div>
        </header>

        <main class="page-content">
            @if (session('success'))
                <div class="alert alert-success" role="status">
                    <span class="alert-symbol">✓</span>
                    <span>{{ session('success') }}</span>
                    <button class="alert-close" type="button" aria-label="Tutup" onclick="this.parentElement.remove()">×</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <span class="alert-symbol">!</span>
                    <div>
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button class="alert-close" type="button" aria-label="Tutup" onclick="this.parentElement.remove()">×</button>
                </div>
            @endif

            @yield('content')
        </main>
        <footer class="page-footer">Kursus Mengemudi <span>·</span> Sistem Manajemen Sekolah Mengemudi</footer>
    </div>
</div>
</body>
</html>
