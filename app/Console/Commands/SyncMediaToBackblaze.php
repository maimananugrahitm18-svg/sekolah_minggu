<?php

namespace App\Console\Commands;

use App\Models\Game;
use App\Models\MediaAsset;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SyncMediaToBackblaze extends Command
{
    protected $signature = 'media:sync-backblaze {--delete-local : Hapus file lokal di public/images setelah berhasil diunggah}';

    protected $description = 'Memindahkan gambar aset lokal (/images/...) ke penyimpanan cloud Backblaze B2 (disk s3)';

    public function handle(): int
    {
        $bucket = config('filesystems.disks.s3.bucket');
        $key = config('filesystems.disks.s3.key');

        if (empty($bucket) || empty($key)) {
            $this->error('Konfigurasi Backblaze B2 (AWS_BUCKET / AWS_ACCESS_KEY_ID) di .env belum diisi.');

            return self::FAILURE;
        }

        $assets = MediaAsset::query()
            ->where('public_url', 'like', '/images/%')
            ->orderBy('id')
            ->get();

        if ($assets->isEmpty()) {
            $this->info('Semua aset gambar sudah berada di cloud. Tidak ada file lokal yang perlu dipindahkan.');

            return self::SUCCESS;
        }

        $disk = Storage::disk('s3');
        $isPublic = (bool) config('filesystems.disks.s3.public_bucket', true);
        $deleteLocal = (bool) $this->option('delete-local');
        $moved = 0;

        foreach ($assets as $asset) {
            $oldPublicUrl = (string) $asset->public_url;
            $localPath = public_path(ltrim($oldPublicUrl, '/'));

            if (! is_file($localPath)) {
                $this->warn("File lokal tidak ditemukan, dilewati: {$oldPublicUrl}");
                continue;
            }

            $relative = ltrim((string) preg_replace('#^/?images/#', '', (string) $asset->storage_path), '/');
            $cloudPath = 'games/' . $relative;
            $bytes = (string) file_get_contents($localPath);

            $uploaded = $isPublic
                ? $disk->put($cloudPath, $bytes, 'public')
                : $disk->put($cloudPath, $bytes);

            if (! $uploaded) {
                $this->error("Gagal mengunggah {$cloudPath} ke Backblaze B2.");

                return self::FAILURE;
            }

            if ($isPublic) {
                $baseUrl = rtrim((string) config('filesystems.disks.s3.url'), '/');
                $newPublicUrl = $baseUrl !== '' ? "{$baseUrl}/{$cloudPath}" : $disk->url($cloudPath);
            } else {
                $newPublicUrl = '/media-asset/' . $asset->id;
            }

            $asset->update([
                'storage_path' => $cloudPath,
                'public_url' => $newPublicUrl,
                'file_size' => strlen($bytes),
            ]);

            Game::where('thumbnail', $oldPublicUrl)->update([
                'thumbnail' => $newPublicUrl,
            ]);

            if ($deleteLocal) {
                @unlink($localPath);
            }

            $moved++;
            $this->line("OK: {$oldPublicUrl} -> {$cloudPath} ({$newPublicUrl})");
        }

        $this->info("Selesai memindahkan {$moved} file ke Backblaze B2 (bucket: {$bucket}).");

        return self::SUCCESS;
    }
}
