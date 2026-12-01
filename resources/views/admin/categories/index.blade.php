@extends('layouts.staff')
@section('page_title', 'Kategori Permainan')

@section('content')
<div class="card card-panel p-4 mb-4">
    <h6 class="fw-bold mb-3">Tambah Kategori</h6>
    <form action="{{ route('admin.categories.store') }}" method="POST" class="row g-2">
        @csrf
        <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Nama Kategori" required></div>
        <div class="col-md-5"><input type="text" name="description" class="form-control" placeholder="Deskripsi"></div>
        <div class="col-md-2"><input type="text" name="icon" class="form-control" placeholder="Ikon Lucide (image)"></div>
        <div class="col-md-1">
            <select name="status" class="form-select"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select>
        </div>
        <div class="col-md-1"><button type="submit" class="btn btn-primary w-100 fw-bold">Simpan</button></div>
    </form>
</div>

<div class="card card-panel p-4">
    <table class="table align-middle">
        <thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah Game</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($categories as $cat)
                <tr>
                    <td class="fw-bold">{{ $cat->name }}</td>
                    <td>{{ $cat->description }}</td>
                    <td>{{ $cat->games_count }}</td>
                    <td><span class="badge {{ $cat->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ $cat->status }}</span></td>
                    <td>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $categories->links() }}
</div>
@endsection
