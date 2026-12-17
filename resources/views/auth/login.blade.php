<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · DRIVEMASTER</title>
    <link rel="stylesheet" href="{{ asset('css/school.css') }}">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-brand-panel" aria-label="Informasi kursus">
            <a class="auth-brand" href="{{ route('login.member') }}">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M4.5 15.5v-4.8c0-.8.5-1.5 1.2-1.8l5.1-2.1c.8-.3 1.7-.3 2.5 0l5.1 2.1c.7.3 1.2 1 1.2 1.8v4.8M3 15.5h18M5.5 15.5l1.2 3M18.5 15.5l-1.2 3M7.5 12.5h9M9.5 18.5h5" /></svg>
                </span>
                <span><strong>DRIVE<span>MASTER</span></strong><small>Driving School</small></span>
            </a>
            <div class="auth-brand-copy">
                <span class="auth-kicker">DRIVING SCHOOL</span>
                <h1>Belajar mengemudi<br>lebih percaya diri.</h1>
                <p>Jadwal dan progres kursus, dalam satu portal.</p>
                <a class="auth-profile-link" href="{{ route('business-profile') }}">Lihat profil usaha <span aria-hidden="true">→</span></a>
            </div>
            <div class="auth-road" aria-hidden="true">
                <span></span><span></span><span></span>
            </div>
        </section>

        <section class="auth-form-panel">
            <div class="auth-role-switch" aria-label="Pilih jenis login">
                <a href="{{ route('login.admin') }}" @class(['active' => $role === 'admin'])>Admin</a>
                <a href="{{ route('login.member') }}" @class(['active' => $role === 'member'])>Anggota</a>
            </div>

            <div class="auth-card">
                <span class="auth-card-icon">{{ $role === 'admin' ? 'A' : 'N' }}</span>
                <h2>{{ $title }}</h2>
                <p class="auth-subtitle">{{ $subtitle }}</p>

                @if ($errors->any())
                    <div class="auth-error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.authenticate') }}" class="auth-form">
                    @csrf
                    <input type="hidden" name="role" value="{{ $role }}">

                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>

                    <label for="password">Kata sandi</label>
                    <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" required>

                    <div class="auth-options">
                        <label class="auth-check">
                            <input type="checkbox" name="remember" value="1">
                            <span>Ingat saya</span>
                        </label>
                        <span>Bantuan login</span>
                    </div>

                    <button type="submit" class="auth-submit">
                        Masuk sebagai {{ $role === 'admin' ? 'Admin' : 'Anggota' }}
                        <span>→</span>
                    </button>
                </form>

                @if ($role === 'member')
                    <p class="auth-register-link">Belum punya akun? <a href="{{ route('register.member') }}">Daftar sebagai anggota</a></p>
                @endif
            </div>
        </section>
    </main>
</body>
</html>
