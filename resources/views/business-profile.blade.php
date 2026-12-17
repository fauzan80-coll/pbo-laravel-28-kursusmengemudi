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
        <section class="business-map-section" aria-labelledby="business-map-title">
            <div class="business-map-heading">
                <span class="welcome-label">LOKASI USAHA</span>
                <h1 id="business-map-title">Gang Pisang, Pringsewu</h1>
                <p>Lihat lokasi DRIVE MASTER di Google Maps.</p>
            </div>
            <div class="business-map-frame">
                <iframe
                    src="https://www.google.com/maps?q=Gang%20Pisang%2C%20Pringsewu%2C%20Lampung&output=embed"
                    title="Peta Gang Pisang, Pringsewu di Google Maps"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>
        </section>

        <section class="business-details" aria-label="Informasi usaha">
            <article class="card business-info-card">
                <span class="business-info-icon" aria-hidden="true">⌂</span>
                <div>
                    <h2>Alamat</h2>
                    <p>Gang Pisang, Pringsewu, Kabupaten Pringsewu, Lampung, Indonesia</p>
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
