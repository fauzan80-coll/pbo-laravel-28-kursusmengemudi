# pbo-laravel-28-kursusmengudi

**Sistem Manajemen Sekolah Mengemudi (Kursus Stir Mobil)** adalah aplikasi web berbasis Laravel 12 dan PHP 8.2 untuk mengelola siswa, instruktur, armada, paket kuota latihan, jadwal praktik, dan ujian simulasi. Antarmuka menggunakan Blade responsif.

## Fitur utama

- Profil usaha DRIVE MASTER yang dapat diakses publik, termasuk alamat di Pringsewu, Lampung.
- Dashboard dengan ringkasan siswa, instruktur, unit kendaraan, kuota, serta jadwal praktik dan ujian terkini.
- Pengelolaan data siswa, instruktur, kendaraan latihan, dan paket jam.
- Aktivasi paket jam untuk siswa, masa berlaku paket, pelacakan jam terpakai dan sisa kuota.
- Penjadwalan praktik dan ujian simulasi dengan pemeriksaan ketersediaan siswa, instruktur, dan kendaraan.
- Pencegahan bentrok lintas jadwal praktik dan ujian; slot yang bersebelahan diperbolehkan.
- Pemeriksaan status aktif, spesialisasi/transmisi, masa berlaku paket, serta kecukupan kuota.
- Pembatalan jadwal mengembalikan kuota jika paket belum kedaluwarsa; hasil ujian dapat dicatat.
- Form Request untuk validasi masukan dan pesan kesalahan domain yang ditampilkan pada halaman.

Satu sesi praktik atau ujian menggunakan satu paket siswa yang aktif, berlaku pada tanggal sesi, sesuai transmisi, dan memiliki kuota cukup untuk seluruh durasi. Saldo dari beberapa paket tidak digabung untuk satu sesi. Durasi harus 0,5–4 jam; jadwal praktik menggunakan hari yang sama dan waktu selesai harus setelah waktu mulai.

## Struktur dan implementasi PBO

- `app/Domain/Vehicles/TrainingVehicle.php`: abstraksi kendaraan latihan dengan data umum, validasi tarif, dan perilaku ketersediaan.
- `app/Domain/Vehicles/ManualCar.php` dan `AutomaticCar.php`: turunan abstrak yang menyatakan transmisi spesifik dan menghitung tarif per jam.
- `app/Models/TrainingVehicle.php`: model Eloquent untuk penyimpanan kendaraan; `toDomainVehicle()` memetakan baris basis data menjadi `ManualCar` atau `AutomaticCar`. Scheduler dan halaman armada menggunakan perilaku objek domain untuk memeriksa ketersediaan, transmisi, dan tarif.
- `app/Domain/Scheduling/LessonSchedulerInterface.php`: kontrak untuk pemeriksaan slot, validasi durasi, pengelolaan kuota, serta pemesanan/pembatalan jadwal.
- `app/Services/DrivingLessonSchedulerService.php`: implementasi konkret aturan penjadwalan dan kuota dalam transaksi basis data.
- `app/Providers/AppServiceProvider.php`: binding interface ke `DrivingLessonSchedulerService`, sehingga controller menggunakan kontrak dan bukan implementasi tertentu.
- `app/Models`: model Eloquent dan relasi siswa, instruktur, kendaraan, paket, jadwal, dan ujian.
- `app/Http/Controllers` dan `app/Http/Requests`: controller web serta validasi input; controller mendelegasikan aturan domain ke scheduler.
- `resources/views` dan `public/css/school.css`: halaman Blade dan styling responsif tanpa build frontend tambahan.
- `database/migrations`: skema dan foreign key; `database/seeders/DrivingSchoolSeeder.php`: data contoh.
- `tests/Feature` dan `tests/Unit`: tes aturan scheduler, kuota, bentrok, pemetaan kendaraan domain, serta perilaku kelas PBO.

## Instalasi dan menjalankan aplikasi

Pastikan PHP 8.2+, Composer, ekstensi PHP yang dibutuhkan Laravel (termasuk PDO SQLite bila menggunakan SQLite), dan database tersedia.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Jika menggunakan SQLite dan berkas `database\database.sqlite` belum ada, buat berkas tersebut terlebih dahulu. Untuk database lain, atur koneksi pada `.env`, lalu jalankan migrasi dan seeder. Perintah `php artisan migrate --seed` membuat tabel dan mengisi data contoh; untuk menjalankan seeder lagi gunakan `php artisan db:seed`.

Buka `http://127.0.0.1:8000` untuk mengakses dashboard.

## Pemeriksaan

```powershell
php artisan test
php artisan route:list
```
