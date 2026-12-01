@extends('layouts.staff')
@section('page_title', 'Peringkat Anak')

@section('content')
<div class="card card-panel p-4">
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-3">
            <select name="period" class="form-select">
                <option value="all" @selected($period === 'all')>Semua Waktu</option>
                <option value="weekly" @selected($period === 'weekly')>Mingguan</option>
                <option value="monthly" @selected($period === 'monthly')>Bulanan</option>
            </select>
        </div>
        <div class="col-md-4">
            <select name="class_id" class="form-select">
                <option value="">Semua Kelas</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" @selected($classId == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100 fw-bold">Tampilkan</button></div>
    </form>

    <table class="table align-middle">
        <thead><tr><th>Peringkat</th><th>Nama Panggilan</th><th>Kelas</th><th>Level</th><th>Bintang</th><th>Poin</th></tr></thead>
        <tbody>
            @forelse($leaderboard as $row)
                <tr>
                    <td class="fw-bold">#{{ $row['rank'] }}</td>
                    <td class="fw-bold">{{ $row['nickname'] }}</td>
                    <td>{{ $row['class_name'] }}</td>
                    <td>Lv. {{ $row['level'] }}</td>
                    <td>⭐ {{ $row['stars'] }}</td>
                    <td><span class="badge bg-primary">{{ number_format($row['points']) }} pts</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data peringkat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
