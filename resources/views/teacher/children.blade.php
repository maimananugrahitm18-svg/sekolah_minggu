@extends('layouts.staff')
@section('page_title', 'Peserta Didik')

@section('content')
<div class="card card-panel p-4">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama / kode..."></div>
        <div class="col-md-4">
            <select name="class_id" class="form-select">
                <option value="">Semua Kelas</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" @selected(request('class_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Filter</button></div>
    </form>

    <table class="table align-middle">
        <thead><tr><th>Kode</th><th>Nama Panggilan</th><th>Kelas</th><th>Poin</th><th>Bintang</th><th>Level</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($children as $child)
                <tr>
                    <td class="fw-bold text-primary">{{ $child->participant_code }}</td>
                    <td class="fw-bold">{{ $child->nickname }}</td>
                    <td>{{ $child->schoolClass?->name ?? '-' }}</td>
                    <td>{{ number_format($child->total_points) }}</td>
                    <td>⭐ {{ $child->total_stars }}</td>
                    <td>Lv. {{ $child->level }}</td>
                    <td><a href="{{ route('teacher.children.progress', $child) }}" class="btn btn-sm btn-outline-primary">Perkembangan</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $children->links() }}
</div>
@endsection
