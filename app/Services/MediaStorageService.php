<?php

namespace App\Services;

use App\Models\MediaAsset;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class MediaStorageService
{
    private const MAX_WIDTH = 1200;
    private const WEBP_QUALITY = 80;

    /**
     * Mengonversi gambar ke WebP, mengompresinya, lalu mengunggah ke Cloudflare R2 (disk s3).
     */
    public function uploadImage(UploadedFile $file, string $category, User $uploader): MediaAsset
    {
        $diskName = $this->resolveDisk();
        $webpData = $this->convertToWebp($file);

        $safeCategory = Str::slug($category ?: 'umum');
        $filename = Str::uuid()->toString() . '.webp';
        $storagePath = "games/{$safeCategory}/{$filename}";

        $isPublic = $diskName !== 's3' || (bool) config('filesystems.disks.s3.public_bucket', true);
        $uploaded = $isPublic
            ? Storage::disk($diskName)->put($storagePath, $webpData, 'public')
            : Storage::disk($diskName)->put($storagePath, $webpData);

        if (! $uploaded) {
            throw new RuntimeException('Gagal mengunggah gambar ke penyimpanan cloud.');
        }

        $publicUrl = $isPublic ? $this->buildPublicUrl($diskName, $storagePath) : '';

        $asset = MediaAsset::create([
            'uploaded_by' => $uploader->id,
            'filename' => $filename,
            'storage_path' => $storagePath,
            'public_url' => $publicUrl,
            'mime_type' => 'image/webp',
            'file_size' => strlen($webpData),
            'category' => $safeCategory,
        ]);

        if (! $isPublic) {
            $asset->update(['public_url' => '/media-asset/' . $asset->id]);
        }

        return $asset;
    }

    /**
     * Menghapus gambar dari Cloudflare R2 dan database jika tidak sedang dipakai soal.
     */
    public function deleteAsset(MediaAsset $asset): void
    {
        if ($asset->questions()->exists()) {
            throw new RuntimeException('Gambar masih digunakan pada pertanyaan. Lepaskan referensi pertanyaan terlebih dahulu.');
        }

        if (str_starts_with((string) $asset->public_url, '/images/')) {
            $asset->delete();

            return;
        }

        $diskName = $this->resolveDisk();

        if (Storage::disk($diskName)->exists($asset->storage_path)) {
            Storage::disk($diskName)->delete($asset->storage_path);
        }

        $asset->delete();
    }

    /**
     * Memastikan disk S3/R2 terkonfigurasi, atau memberi pesan jelas bila belum.
     */
    private function resolveDisk(): string
    {
        $disk = config('filesystems.default', 's3');

        if ($disk === 's3') {
            $bucket = config('filesystems.disks.s3.bucket');
            $key = config('filesystems.disks.s3.key');

            if (empty($bucket) || empty($key)) {
                throw new RuntimeException('Konfigurasi penyimpanan cloud S3/R2/B2 (AWS_BUCKET / AWS_ACCESS_KEY_ID) belum diisi pada file .env.');
            }
        }

        return $disk;
    }

    private function buildPublicUrl(string $diskName, string $storagePath): string
    {
        if ($diskName === 's3') {
            $baseUrl = rtrim((string) config('filesystems.disks.s3.url'), '/');
            if ($baseUrl !== '') {
                return "{$baseUrl}/{$storagePath}";
            }
        }

        return Storage::disk($diskName)->url($storagePath);
    }

    private function convertToWebp(UploadedFile $file): string
    {
        if (! function_exists('imagewebp')) {
            throw new RuntimeException('Ekstensi PHP GD dengan dukungan WebP tidak aktif.');
        }

        $contents = file_get_contents($file->getRealPath());
        $source = @imagecreatefromstring($contents);

        if (! $source) {
            throw new RuntimeException('File gambar tidak valid atau rusak.');
        }

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);

        $target = $source;
        if ($origWidth > self::MAX_WIDTH) {
            $newWidth = self::MAX_WIDTH;
            $newHeight = (int) round(($origHeight / $origWidth) * $newWidth);
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
            imagecopyresampled($resized, $source, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
            imagedestroy($source);
            $target = $resized;
        } else {
            imagepalettetotruecolor($target);
            imagealphablending($target, true);
            imagesavealpha($target, true);
        }

        ob_start();
        $ok = imagewebp($target, null, self::WEBP_QUALITY);
        $webpData = ob_get_clean();
        imagedestroy($target);

        if (! $ok || $webpData === false) {
            throw new RuntimeException('Gagal mengonversi gambar ke format WebP.');
        }

        return $webpData;
    }
}
