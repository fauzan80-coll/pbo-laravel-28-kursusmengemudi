# pbo-laravel-28-kursusmengudi

Fondasi aplikasi **Sistem Manajemen Sekolah Mengemudi (Kursus Stir Mobil)** berbasis Laravel 12 dan PHP 8.2.

## Menjalankan proyek

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan test
```

Konfigurasi koneksi basis data ada di `.env`. Proyek baru menggunakan SQLite secara default.

## Struktur inti

- `app/Domain/Vehicles`: abstraksi `TrainingVehicle` serta implementasi `ManualCar` dan `AutomaticCar`.
- `app/Domain/Scheduling`: kontrak `LessonSchedulerInterface`.
- `app/Services`: implementasi penjadwalan, validasi durasi, dan pemeriksaan bentrok sumber daya.
- `app/Models`: model Eloquent dan relasi siswa, instruktur, kendaraan, paket, jadwal, dan ujian.
- `database/migrations`: skema tabel beserta foreign key.
- `database/seeders/DrivingSchoolSeeder.php`: data awal yang dapat dijalankan ulang dengan `php artisan db:seed`.

Antarmuka web kompleks belum termasuk dalam tahap fondasi ini.
