# Hosting Klinik Sehat di Wasmer Edge

Panduan ini mengikuti [panduan Laravel Wasmer Edge](https://docs.wasmer.io/edge/guides/laravel) dan [quickstart PHP Wasmer](https://docs.wasmer.io/edge/guides/php). Deployment menjalankan PHP pada Wasmer Edge; datanya tetap sintetis.

## 1. Siapkan aplikasi di VS Code

Pasang PHP 8.3 atau lebih baru, Composer, dan Wasmer CLI. Buka folder proyek di VS Code, lalu jalankan:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Untuk uji lokal gunakan SQLite sesuai langkah pada [README.md](README.md). Jalankan migrasi dan seed lokal:

```bash
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Pastikan halaman publik, login, CRUD admin, unggah gambar contoh, dan tombol ekspor PDF berfungsi sebelum deploy.

## 2. Unggah source ke repository GitHub publik

Buat repository baru dengan visibilitas **Public** pada akun [AbdulRafi25](https://github.com/AbdulRafi25). Jangan menambahkan file `.env`, kredensial database, atau data pasien nyata.

```bash
git init
git add .
git commit -m "Build Klinik Sehat UAS"
git branch -M main
git remote add origin https://github.com/AbdulRafi25/NAMA_REPOSITORY.git
git push -u origin main
```

Ganti `NAMA_REPOSITORY` sesuai nama repo yang dibuat. Simpan tautan repo untuk PDF pengumpulan.

## 3. Siapkan database MySQL yang persisten

Filesystem container Wasmer Edge bersifat sementara. Jangan memakai SQLite lokal sebagai database produksi, karena file database dapat hilang saat container diganti.

Buat database MySQL-kompatibel, misalnya TiDB Cloud. Panduan [Laravel dengan MySQL-compatible TiDB di Wasmer](https://docs.wasmer.io/edge/guides/laravel/with-mysql) menjelaskan pilihan ini. Gunakan halaman koneksi TiDB untuk mengambil host, port, nama database, username, password, dan pengaturan TLS yang tepat.

Konfigurasikan environment untuk aplikasi Wasmer melalui pengaturan environment/secrets aplikasi. Nilainya tidak ditaruh di GitHub:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_KEY`: salin key hasil `php artisan key:generate` secara aman dari `.env` lokal ke Wasmer Secret.
- `DB_CONNECTION=mysql`
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`: gunakan nilai koneksi MySQL yang diberikan provider.
- `SESSION_SECURE_COOKIE=true`
- `SESSION_SAME_SITE=none`

`config/database.php` proyek ini juga menerima `DATABASE_URL` apabila penyedia menyediakan DSN. Pilih `DATABASE_URL` **atau** sekumpulan `DB_*`, jangan mengatur dua koneksi berbeda bersamaan. Gunakan panel Wasmer untuk secrets bila tersedia. Hindari menempelkan password sungguhan ke command yang tersimpan di riwayat shell.

Jika `DB_*` tidak diatur, jalankan migrasi hanya setelah koneksi database produksi telah dikonfigurasi dengan benar:

```bash
php artisan migrate --force
php artisan db:seed --class=DatabaseSeeder --force
```

Seeder menambahkan akun dan catatan **demo sintetis** tanpa menimpa catatan yang sudah ada. Jangan seeding database yang berisi data nyata. Ganti password admin sebelum aplikasi dapat diakses publik.

## 4. Siapkan manifest Wasmer

File `wasmer.toml` di root mengacu pada runtime PHP 8.3.4 dan menyajikan folder `public/` Laravel. Bentuk manifest ini mengadaptasi konfigurasi yang dicantumkan dalam [panduan Laravel Wasmer](https://docs.wasmer.io/edge/guides/laravel).

Pastikan dependency Laravel tersedia sebelum upload. Di root repository:

```bash
composer install --no-dev --optimize-autoloader
```

Jangan masukkan `.env` ke dalam repository atau paket. Jangan menjalankan `config:cache` sebelum environment Wasmer diatur, karena cache konfigurasi yang dibuat lokal bisa mengunci nilai serta path mesin lokal. Starter Wasmer juga mencatat bahwa cache Laravel dengan path absolut perlu disesuaikan ke `/app`.

Uji package PHP secara lokal:

```bash
wasmer login
wasmer run .
```

Buka alamat lokal `http://localhost:8080` yang dilaporkan oleh Wasmer. Bila shell memerlukan instalasi, ikuti [instalasi Wasmer CLI](https://docs.wasmer.io/install).

## 5. Deploy ke Wasmer Edge

Dari folder proyek yang berisi `wasmer.toml`, jalankan:

```bash
wasmer deploy
```

Pilih namespace akun, konfirmasi nama aplikasi, lalu ikuti prompt Wasmer sampai deployment selesai. Wasmer menampilkan URL `.wasmer.app`. Untuk memperbarui versi setelah source berubah, jalankan kembali `wasmer deploy`.

Buka URL deploy dan uji landing page, login admin, CRUD, serta unduh laporan. Jangan menyatakan deployment selesai sebelum URL tersebut berhasil diuji.

## 6. Penyimpanan gambar dan akun demo

Gambar yang diunggah saat runtime saat ini memakai Laravel public storage. Penyimpanan filesystem instance Wasmer bersifat sementara; gunakan object storage S3-compatible jika unggahan perlu bertahan saat restart atau scaling. Projek ini ditujukan untuk demonstrasi akademik, bukan sistem klinis produksi.

Akun demo source: username `admin`, password `DemoUas123!`. Ganti password setelah membuat pengguna admin di database persisten, kemudian jangan bagikan kata sandi aktual pada repository. Dokumen pengumpulan kampus meminta kredensial akses; taruh kredensial yang memang aktif di PDF akhir, bukan di source publik.

## 7. Checklist PDF UAS

Sebelum mengirim satu file `UAS_RekayasaWeb_251011701123_AbdulRafiHidayatullah.pdf`, isi kelas/kode kelas, judul proyek, URL repo publik, URL Wasmer, dan screenshot setiap halaman. Lampirkan username/password akses demo yang sudah Anda set. Ketentuan sumber meminta email ke `afif@unpam.ac.id` dengan subject `UAS Rekayasa Web - Kode Kelas`.

> Jangan mengunggah atau menggunakan rekam medis asli. Situs ini tidak menerapkan kontrol privasi, audit, atau perlindungan yang diperlukan untuk data kesehatan produksi.

## Referensi resmi

- [Deploy Laravel ke Wasmer Edge](https://docs.wasmer.io/edge/guides/laravel)
- [Quickstart PHP Wasmer Edge](https://docs.wasmer.io/edge/guides/php)
- [Laravel dengan MySQL-compatible TiDB](https://docs.wasmer.io/edge/guides/laravel/with-mysql)
- [Wasmer Edge supported frameworks and languages](https://docs.wasmer.io/edge/learn/supported-frameworks-and-languages)
