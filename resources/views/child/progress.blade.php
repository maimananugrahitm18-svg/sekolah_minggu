@extends('layouts.child')

@section('title', 'Perkembanganku – Sekolah Minggu Digital')

@section('content')
<h2 class="fw-bold mb-4">🌟 Perkembanganku</h2>

<div class="row g-3 mb-4">
    <div class="col-4">
        <div class="kid-card p-3 text-center bg-warning-subtle">
            <div class="fs-2 fw-bold text-dark">{{ number_format($child->total_points) }}</div>
            <div class="small fw-bold text-muted">Total Poin</div>
        </div>
    </div>
    <div class="col-4">
        <div class="kid-card p-3 text-center bg-info-subtle">
            <div class="fs-2 fw-bold text-dark">{{ $child->total_stars }}</div>
            <div class="small fw-bold text-muted">Total Bintang</div>
        </div>
    </div>
    <div class="col-4">
        <div class="kid-card p-3 text-center bg-success-subtle">
            <div class="fs-2 fw-bold text-dark">Lv. {{ $child->level }}</div>
            <div class="small fw-bold text-muted">Level</div>
        </div>
    </div>
</div>

<div class="kid-card p-4">
    <h5 class="fw-bold mb-3">Riwayat Permainan</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Permainan</th>
                    <th>Benar / Salah</th>
                    <th>Poin</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $s)
                    <tr>
                        <td class="fw-bold">{{ $s->game?->title }}</td>
                        <td><span class="text-success fw-bold">{{ $s->correct_answers }}</span> / <span class="text-danger">{{ $s->wrong_answers }}</span></td>
                        <td><span class="badge bg-primary rounded-pill">+{{ $s->score }}</span></td>
                        <td class="text-muted small">{{ $s->completed_at?->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada permainan yang diselesaikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $sessions->links() }}
</div>
@endsection
