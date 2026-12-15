# TaniRuang — Sistem Manajemen Pertanian

TaniRuang adalah aplikasi web Laravel untuk mencatat lahan, komoditas, siklus tanam, rencana pemupukan, dan hasil panen. Dashboard merangkum luas lahan dan produksi, menampilkan jadwal panen, serta memperkirakan hasil berdasarkan jenis tanaman dan luas lahan.

Inspirasi alur pengelolaan agrikultur (lahan, penjadwalan, dan panen): [Total ERP Agrikultur](https://www.total-erp.com/software-agrikultur/). TaniRuang merupakan project akademik mandiri, bukan produk atau afiliasi Total ERP.

## Identitas Mahasiswa

| Data | Keterangan |
|---|---|
| Nama | Agil Nopriatama |
| NPM | 2025606601048 |
| Kelas | A (silakan sesuaikan jika berbeda) |
| Nama repository | `pbo-laravel-39-pertanian` |

## Teknologi

- PHP 8.3+ (pengembangan lokal terdeteksi PHP 8.4)
- Laravel 13
- MySQL 8+ / MariaDB XAMPP
- Blade, CSS, Eloquent ORM, PHPUnit

## Fitur

- Login, logout, dan pendaftaran akun User; akun baru tidak dapat mendaftarkan diri sebagai Admin.
- Role Admin dan User. User hanya dapat mengakses data miliknya; Admin dapat melihat data semua akun dan direktori pengguna.
- Dashboard berisi ringkasan jumlah/luas lahan, siklus aktif, panen, jadwal mendatang, dan estimasi hasil.
- CRUD Lahan, Tanaman, Jadwal Tanam, dan Hasil Panen.
- Pencarian, filter status/kualitas, validasi input, serta pembatasan satu jadwal aktif per lahan.
- Laporan produksi bulanan dan estimasi nilai jual berdasarkan catatan harga.
- Seeder berisi akun demo beserta data pertanian contoh.
- Antarmuka responsif berbahasa Indonesia.

### Akun Demo

Jalankan seeder lebih dahulu. Kata sandi kedua akun demo adalah `password`.

| Role | Email |
|---|---|
| Admin | `admin@taniruang.test` |
| User | `petani@taniruang.test` |
| Akun identitas mahasiswa | `2025606601048@student.umpi.ac.id` |

## Pemetaan Materi PBO 1–14

| Materi | Implementasi |
|---|---|
| Class & Object | `App\Models\Land`, `Crop`, `PlantingSchedule`, `Harvest`, `App\Domain\Harvest\HarvestReport` |
| Property & Method | Properti model, relasi Eloquent, dan method domain seperti `Crop::estimatedYield()` |
| Constructor & Destructor | `App\Domain\Crops\CropPlant::__construct()` dan `__destruct()` |
| Encapsulation | Properti private/protected dan getter/setter pada `CropPlant` |
| Inheritance | `FoodCrop` dan `HorticultureCrop` mewarisi abstract `CropPlant` |
| Polymorphism | Overriding `estimateYield()` dan `cropType()` untuk dua jenis tanaman |
| Abstraction | `App\Domain\Crops\CropPlant` |
| Interface | `App\Domain\Crops\YieldEstimator` |
| Static, Final, Trait | `HarvestReport::formatKilograms()` (static), `TracksHarvestStatistics` |
| Exception Handling | `InvalidPlantingException`, `try-catch` di `FarmResourceController`, dan transaksi `PlantingService` |
| Relasi Objek & Database | `User`, `Land`, `Crop`, `PlantingSchedule`, `Harvest` beserta relasi Eloquent |
| MVC & Service Layer | `routes/web.php`, `app/Http/Controllers/`, `app/Services/PlantingService.php`, `app/Models/`, `resources/views/` |
| Testing & Publikasi | `tests/Feature/FarmManagementTest.php`, `tests/Unit/CropYieldTest.php`, README dan tautan demo di bawah |
| Materi ke-14 / publikasi | Siapkan screenshot aplikasi berjalan dan unggah video demo ke YouTube sebelum pengumpulan. |

Lokasi domain:

- `app/Domain/Crops/CropPlant.php`
- `app/Domain/Crops/FoodCrop.php`
- `app/Domain/Crops/HorticultureCrop.php`
- `app/Domain/Crops/YieldEstimator.php`
- `app/Domain/Harvest/HarvestReport.php`
- `app/Domain/Harvest/TracksHarvestStatistics.php`
- `app/Exceptions/InvalidPlantingException.php`
- `app/Services/PlantingService.php`
- `app/Http/Middleware/EnsureUserIsAdmin.php`

## Instalasi di XAMPP

Pastikan XAMPP (Apache dan MySQL) aktif, lalu buka terminal pada folder project.

```powershell
cd C:\xampp\htdocs\pbo-laravel-39-pertanian
composer install
Copy-Item .env.example .env
php artisan key:generate
```

1. Buka `http://localhost/phpmyadmin`, buat database bernama `taniruang` dengan collation `utf8mb4_unicode_ci`.
2. Pastikan konfigurasi `.env`:

```dotenv
APP_NAME=TaniRuang
APP_URL=http://localhost/pbo-laravel-39-pertanian/public
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taniruang
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` jika MySQL lokal memiliki kredensial berbeda. Jalankan migrasi dan data demo:

```powershell
php artisan migrate --seed
```

### Menjalankan aplikasi

Cara paling konsisten untuk instalasi Laravel lokal:

```powershell
php artisan serve
```

Buka URL yang ditampilkan Artisan (umumnya `http://127.0.0.1:8000`). Untuk Apache XAMPP gunakan `http://localhost/pbo-laravel-39-pertanian/public`; pastikan `mod_rewrite` aktif dan document root diarahkan ke folder `public` untuk deployment yang lebih aman.

## Pengujian

```powershell
php artisan test
```

## Screenshot dan Video Demo

Dashboard aplikasi yang berjalan:

![Dashboard TaniRuang](docs/screenshots/dashboard.png)

- Screenshot halaman CRUD tambahan: **opsional, tambahkan ke folder `docs/screenshots/` bila diperlukan.**
- Video YouTube: **tempelkan tautan video demonstrasi project setelah diunggah.**

## Riwayat Git

Buat commit bertahap selama praktikum sesuai progres materi 1–14. Jangan mengunggah semua progres dalam satu commit akhir.
