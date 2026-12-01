@extends('layouts.staff')
@section('page_title', 'Data Kelas')

@section('content')
<div class="card card-panel p-4 mb-4">
    <h6 class="fw-bold mb-3">Tambah Kelas Baru</h6>
    <form action="{{ route('admin.classes.store') }}" method="POST" class="row g-2">
        @csrf
        <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Nama Kelas" required></div>
        <div class="col-md-5"><input type="text" name="description" class="form-control" placeholder="Deskripsi"></div>
        <div class="col-md-2">
            <select name="status" class="form-select"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select>
        </div>
        <div class="col-md-1"><button type="submit" class="btn btn-primary w-100 fw-bold">Simpan</button></div>
    </form>
</div>

<div class="card card-panel p-4">
    <table class="table align-middle">
        <thead><tr><th>Nama Kelas</th><th>Deskripsi</th><th>Jumlah Anak</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($classes as $c)
                <tr>
                    <td class="fw-bold">{{ $c->name }}</td>
                    <td>{{ $c->description }}</td>
                    <td>{{ $c->children_count }}</td>
                    <td><span class="badge {{ $c->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ $c->status }}</span></td>
                    <td>
                        <form action="{{ route('admin.classes.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kelas ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $classes->links() }}
</div>
@endsection
