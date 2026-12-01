@extends('layouts.staff')
@section('page_title', 'Data Anak')

@section('content')
<div class="card card-panel p-4 mb-4">
    <h6 class="fw-bold mb-3">Tambah Anak Baru</h6>
    <form action="{{ route('admin.children.store') }}" method="POST" class="row g-2">
        @csrf
        <div class="col-md-2"><input type="text" name="participant_code" class="form-control text-uppercase" placeholder="Kode (BTH004)" required></div>
        <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required></div>
        <div class="col-md-2"><input type="text" name="nickname" class="form-control" placeholder="Nama Panggilan" required></div>
        <div class="col-md-2">
            <select name="class_id" class="form-select">
                <option value="">-- Pilih Kelas --</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1"><input type="text" name="pin" class="form-control" placeholder="PIN" required></div>
        <div class="col-md-1">
            <select name="status" class="form-select">
                <option value="active">Aktif</option>
                <option value="inactive">Nonaktif</option>
            </select>
        </div>
        <div class="col-md-1"><button type="submit" class="btn btn-primary w-100 fw-bold">Tambah</button></div>
    </form>
</div>

<div class="card card-panel p-4">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama panggilan / kode peserta..."></div>
        <div class="col-md-3">
            <select name="class_id" class="form-select">
                <option value="">Semua Kelas</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" @selected(request('class_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-secondary w-100">Filter</button></div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Kode</th><th>Nama Panggilan</th><th>Kelas</th><th>Poin</th><th>Level</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($children as $child)
                    <tr>
                        <td class="fw-bold text-primary">{{ $child->participant_code }}</td>
                        <td>{{ $child->nickname }} <small class="text-muted d-block">{{ $child->user?->name }}</small></td>
                        <td>{{ $child->schoolClass?->name ?? '-' }}</td>
                        <td class="fw-bold">{{ number_format($child->total_points) }} (⭐{{ $child->total_stars }})</td>
                        <td>Lv. {{ $child->level }}</td>
                        <td><span class="badge {{ $child->status === 'active' ? 'bg-success' : 'bg-secondary' }}">{{ $child->status }}</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editChild{{ $child->id }}">Edit</button>
                            <form action="{{ route('admin.children.destroy', $child) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data anak ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <div class="modal fade" id="editChild{{ $child->id }}" tabindex="-1">
                        <div class="modal-dialog"><div class="modal-content">
                            <form action="{{ route('admin.children.update', $child) }}" method="POST">
                                @csrf @method('PUT')
                                <div class="modal-header"><h5 class="modal-title">Edit Data Anak</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <div class="mb-2"><label class="form-label">Kode Peserta</label><input type="text" name="participant_code" value="{{ $child->participant_code }}" class="form-control" required></div>
                                    <div class="mb-2"><label class="form-label">Nama Lengkap</label><input type="text" name="name" value="{{ $child->user?->name }}" class="form-control" required></div>
                                    <div class="mb-2"><label class="form-label">Nama Panggilan</label><input type="text" name="nickname" value="{{ $child->nickname }}" class="form-control" required></div>
                                    <div class="mb-2"><label class="form-label">Kelas</label>
                                        <select name="class_id" class="form-select">
                                            <option value="">-- Tidak Ada --</option>
                                            @foreach($classes as $c)
                                                <option value="{{ $c->id }}" @selected($child->class_id == $c->id)>{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-2"><label class="form-label">Reset PIN (opsional)</label><input type="text" name="pin" class="form-control" placeholder="Kosongkan jika tidak diubah"></div>
                                    <div class="mb-2"><label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="active" @selected($child->status === 'active')>Aktif</option>
                                            <option value="inactive" @selected($child->status === 'inactive')>Nonaktif</option>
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
    {{ $children->links() }}
</div>
@endsection
