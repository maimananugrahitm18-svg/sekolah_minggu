<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaAsset;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class MediaController extends Controller
{
    public function __construct(private MediaStorageService $mediaService)
    {
    }

    public function index(Request $request): View
    {
        $categories = MediaAsset::select('category')->distinct()->pluck('category');

        $assets = MediaAsset::with('uploader')
            ->withCount('questions')
            ->when($request->category, fn ($q, $cat) => $q->where('category', $cat))
            ->when($request->search, fn ($q, $s) => $q->where('filename', 'like', "%{$s}%"))
            ->latest()
            ->paginate(24);

        return view('admin.media.index', compact('assets', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp'],
            'category' => ['required', 'string', 'max:64'],
        ], [
            'image.mimes' => 'Format gambar harus JPG, PNG, WebP, GIF, atau BMP.',
        ]);

        try {
            $this->mediaService->uploadImage($validated['image'], $validated['category'], Auth::user());

            return back()->with('success', 'Gambar berhasil dikompres ke WebP dan diunggah ke penyimpanan cloud.');
        } catch (Throwable $e) {
            return back()->with('error', 'Upload gagal: ' . $e->getMessage());
        }
    }

    public function update(Request $request, MediaAsset $media): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:64'],
        ]);

        $media->update([
            'category' => strtolower(trim($validated['category'])),
        ]);

        return back()->with('success', 'Kategori gambar berhasil diperbarui.');
    }

    public function destroy(MediaAsset $media): RedirectResponse
    {
        try {
            $this->mediaService->deleteAsset($media);

            return back()->with('success', 'Gambar berhasil dihapus dari penyimpanan cloud dan database.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function serve(MediaAsset $media): RedirectResponse
    {
        if (str_starts_with((string) $media->public_url, '/images/')) {
            return redirect($media->public_url);
        }

        $diskName = config('filesystems.default', 's3');

        if ($diskName === 's3' && ! config('filesystems.disks.s3.public_bucket', true)) {
            $signedUrl = Storage::disk('s3')->temporaryUrl($media->storage_path, now()->addMinutes(60));

            return redirect()->away($signedUrl)->header('Cache-Control', 'private, max-age=3000');
        }

        return redirect()->away($media->public_url);
    }
}
