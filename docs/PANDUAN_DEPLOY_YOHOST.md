# Panduan Deployment Shared Hosting YoHost, Backup & Panduan Admin

## A. Persyaratan Hosting (YoHost cPanel)
1. **Versi PHP**: Pilih **PHP 8.2** atau **8.3** melalui *Select PHP Version* / *MultiPHP Manager*.
2. **Ekstensi PHP Wajib**: `pdo_mysql`, `gd` (dengan dukungan WebP), `fileinfo`, `mbstring`, `openssl`, `curl`, `zip`.
3. **Database**: Buat database MySQL baru dan user MySQL di cPanel (*MySQL Databases*), lalu import file backup SQL `database/sekolah_minggu_backup.sql` via **phpMyAdmin** (atau jalankan `php artisan migrate --force`).

## B. Konfigurasi `.env` Produksi

### Opsi 1: Backblaze B2 (Bucket Private – Gratis 10 GB tanpa kartu kredit)
```env
APP_NAME="Sekolah Minggu Digital"
APP_ENV=production
APP_KEY=base64:ISI_DENGAN_APP_KEY_ANDA
APP_DEBUG=false
APP_URL=https://sekolahminggu.domainanda.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_db_yohost
DB_USERNAME=user_db_yohost
DB_PASSWORD=password_db_yohost

SESSION_DRIVER=file
CACHE_DRIVER=file
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=isi_keyID_backblaze
AWS_SECRET_ACCESS_KEY=isi_applicationKey_backblaze
AWS_DEFAULT_REGION=isi_region_backblaze
AWS_BUCKET=nama_bucket_anda
AWS_ENDPOINT=https://s3.<REGION>.backblazeb2.com
AWS_URL=
AWS_USE_PATH_STYLE_ENDPOINT=true
AWS_PUBLIC_BUCKET=false
```

### Opsi 2: Cloudflare R2 (Bucket Public)
```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=isi_access_key_r2
AWS_SECRET_ACCESS_KEY=isi_secret_key_r2
AWS_DEFAULT_REGION=auto
AWS_BUCKET=nama_bucket_r2
AWS_ENDPOINT=https://<ACCOUNT_ID>.r2.cloudflarestorage.com
AWS_URL=https://pub-xxxx.r2.dev
AWS_USE_PATH_STYLE_ENDPOINT=false
AWS_PUBLIC_BUCKET=true
```

## C. Langkah Upload ke YoHost
1. Kompres seluruh folder proyek (kecuali `.git` dan file sementara) lalu ekstrak di luar `public_html`, misalnya `/home/username/kuis-alkitab`.
2. Pindahkan atau hubungkan isi folder `public/` ke `public_html/` (sesuaikan path `require __DIR__.'/../kuis-alkitab/vendor/autoload.php'` di `index.php` bila dipisah).
3. Pastikan permission folder `storage/` dan `bootstrap/cache/` adalah `755`.
4. Aktifkan SSL/HTTPS (*AutoSSL* di cPanel) agar halaman anak & admin aman.

## D. Backup Database Berkala
- **Melalui cPanel / phpMyAdmin**: Buka phpMyAdmin → pilih database → tab **Export** → **Quick / SQL** → **Go** setiap bulan atau sebelum pembaruan besar.
- **Melalui SSH / Terminal**:
  ```bash
  mysqldump -u USER_DB -p NAMA_DB > backup_sekolah_minggu_$(date +%F).sql
  ```

## E. Panduan Singkat Admin & Guru
1. **Login Staf** (`/staff/login`):
   - **Admin**: `admin` / `admin1234` *(segera ganti password di menu Data Guru / database setelah online)*.
   - **Guru**: `guru1` / `guru1234`.
2. **Menambah Anak Sekolah Minggu**: Buka menu **Data Anak** → isi Kode Peserta (misal `BTH004`), Nama, Nama Panggilan, Kelas, dan PIN (minimal 4 angka).
3. **Menambah Soal & Gambar**: Buka **Kelola Pertanyaan** → pilih permainan, pilih gambar tersimpan atau unggah gambar baru (ukuran bebas, otomatis dikompres ke WebP ke Backblaze B2).
4. **Menampilkan di TV / Videotron Kelas**: Login sebagai Guru/Admin → klik **Mode Presentasi TV** → pilih permainan → tekan `F` untuk *Fullscreen* → gunakan `Spasi` / `→` untuk pindah dari **Slide 1 (Soal)** ke **Slide 2 (Jawaban & Pembahasan)**.
