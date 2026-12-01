# Arsitektur Aplikasi – Sekolah Minggu Digital Iman Mendrofa

## 1. Ringkasan Teknologi
- **Backend**: Laravel 11 (`PHP >= 8.2`), arsitektur MVC + Service Layer (`GameScoringService`, `MediaStorageService`, `LeaderboardService`).
- **Frontend**: Laravel Blade, Bootstrap 5.3, Lucide Icons, Chart.js 4, Mobile-First responsive design.
- **Database**: MySQL 8+ (kompatibel penuh dengan MariaDB/MySQL di shared hosting YoHost).
- **Object Storage**: Cloudflare R2 melalui `league/flysystem-aws-s3-v3` (disk `s3`). Semua gambar otomatis dikonversi dan dikompresi ke format **WebP** menggunakan ekstensi PHP GD.
- **Tanpa Ketergantungan Berat**: Tidak memerlukan Redis, Docker, Node.js server aktif, atau queue worker daemon. Session dan cache menggunakan driver `file` standar.

## 2. Struktur Role & Keamanan
1. **Admin (`/admin/*`)**: Kelola seluruh sistem (guru, anak, kelas, kategori, permainan, soal, media R2, laporan, pengaturan).
2. **Guru (`/teacher/*`)**: Pantau peserta didik, perkembangan anak, hasil permainan, peringkat kelas, serta kelola permainan & soal.
3. **Anak (`/child/*`)**: Login dengan Kode Peserta + PIN (rate-limited 5x/menit). Tidak memiliki akses ke dashboard guru/admin (`RoleMiddleware` mengembalikan HTTP 403).
4. **Anti-Manipulasi Skor**: Jawaban dikirim ke server (`/child/sessions/{session}/answer`) untuk diverifikasi terhadap `question_options.is_correct`. Penyelesaian sesi (`/complete`) menggunakan `DB::transaction` dengan `lockForUpdate()` dan unique constraint pada `point_transactions` agar poin tidak pernah terhitung ganda.
