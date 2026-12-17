<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Profil DRIVE MASTER, kursus mengemudi di Pringsewu, Lampung.">
    <title>Profil Usaha · DRIVE MASTER</title>
    <link rel="stylesheet" href="{{ asset('css/school.css') }}">
</head>
<body class="business-profile-page">
    <header class="business-header">
        <a class="auth-brand" href="{{ route('business-profile') }}">
            <span class="brand-mark" aria-hidden="true">DM</span>
            <span><strong>DRIVE<span>MASTER</span></strong><small>Kursus Mengemudi</small></span>
        </a>
        <a class="button secondary" href="{{ route('login.member') }}">Masuk Anggota <span aria-hidden="true">→</span></a>
    </header>

    <main class="business-main">
        <section class="business-hero">
            <span class="welcome-label">PROFIL USAHA</span>
            <h1>Belajar mengemudi dengan lebih percaya diri.</h1>
            <p>DRIVE MASTER menyediakan layanan kursus mengemudi dengan pengelolaan jadwal praktik, instruktur, dan kendaraan latihan.</p>
            <a class="button" href="{{ route('login.member') }}">Masuk ke Portal Anggota <span aria-hidden="true">→</span></a>
        </section>

        <section class="business-details" aria-label="Informasi usaha">
            <article class="card business-info-card">
                <span class="business-info-icon" aria-hidden="true">⌂</span>
                <div>
                    <h2>Alamat</h2>
                    <p>Pringsewu, Kabupaten Pringsewu, Lampung, Indonesia</p>
                </div>
            </article>
            <article class="card business-info-card">
                <span class="business-info-icon" aria-hidden="true">▰</span>
                <div>
                    <h2>Bidang usaha</h2>
                    <p>Kursus mengemudi</p>
                </div>
            </article>
            <article class="card business-info-card">
                <span class="business-info-icon" aria-hidden="true">✓</span>
                <div>
                    <h2>Layanan</h2>
                    <p>Latihan mengemudi terjadwal bersama instruktur menggunakan kendaraan latihan.</p>
                </div>
            </article>
        </section>
    </main>

    <footer class="business-footer">DRIVE MASTER <span>·</span> Pringsewu, Lampung</footer>
</body>
</html>
