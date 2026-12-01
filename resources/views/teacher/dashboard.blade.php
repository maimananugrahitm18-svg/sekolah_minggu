@extends('layouts.staff')
@section('page_title', 'Dashboard Guru')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card card-panel p-3"><small class="text-muted fw-bold">Peserta Didik Aktif</small><h2 class="fw-bold mb-0 text-primary">{{ $totalChildren }}</h2></div></div>
    <div class="col-md-4"><div class="card card-panel p-3"><small class="text-muted fw-bold">Permainan Aktif</small><h2 class="fw-bold mb-0 text-success">{{ $totalGames }}</h2></div></div>
    <div class="col-md-4"><div class="card card-panel p-3"><small class="text-muted fw-bold">Total Sesi Selesai</small><h2 class="fw-bold mb-0 text-warning">{{ $totalSessions }}</h2></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-panel p-4">
            <h6 class="fw-bold mb-3">Hasil Permainan Terbaru</h6>
            <table class="table table-sm align-middle">
                <thead><tr><th>Anak</th><th>Kelas</th><th>Permainan</th><th>Skor</th><th>Waktu</th></tr></thead>
                <tbody>
                    @forelse($recentSessions as $s)
                        <tr>
                            <td class="fw-bold">{{ $s->child?->nickname }}</td>
                            <td>{{ $s->child?->schoolClass?->name ?? '-' }}</td>
                            <td>{{ $s->game?->title }}</td>
                            <td><span class="badge bg-primary">{{ $s->score }}</span></td>
                            <td class="small text-muted">{{ $s->completed_at?->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada sesi permainan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-panel p-4">
            <h6 class="fw-bold mb-3">Ringkasan Kelas</h6>
            @foreach($classes as $c)
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="fw-bold">{{ $c->name }}</span>
                    <span class="badge bg-info text-dark">{{ $c->children_count }} anak</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
