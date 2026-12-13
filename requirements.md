# Kebutuhan proyek Klinik Sehat

## Konteks tugas

- Mata kuliah: Rekayasa Web, UAS Semester Ganjil 2026/2027.
- Mahasiswa: Abdul Rafi Hidayatullah.
- NIM: 251011701123. Digit terakhir 3, sehingga kategorinya **Data Rekam Medis Pasien**.
- Judul proyek: Klinik Sehat — Rekam Medis.
- Framework yang diminta materi: Laravel 12 atau lebih baru. Antarmuka menggunakan HTML, CSS, dan JavaScript; autentikasi dan CRUD dibuat tanpa Filament, Livewire, Jetstream, Breeze, Laravel Nova, Voyager, atau paket admin sejenis.

## Fitur yang wajib

1. Halaman publik yang memperkenalkan aplikasi dan menampilkan ringkasan demo tanpa membuka identitas atau diagnosa pasien.
2. Form login dan logout berbasis username/password. Hanya pengguna terautentikasi yang boleh membuka area admin.
3. Dashboard admin dengan ringkasan jumlah catatan dan tautan ke pengelolaan data.
4. CRUD data rekam medis pasien dengan kolom wajib: ID Pasien, Gambar, Nama Pasien, Diagnosa, Dokter, dan Tanggal Kunjungan.
5. Validasi server-side untuk tambah dan ubah data, termasuk format serta ukuran gambar.
6. Tabel admin responsif dengan pencarian, status kosong yang jelas, dan aksi edit/hapus.
7. Ekspor laporan data ke PDF.
8. Source terstruktur agar mudah dirawat dan dibuka di Visual Studio Code.

## Batasan dan asumsi

- Seluruh identitas, nama, diagnosa, dokter, dan tanggal pada data awal adalah data sintetis untuk tugas kuliah. Jangan memasukkan data pasien nyata.
- Halaman publik hanya menampilkan statistik agregat dan informasi proyek. Rincian catatan tersedia di area login.
- Arsip `Rekayasa_WEb.zip` berisi dokumen soal dan ketentuan pengumpulan, tetapi tidak menyertakan folder template Solid State. Susunan dan pola komponennya akan diadaptasi, bukan menyalin berkas template.
- Untuk pengembangan lokal, proyek menggunakan SQLite agar mudah dijalankan. Deploy Wasmer yang memerlukan data persisten harus menggunakan database MySQL-kompatibel eksternal.
- Dokumen pengumpulan akhir meminta satu PDF `UAS_RekayasaWeb_NIM_Nama.pdf`, repo GitHub publik, URL deploy, screenshot seluruh halaman, serta username/password demo. Email pengumpulan: afif@unpam.ac.id dengan subject `UAS Rekayasa Web - Kode Kelas`.

## Kriteria selesai

- `php artisan test` lulus pada database uji SQLite terisolasi.
- Login berhasil dan halaman admin menolak pengunjung anonim.
- CRUD memvalidasi masukan dan tetap mempertahankan berkas gambar lama saat edit.
- Ekspor PDF dapat diunduh oleh admin.
- Tautan `/`, `/login`, dan halaman admin tampil pada layout responsif.
- Panduan Wasmer menyebut konfigurasi database eksternal, lingkungan rahasia, serta keterbatasan penyimpanan berkas pada filesystem deployment.
