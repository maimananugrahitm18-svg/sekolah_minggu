@extends('layouts.staff')
@section('page_title', 'Kelola Permainan')

@php $prefix = auth()->user()->isAdmin() ? 'admin' : 'teacher'; @endphp

@section('content')
<div class="card card-panel p-4 mb-4">
    <h6 class="fw-bold mb-3">Tambah Permainan Baru</h6>
    <form action="{{ route($prefix . '.games.store') }}" method="POST" class="row g-2">
        @csrf
        <div class="col-md-3">
            <select name="category_id" class="form-select" required>
                <option value="">-- Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><input type="text" name="title" class="form-control" placeholder="Judul Permainan" required></div>
        <div class="col-md-2">
            <select name="game_type" class="form-select" required>
                <option value="tebak_gambar">Tebak Gambar</option>
                <option value="tebak_tokoh">Tebak Tokoh</option>
                <option value="kuis">Kuis Alkitab</option>
                <option value="susun_ayat">Susun Ayat</option>
                <option value="tebak_cerita">Tebak Cerita</option>
                <option value="mewarnai">Mewarnai</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="difficulty" class="form-select">
                <option value="mudah">Mudah</option>
                <option value="sedang">Sedang</option>
                <option value="sulit">Sulit</option>
            </select>
        </div>
        <div class="col-md-2"><input type="number" name="duration" value="0" min="0" class="form-control" placeholder="Timer (dtk)"></div>
        <div class="col-md-6"><input type="text" name="description" class="form-control" placeholder="Deskripsi singkat permainan"></div>
        <div class="col-md-4"><input type="url" name="thumbnail" class="form-control" placeholder="URL Thumbnail (opsional dari Kelola Gambar)"></div>
        <div class="col-md-1">
            <select name="status" class="form-select"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select>
        </div>
        <div class="col-md-1"><button type="submit" class="btn btn-primary w-100 fw-bold">Simpan</button></div>
    </form>
</div>

<div class="card card-panel p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Judul</th><th>Kategori</th><th>Tipe</th><th>Level</th><th>Soal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($games as $game)
                    <tr>
                        <td class="fw-bold">{{ $game->title }}</td>
                        <td>{{ $game->category?->name }}</td>
                        <td><span class="badge bg-info-subtle text-info-emphasis">{{ $game->game_type_label }}</span></td>
                        <td>{{ ucfirst($game->difficulty) }}</td>
                        <td><a href="{{ route($prefix . '.questions.index', ['game_id' => $game->id]) }}" class="fw-bold">{{ $game->questions_count }} Soal</a></td>
                        <td><span class="badge {{ $game->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ $game->status }}</span></td>
                        <td>
                            <a href="{{ route('presentation.show', $game) }}" class="btn btn-sm btn-warning fw-bold">📺 TV</a>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editGame{{ $game->id }}">Edit</button>
                            @if(auth()->user()->isAdmin())
                                <form action="{{ route('admin.games.destroy', $game) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus permainan ini beserta soalnya?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    <div class="modal fade" id="editGame{{ $game->id }}" tabindex="-1">
                        <div class="modal-dialog"><div class="modal-content">
                            <form action="{{ route($prefix . '.games.update', $game) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header"><h5 class="modal-title">Edit Permainan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <div class="mb-2"><label class="form-label">Kategori</label>
                                        <select name="category_id" class="form-select">
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" @selected($game->category_id == $cat->id)>{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-2"><label class="form-label">Judul</label><input type="text" name="title" value="{{ $game->title }}" class="form-control" required></div>
                                    <div class="mb-2"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control">{{ $game->description }}</textarea></div>
                                    <div class="mb-2"><label class="form-label">Tipe Permainan</label>
                                        <select name="game_type" class="form-select">
                                            @foreach(['tebak_gambar','tebak_tokoh','kuis','susun_ayat','tebak_cerita','mewarnai'] as $t)
                                                <option value="{{ $t }}" @selected($game->game_type === $t)>{{ $t }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col"><label class="form-label">Kesulitan</label>
                                            <select name="difficulty" class="form-select">
                                                @foreach(['mudah','sedang','sulit'] as $d)
                                                    <option value="{{ $d }}" @selected($game->difficulty === $d)>{{ ucfirst($d) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col"><label class="form-label">Durasi (detik)</label><input type="number" name="duration" value="{{ $game->duration }}" class="form-control"></div>
                                    </div>
                                    <div class="mb-2"><label class="form-label">URL Thumbnail</label><input type="url" name="thumbnail" value="{{ $game->thumbnail }}" class="form-control"></div>
                                    <div class="mb-2"><label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="active" @selected($game->status === 'active')>Aktif</option>
                                            <option value="inactive" @selected($game->status === 'inactive')>Nonaktif</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
                            </form>
                        </div></div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $games->links() }}
</div>
@endsection
