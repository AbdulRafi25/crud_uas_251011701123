# Arsitektur dan arah visual

## Arah desain

**Gerakan desain:** antarmuka layanan kesehatan editorial yang minimal, terang, dan berorientasi keterbacaan.

**Prinsip inti:** data mudah dipindai; privasi terlihat dalam perilaku UI; formulir jelas; layout tetap nyaman di layar sempit.

**Palet:** latar `#FAFAFA`, permukaan `#FFFFFF`, teks `#18181B`, garis `#E4E4E7`, dan aksen teal tenang untuk status serta tindakan utama.

**Tata letak:** halaman publik memakai navigasi ringkas, pembuka berisi pesan privasi dan satu gambar klinik, ringkasan statistik, penjelasan alur, lalu footer. Halaman admin memakai navigasi samping pada desktop dan navigasi ringkas pada mobile, dengan judul halaman, kartu ringkasan, tabel, dan form.

**Motif:** label demo sintetis yang konsisten, garis batas tipis, serta avatar ilustratif tanpa foto pasien. Ikon dibuat sebagai SVG sederhana agar tidak menambah dependency.

**Interaksi:** setiap aksi CRUD memiliki label dan pesan hasil yang jelas. Hapus perlu konfirmasi. Error validasi ditempatkan di dekat kolom yang bermasalah. Pencarian tabel bekerja di sisi klien tanpa mengirim detail pasien ke halaman publik.

**Animasi:** transisi warna/bayangan singkat untuk hover dan fokus; hormati `prefers-reduced-motion`; tidak memakai animasi dekoratif berat.

**Tipografi:** system sans-serif dengan hirarki judul, teks isi, label, dan angka statistik yang berbeda.

**Brand:** Klinik Sehat adalah demo administrasi rekam medis untuk UAS, dengan batas publik/admin yang mudah dipahami. Karakter: tenang, rapi, transparan.

**Wordmark:** tanda silang medis abstrak sederhana di dalam kotak membulat, disertai wordmark “Klinik Sehat”. Aksen khas: teal.

**Suara antarmuka:** langsung dan bersahabat. Contoh: “Data contoh untuk demonstrasi” dan “Rincian pasien hanya tersedia setelah admin masuk.”

## Struktur aplikasi

- `routes/web.php` mendefinisikan route publik, autentikasi khusus, dan route admin dengan middleware `auth`.
- `app/Http/Controllers/PublicController.php` menyajikan landing page tanpa data pasien individual.
- `app/Http/Controllers/Auth/LoginController.php` menangani autentikasi username/password dan sesi.
- `app/Http/Controllers/Admin/` berisi dashboard, CRUD pasien, serta ekspor laporan.
- `app/Models/Patient.php` dan migrasi mendefinisikan rekam medis. Tabel `users` memiliki kolom username untuk login.
- `resources/views/public/` berisi halaman publik. `resources/views/auth/` memuat form login. `resources/views/admin/` memuat dashboard, tabel, form, dan PDF Blade.
- `public/css/` memuat stylesheet modular yang disajikan langsung tanpa bundler; `public/js/` memuat pencarian tabel dan perilaku menu.
- `public/images/` menyimpan gambar pembuka klinik, ilustrasi placeholder pasien sintetis, dan catatan sumber aset.
- `database/seeders/` mengisi akun admin dan catatan demo menggunakan data sintetis serta operasi `firstOrCreate` agar seed berulang tidak menimpa edit pengguna.

## Penyimpanan dan konfigurasi

SQLite adalah default untuk komputer mahasiswa. Konfigurasi koneksi MySQL menerima `DATABASE_URL` dari layanan yang menginjeksikannya, termasuk database terkelola Manus dan Wasmer dengan MySQL-compatible eksternal. Jangan menjalankan migrasi tulis pada database bersama untuk keperluan pengujian; PHPUnit menggunakan SQLite terpisah.

Upload gambar disimpan pada Laravel public storage untuk demonstrasi lokal. Filesystem Wasmer bersifat sementara; gambar perlu dipindahkan ke object storage jika ingin bertahan melewati restart atau scale-out. Jangan memasukkan data medis nyata pada proyek atau deploy UAS.
