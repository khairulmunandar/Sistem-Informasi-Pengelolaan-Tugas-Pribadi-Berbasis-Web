# Sistem Informasi Pengelolaan Tugas Pribadi Berbasis Web
### Menggunakan Framework Laravel dan Database MySQL dengan Metode CRUD

Tugas Proyek Perangkat Lunak (Framework Laravel) - **Kelompok 5**


[![Kunjungi Website](https://img.shields.io/badge/Kunjungi-Website-2563EB?style=for-the-badge)](https://task-manager.is-great.net/)

## 1. Anggota Kelompok

| No | Nama | NPM | GitHub | Tugas |
|---|---|---|---|---|
| 1 | Khairul Munandar | 24105111052 | khairulmunandar | Database (migration, model, seeder) |
| 2 | Muksalmina Adami | 24105111016 | Muksalminaadami| Layout & Dashboard |
| 3 | Faisal Maulana | 24105111026 | maulanamol79-design | CRUD Kategori & Kalender |
| 4 | Safwal Sya'ban | 24105111027 | safwal270905 | CRUD Tugas & Status Selesai |
| 5 | Muahmmad Zuhdi | 24105111001 | zuhdimuhammad798-stack’s| Routing, Otentikasi, Riwayat, Dokumentasi |

## 2. Latar Belakang
Pengelolaan tugas harian secara manual sering kali membuat jadwal terlewat, prioritas tugas tidak jelas, serta catatan kegiatan yang kurang terstruktur. Aplikasi *Personal Task Manager* ini dikembangkan untuk memudahkan pengguna dalam mencatat, mengkategorikan, menjadwalkan, serta memantau riwayat penyelesaian tugas harian secara terpusat dan efisien.

## 3. Tujuan
Membangun aplikasi web manajemen tugas pribadi menggunakan Laravel dan MySQL dengan menerapkan metode **CRUD** (Create, Read, Update, Delete) secara optimal serta fitur antarmuka yang responsif.

## 4. Fitur
- **Otentikasi**: Login dan logout, termasuk opsi "ingat saya". Seeder menyediakan akun demo untuk pengujian lokal.
- **Dashboard**: Ringkasan total tugas menurut status, lima tugas aktif dengan tenggat terdekat, serta lima tugas terbaru.
- **CRUD Kategori**: Pengelompokan tugas berdasarkan kategori tertentu (misal: Kuliah, Pribadi, Pekerjaan).
- **CRUD Daftar Tugas**: Pengelolaan tugas dengan judul, deskripsi, kategori, prioritas, tanggal mulai opsional, tenggat, dan status. Daftar dapat dicari serta difilter berdasarkan kategori, prioritas, dan status.
- **Kalender Tugas**: Kalender bulanan yang menampilkan tugas berdasarkan tanggal tenggat dan status.
- **Riwayat Tugas**: Daftar tugas selesai yang dapat dicari dan difilter berdasarkan kategori.
- Navigasi responsif dengan menu *sidebar* tipe *hamburger* (off-canvas) serta tema warna yang modern dan elegan.

## 5. Tangkapan Layar

### Dashboard
![Dashboard](docs/screenshots/dashboard.jpg)

### Daftar Tugas
![Daftar Tugas](docs/screenshots/tasks.jpg)

### Kalender Tugas
![Kalender Tugas](docs/screenshots/calendar.jpg)

## 6. Penerapan Metode CRUD

| Operasi | Tugas | Kategori |
|---|---|---|
| **Create** | `create()`, `store()` - GET `/tasks/create`, POST `/tasks` | `create()`, `store()` - GET `/categories/create`, POST `/categories` |
| **Read** | `index()`, `show()` - GET `/tasks`, GET `/tasks/{task}` | `index()` - GET `/categories` |
| **Update** | `edit()`, `update()` - GET `/tasks/{task}/edit`, PUT `/tasks/{task}` | `edit()`, `update()` - GET `/categories/{category}/edit`, PUT `/categories/{category}` |
| **Delete** | `destroy()` - DELETE `/tasks/{task}` | `destroy()` - DELETE `/categories/{category}` |
| **Ubah status** | `updateStatus()` - PATCH `/tasks/{task}/status` | - |

Route didefinisikan secara eksplisit di `routes/web.php` (bukan `Route::resource`). Route dashboard, tugas, kategori, kalender, riwayat, dan logout dilindungi middleware `auth`; halaman `/` mengarahkan pengguna ke dashboard atau login. Data tugas dan kategori dibatasi pada pengguna yang sedang login. Validasi input dilakukan di sisi server.

## 7. Struktur Database

Migrasi aplikasi membuat tabel inti berikut. Migrasi bawaan Laravel juga membuat tabel pendukung seperti `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, dan `failed_jobs`. Contoh konfigurasi di bagian instalasi memakai MySQL dengan nama database `personal_task_manager`.

**users**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint (PK) | |
| name | varchar(255) | nama pengguna |
| email | varchar(255), unik | alamat email |
| email_verified_at | timestamp, nullable | waktu verifikasi email |
| password | varchar(255) | hash kata sandi |
| remember_token | varchar(100), nullable | token "ingat saya" |
| created_at, updated_at | timestamp | waktu pembuatan dan perubahan |

**categories**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint (PK) | |
| user_id | bigint (FK) | relasi ke `users.id`, hapus berantai |
| name | varchar(100) | nama kategori |
| description | text, nullable | deskripsi kategori |
| created_at, updated_at | timestamp | waktu pembuatan dan perubahan |

**tasks**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint (PK) | |
| user_id | bigint (FK) | relasi ke `users.id`, hapus berantai |
| category_id | bigint (FK) | relasi ke `categories.id`, hapus berantai |
| title | varchar(200) | judul tugas |
| description | text, nullable | deskripsi tugas |
| priority | enum | `rendah`, `sedang` (default), atau `tinggi` |
| start_date | date, nullable | tanggal mulai |
| due_date | date | tanggal tenggat |
| status | enum | `belum_dikerjakan` (default), `sedang_dikerjakan`, atau `selesai` |
| completed_at | timestamp, nullable | waktu tugas diselesaikan |
| created_at, updated_at | timestamp | waktu pembuatan dan perubahan |

## 8. Struktur File Utama
```
app/Models/Task.php, Category.php, User.php
app/Http/Controllers/DashboardController.php, TaskController.php, CategoryController.php, CalendarController.php, HistoryController.php, AuthController.php
database/migrations/*_create_tasks_table.php, *_create_categories_table.php, *_create_users_table.php
database/seeders/DatabaseSeeder.php
resources/views/layouts/app.blade.php
resources/views/dashboard/index.blade.php
resources/views/tasks/*, resources/views/categories/*, resources/views/calendar/*, resources/views/history/*
public/css/style.css
routes/web.php
```

## 9. Teknologi
Laravel 13 (`^13.17`), PHP 8.3+, MySQL 8.0.30, Bootstrap 5.3.3, Bootstrap Icons 1.11.3 (CDN), CSS kustom, Laragon, Git & GitHub.

## 10. Cara Instalasi (Laragon)

```bash
git clone https://github.com/khairulmunandar/personal-task-manager.git
cd personal-task-manager
composer install
copy .env.example .env
php artisan key:generate
php artisan config:clear
```

Konfigurasi MySQL di `.env.example` sudah disiapkan untuk Laragon. Setelah menyalinnya ke `.env`, pastikan nilainya sesuai dengan konfigurasi MySQL lokal:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=personal_task_manager
DB_USERNAME=root
DB_PASSWORD=
```

Buat database bernama `personal_task_manager` melalui HeidiSQL/phpMyAdmin, lalu jalankan migrasi dan seeder:
```bash
php artisan migrate --seed
php artisan serve
```
Buka aplikasi pada browser di alamat: `http://127.0.0.1:8000`

Akun demo yang dibuat oleh seeder:

| Email | Kata sandi |
|---|---|
| `admin@gmail.com` | `password123` |

Gunakan akun tersebut hanya untuk demo/pengembangan lokal; ganti kredensial sebelum aplikasi dipakai di lingkungan produksi.

## 11. Pembagian Kerja & Kontribusi GitHub
Setiap anggota bekerja pada *branch* masing-masing dan melakukan *commit* melalui akun GitHub masing-masing.

| Anggota | File yang Dikerjakan |
|---|---|
| Khairul Munandar | Migrasi database (`tasks`, `categories`, `users`), Model, dan `DatabaseSeeder` |
| Muksalmina Adami | `layouts/app.blade.php`, `DashboardController`, `dashboard/index.blade.php` |
| Faisal Maulana | `CategoryController`, `CalendarController`, *views* Kategori dan Kalender |
| Safwal Sya'ban | `TaskController`, *views* Daftar Tugas (*Create, Edit, Index, Show*) |
| Muahmmad Zuhdi | `AuthController`, `HistoryController`, `routes/web.php`, README, dan pengujian |

## 12. Kesimpulan
Aplikasi *Personal Task Manager* berhasil dibangun dengan menerapkan metode CRUD secara lengkap untuk pengelolaan tugas dan kategori. Seluruh fitur navigasi, kalender, riwayat, serta tampilan responsif dengan *hamburger menu* telah berjalan dengan baik.

## 13. Checklist Tugas

- [x] Membuat aplikasi Laravel sesuai judul proyek
- [x] Membuat struktur database dan fitur CRUD (Tugas & Kategori)
- [x] Menerapkan metode CRUD secara fungsional
- [x] Mengunggah *source code* ke GitHub
- [x] Setiap anggota melakukan *commit* sesuai tugasnya
- [x] Menyusun dokumentasi laporan melalui `README.md`
- [x] Uji coba dan demo aplikasi
