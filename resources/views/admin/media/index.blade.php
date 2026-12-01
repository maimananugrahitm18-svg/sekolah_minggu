@extends('layouts.staff')
@section('page_title', 'Kelola Gambar (Cloud Storage – WebP)')

@php $prefix = auth()->user()->isAdmin() ? 'admin' : 'teacher'; @endphp

@section('content')
<div class="card card-panel p-4 mb-4">
    <h6 class="fw-bold mb-3">Unggah Gambar Baru (Ukuran Bebas – Otomatis Kompres ke WebP)</h6>
    <form action="{{ route($prefix . '.media.store') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end">
        @csrf
        <div class="col-md-5">
            <label class="form-label small fw-bold">File Gambar (JPG/PNG/WebP/GIF/BMP)</label>
            <input type="file" name="image" accept="image/*" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-bold">Kategori Gambar</label>
            <input type="text" name="category" class="form-control" placeholder="Contoh: tokoh, cerita, bahtera" value="tokoh" required>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100 fw-bold">Upload Gambar</button>
        </div>
    </form>
</div>

<div class="card card-panel p-4">
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-4"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama file..."></div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ ucfirst($cat) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-secondary w-100">Filter</button></div>
    </form>

    <div class="row g-3">
        @forelse($assets as $asset)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="border rounded-4 p-2 h-100 d-flex flex-column bg-white">
                    <img src="{{ $asset->public_url }}" alt="{{ $asset->filename }}" loading="lazy" class="w-100 rounded-3 mb-2" style="height: 150px; object-fit: cover;">
                    <div class="small fw-bold text-truncate">{{ $asset->filename }}</div>
                    <div class="text-muted small mb-2">
                        {{ ucfirst($asset->category) }} &bull; {{ number_format($asset->file_size / 1024, 1) }} KB
                    </div>
                    <div class="mt-auto d-flex gap-1">
                        <input type="text" value="{{ $asset->public_url }}" class="form-control form-control-sm" readonly onclick="this.select()">
                        <form action="{{ route($prefix . '.media.destroy', $asset) }}" method="POST" onsubmit="return confirm('Hapus gambar ini dari cloud?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" {{ $asset->questions_count > 0 ? 'title=Digunakan soal' : '' }}>Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">Belum ada gambar yang diunggah ke penyimpanan cloud.</div>
        @endforelse
    </div>
    <div class="mt-3">{{ $assets->links() }}</div>
</div>
@endsection
