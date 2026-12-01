@extends('layouts.child')

@section('title', 'Beranda Anak – Sekolah Minggu Digital')

@section('content')
@php
    $avatarEmojis = [
        'lion' => '🦁',
        'lamb' => '🐑',
        'eagle' => '🦅',
        'dove' => '🕊️',
        'fish' => '🐟',
    ];
    $avatarIcon = $avatarEmojis[$child->avatar] ?? '🌟';
@endphp

<!-- Banner Sapaan Anak -->
<div class="kid-card p-4 mb-4" style="background: linear-gradient(135deg, #38BDF8 0%, #8B5CF6 100%); color: #fff; border: none;">
    <div class="row align-items-center g-3">
        <div class="col-auto">
            <div class="rounded-circle bg-white d-flex align-items-center justify-content-center shadow" style="width: 74px; height: 74px; font-size: 2.5rem;">
                {{ $avatarIcon }}
            </div>
        </div>
        <div class="col">
            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 mb-1 fw-bold">
                {{ $child->schoolClass?->name ?? 'Sekolah Minggu Iman Mendrofa' }}
            </span>
            <h2 class="fw-bold mb-1">Shalom, {{ $child->nickname }}! 👋</h2>
            <p class="mb-0 opacity-90">Ayo kumpulkan poin dan bintang dengan bermain kuis Alkitab hari ini!</p>
        </div>
        <div class="col-12 col-md-auto d-flex flex-wrap gap-2">
            <div class="stat-pill bg-warning text-dark">
                <i data-lucide="coins" style="width: 18px;"></i>
                <span>{{ number_format($child->total_points) }} Poin</span>
            </div>
            <div class="stat-pill bg-white text-warning">
                <i data-lucide="star" class="fill-warning" style="width: 18px;"></i>
                <span class="text-dark">{{ $child->total_stars }} Bintang</span>
            </div>
            <div class="stat-pill bg-success text-white">
                <i data-lucide="award" style="width: 18px;"></i>
                <span>Level {{ $child->level }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Menu Cepat -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="{{ route('child.games', ['type' => 'tebak_gambar']) }}" class="text-decoration-none">
            <div class="kid-card p-3 text-center h-100" style="background: #E0F2FE;">
                <div class="fs-1 mb-1">🖼️</div>
                <div class="font-display fw-bold text-dark">Tebak Gambar</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('child.games', ['type' => 'tebak_tokoh']) }}" class="text-decoration-none">
            <div class="kid-card p-3 text-center h-100" style="background: #FEF9C3;">
                <div class="fs-1 mb-1">👑</div>
                <div class="font-display fw-bold text-dark">Tebak Tokoh</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('child.games', ['type' => 'kuis']) }}" class="text-decoration-none">
            <div class="kid-card p-3 text-center h-100" style="background: #EDE9FE;">
                <div class="fs-1 mb-1">❓</div>
                <div class="font-display fw-bold text-dark">Kuis Alkitab</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('child.games', ['type' => 'susun_ayat']) }}" class="text-decoration-none">
            <div class="kid-card p-3 text-center h-100" style="background: #DCFCE7;">
                <div class="fs-1 mb-1">📖</div>
                <div class="font-display fw-bold text-dark">Susun Ayat</div>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Permainan Terbaru -->
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">🎮 Permainan Terbaru</h4>
            <a href="{{ route('child.games') }}" class="btn btn-sm btn-kid btn-kid-yellow py-1 px-3">Lihat Semua</a>
        </div>
        <div class="row g-3">
            @forelse($latestGames as $game)
                <div class="col-sm-6">
                    <div class="kid-card p-3 h-100 d-flex flex-column">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 fw-bold">{{ $game->game_type_label }}</span>
                            <span class="badge bg-warning-subtle text-dark rounded-pill px-2 py-1 fw-bold">{{ ucfirst($game->difficulty) }}</span>
                        </div>
                        <h5 class="font-display fw-bold mb-1">{{ $game->title }}</h5>
                        <p class="text-muted small flex-grow-1 mb-3">{{ Str::limit($game->description, 85) }}</p>
                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <small class="fw-bold text-secondary">{{ $game->active_questions_count }} Soal</small>
                            <a href="{{ route('child.games.play', $game) }}" class="btn btn-sm btn-kid btn-kid-primary py-2 px-3">
                                Main Sekarang!
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="kid-card p-4 text-center text-muted">Belum ada permainan tersedia.</div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Papan Peringkat Mingguan -->
    <div class="col-lg-4">
        <div class="kid-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">🏆 Juara Minggu Ini</h5>
                <a href="{{ route('child.leaderboard') }}" class="small fw-bold text-decoration-none">Lengkap &rarr;</a>
            </div>
            @forelse($topLeaderboard as $row)
                <div class="d-flex align-items-center justify-content-between p-2 rounded-4 mb-2 {{ $row['child_id'] === $child->id ? 'bg-warning-subtle border border-warning' : 'bg-light' }}">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge rounded-circle {{ $row['rank'] === 1 ? 'bg-warning text-dark' : ($row['rank'] === 2 ? 'bg-secondary' : 'bg-primary') }}" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center;">
                            {{ $row['rank'] }}
                        </span>
                        <div>
                            <div class="fw-bold lh-1">{{ $row['nickname'] }}</div>
                            <small class="text-muted">Lv. {{ $row['level'] }}</small>
                        </div>
                    </div>
                    <span class="fw-bold text-primary">{{ $row['points'] }} pts</span>
                </div>
            @empty
                <p class="text-muted small mb-0">Ayo mainkan game untuk menjadi juara minggu ini!</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
