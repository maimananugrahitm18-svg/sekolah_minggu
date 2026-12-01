@extends('layouts.staff')
@section('page_title', 'Data Guru')

@section('content')
<div class="card card-panel p-4 mb-4">
    <h6 class="fw-bold mb-3">Tambah Guru Baru</h6>
    <form action="{{ route('admin.teachers.store') }}" method="POST" class="row g-2">
        @csrf
        <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required></div>
        <div class="col-md-3"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
        <div class="col-md-3"><input type="password" name="password" class="form-control" placeholder="Password (min 6)" required></div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="active">Aktif</option>
                <option value="inactive">Nonaktif</option>
            </select>
        </div>
        <div class="col-md-1"><button type="submit" class="btn btn-primary w-100 fw-bold">Simpan</button></div>
    </form>
</div>

<div class="card card-panel p-4">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Nama</th><th>Username</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($teachers as $teacher)
                    <tr>
                        <td class="fw-bold">{{ $teacher->name }}</td>
                        <td>{{ $teacher->username }}</td>
                        <td><span class="badge {{ $teacher->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ $teacher->status }}</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editTeacher{{ $teacher->id }}">Edit</button>
                            <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus guru ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <div class="modal fade" id="editTeacher{{ $teacher->id }}" tabindex="-1">
                        <div class="modal-dialog"><div class="modal-content">
                            <form action="{{ route('admin.teachers.update', $teacher) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header"><h5 class="modal-title">Edit Guru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <div class="mb-2"><label class="form-label">Nama</label><input type="text" name="name" value="{{ $teacher->name }}" class="form-control" required></div>
                                    <div class="mb-2"><label class="form-label">Username</label><input type="text" name="username" value="{{ $teacher->username }}" class="form-control" required></div>
                                    <div class="mb-2"><label class="form-label">Password Baru (opsional)</label><input type="password" name="password" class="form-control"></div>
                                    <div class="mb-2"><label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="active" @selected($teacher->status === 'active')>Aktif</option>
                                            <option value="inactive" @selected($teacher->status === 'inactive')>Nonaktif</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan Perubahan</button></div>
                            </form>
                        </div></div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $teachers->links() }}
</div>
@endsection
