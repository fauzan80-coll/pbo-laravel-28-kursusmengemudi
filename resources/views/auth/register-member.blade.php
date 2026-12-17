<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Anggota · DRIVEMASTER</title>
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
                <h1>Mulai perjalanan<br>belajar mengemudi.</h1>
                <p>Buat akun untuk melihat jadwal dan progres kursus Anda.</p>
                <a class="auth-profile-link" href="{{ route('business-profile') }}">Lihat profil usaha <span aria-hidden="true">→</span></a>
            </div>
            <div class="auth-road" aria-hidden="true">
                <span></span><span></span><span></span>
            </div>
        </section>

        <section class="auth-form-panel">
            <div class="auth-card">
                <span class="auth-card-icon">N</span>
                <h2>Daftar Anggota</h2>
                <p class="auth-subtitle">Buat akun untuk mengakses portal anggota</p>

                @if ($errors->any())
                    <div class="auth-error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register.member.store') }}" class="auth-form">
                    @csrf

                    <label for="name">Nama lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" autocomplete="name" required autofocus>

                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>

                    <label for="password">Kata sandi</label>
                    <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>

                    <label for="password_confirmation">Konfirmasi kata sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi kata sandi" autocomplete="new-password" required>

                    <button type="submit" class="auth-submit">
                        Buat akun anggota
                        <span>→</span>
                    </button>
                </form>

                <p class="auth-register-link">Sudah punya akun? <a href="{{ route('login.member') }}">Masuk sebagai anggota</a></p>
            </div>
        </section>
    </main>
</body>
</html>
