@extends('layouts.child')

@section('title', 'Papan Peringkat – Sekolah Minggu Digital')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">🏆 Papan Peringkat</h2>
        <p class="text-muted mb-0">Ayo semangat belajar Firman Tuhan bersama teman-teman!</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('child.leaderboard', ['period' => 'weekly']) }}" class="btn {{ $period === 'weekly' ? 'btn-primary' : 'btn-light border' }} fw-bold">Mingguan</a>
        <a href="{{ route('child.leaderboard', ['period' => 'monthly']) }}" class="btn {{ $period === 'monthly' ? 'btn-primary' : 'btn-light border' }} fw-bold">Bulanan</a>
        <a href="{{ route('child.leaderboard', ['period' => 'all']) }}" class="btn {{ $period === 'all' ? 'btn-primary' : 'btn-light border' }} fw-bold">Semua Waktu</a>
    </div>
</div>

<div class="kid-card p-3 p-md-4">
    @forelse($leaderboard as $row)
        <div class="d-flex align-items-center justify-content-between p-3 rounded-4 mb-2 {{ $row['child_id'] === $child->id ? 'bg-warning-subtle border border-2 border-warning' : 'bg-light' }}">
            <div class="d-flex align-items-center gap-3">
                <div class="fw-bold fs-5 text-center" style="width: 36px;">
                    @if($row['rank'] === 1) 🥇
                    @elseif($row['rank'] === 2) 🥈
                    @elseif($row['rank'] === 3) 🥉
                    @else #{{ $row['rank'] }}
                    @endif
                </div>
                <div>
                    <div class="fw-bold fs-5">{{ $row['nickname'] }}</div>
                    <small class="text-muted">{{ $row['class_name'] }} &bull; Level {{ $row['level'] }}</small>
                </div>
            </div>
            <div class="text-end">
                <div class="fw-bold fs-5 text-primary">{{ number_format($row['points']) }} pts</div>
                <small class="text-warning fw-bold">⭐ {{ $row['stars'] }}</small>
            </div>
        </div>
    @empty
        <div class="text-center py-5 text-muted fw-bold">Belum ada data peringkat untuk periode ini.</div>
    @endforelse
</div>
@endsection
