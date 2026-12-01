@extends('layouts.staff')
@section('page_title', 'Perkembangan Anak: ' . $child->nickname)

@section('content')
<div class="card card-panel p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">{{ $child->nickname }} ({{ $child->participant_code }})</h5>
            <span class="text-muted">{{ $child->schoolClass?->name ?? '-' }}</span>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-primary fs-6">{{ number_format($child->total_points) }} Poin</span>
            <span class="badge bg-warning text-dark fs-6">⭐ {{ $child->total_stars }}</span>
            <span class="badge bg-success fs-6">Level {{ $child->level }}</span>
        </div>
    </div>
</div>

<div class="card card-panel p-4">
    <h6 class="fw-bold mb-3">Riwayat Permainan</h6>
    <table class="table align-middle">
        <thead><tr><th>Permainan</th><th>Benar</th><th>Salah</th><th>Skor</th><th>Tanggal</th></tr></thead>
        <tbody>
            @forelse($sessions as $s)
                <tr>
                    <td class="fw-bold">{{ $s->game?->title }}</td>
                    <td class="text-success fw-bold">{{ $s->correct_answers }}</td>
                    <td class="text-danger">{{ $s->wrong_answers }}</td>
                    <td><span class="badge bg-primary">{{ $s->score }}</span></td>
                    <td class="small text-muted">{{ $s->completed_at?->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada riwayat permainan.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $sessions->links() }}
</div>
@endsection
