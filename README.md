# Medika Hospital — Aplikasi Data Rekam Medis Pasien

Proyek **Ujian Akhir Semester (UAS) Mata Kuliah Rekayasa Web** — Program Studi Sistem Informasi S-1, Fakultas Ilmu Komputer, Universitas Pamulang (Semester Ganjil TA 2026/2027).

- **Mahasiswa:** Abdul Rafi Hidayatullah
- **NIM:** `251011701123` (Digit terakhir `3` → **Data Rekam Medis Pasien**)
- **Database MySQL:** `db_uas_251011701123`
- **Teknologi:** Laravel 12, PHP 8.3+, Bootstrap 5, MySQL, jQuery, DataTables, dan DomPDF (`barryvdh/laravel-dompdf`) — tanpa Filament, Livewire, Jetstream, Breeze, Nova, atau Voyager.
- **Antarmuka UI:** Bootstrap 5 (`public/vendor/bootstrap/`, `public/css/app-bootstrap.css`) diterapkan pada Frontend Publik (`resources/views/layouts/template.blade.php`) maupun Backend Admin (`resources/views/layouts/admin.blade.php`).

## Fitur Utama

1. **Halaman Depan Publik (`/`)**: Dapat diakses tanpa login, menampilkan data rekam medis pasien secara informatif dan menarik (kartu data, statistik ringkas, pencarian & filter dokter, serta halaman **Lihat Detail** `/rekam-medis/{id}`), terpisah sepenuhnya dari autentikasi admin.
2. **Backend Login Admin (`/admin/login`)**: Halaman autentikasi backend terpisah yang membatasi akses ke panel pengelolaan data menggunakan tabel `users` dengan kolom `username` dan `password`.
3. **Dashboard & CRUD Lengkap (`/admin/rekam-medis`)**:
   - Controller `RekamMedisController` lengkap dengan fungsi `index()`, `create()`, `show()`, `store()`, `edit()`, `update()`, dan `destroy()`.
   - Model `RekamMedis` & tabel `rekam_medis` dengan 6 kolom wajib: `id_pasien`, `gambar`, `nama_pasien`, `diagnosa`, `dokter`, `tanggal_kunjungan`.
   - Daftar data menggunakan **jQuery DataTables** (pencarian, pengurutan kolom, jumlah entri, paginasi).
   - Validasi input server-side lengkap berbahasa Indonesia dan redirect ke halaman daftar setelah operasi CRUD berhasil.
4. **Export Laporan PDF**: Unduh laporan seluruh data rekam medis lengkap dengan gambar pasien dalam format PDF (`/admin/rekam-medis/export-pdf`).

## Cara Menjalankan Secara Lokal (Laragon / XAMPP)

1. Pastikan service **MySQL** di Laragon/XAMPP sudah aktif, lalu buat database `db_uas_251011701123`.
2. Salin `.env.example` menjadi `.env` (jika belum ada) dan pastikan konfigurasi MySQL sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_251011701123
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan perintah berikut di terminal:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
4. Buka di browser:
   - **Frontend Publik (User):** `http://127.0.0.1:8000`
   - **Backend Admin (Login):** `http://127.0.0.1:8000/admin/login` (atau langsung `http://127.0.0.1:8000/admin`)

### Akun Login Admin

- **Username:** `admin`
- **Password:** `DemoUas123!`

## Pengujian

```bash
php artisan test
```
