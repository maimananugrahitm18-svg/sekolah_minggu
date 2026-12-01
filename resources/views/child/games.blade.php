@extends('layouts.child')

@section('title', 'Pilih Permainan – Sekolah Minggu Digital')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">🎯 Pilih Permainan Alkitab</h2>
        <p class="text-muted mb-0">Pilih permainan kesukaanmu dan kumpulkan bintang sebanyak-banyaknya!</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('child.games') }}" class="btn btn-sm rounded-pill px-3 fw-bold {{ !request('category') && !request('type') ? 'btn-primary' : 'btn-light border' }}">Semua</a>
        @foreach($categories as $cat)
            <a href="{{ route('child.games', ['category' => $cat->id]) }}" class="btn btn-sm rounded-pill px-3 fw-bold {{ request('category') == $cat->id ? 'btn-primary' : 'btn-light border' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
</div>

<div class="row g-4">
    @forelse($games as $game)
        <div class="col-md-6 col-lg-4">
            <div class="kid-card overflow-hidden h-100 d-flex flex-column">
                @if($game->thumbnail)
                    <img src="{{ $game->thumbnail }}" alt="{{ $game->title }}" loading="lazy" class="w-100" style="height: 170px; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center" style="height: 140px; background: linear-gradient(135deg, #E0F2FE, #EDE9FE);">
                        <span style="font-size: 3.5rem;">
                            @switch($game->game_type)
                                @case('tebak_gambar') 🖼️ @break
                                @case('tebak_tokoh') 👑 @break
                                @case('kuis') ❓ @break
                                @case('susun_ayat') 📖 @break
                                @case('tebak_cerita') ✨ @break
                                @default 🎨
                            @endswitch
                        </span>
                    </div>
                @endif

                <div class="p-4 d-flex flex-column flex-grow-1">
                    <div class="d-flex gap-2 mb-2">
                        <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-2 py-1 fw-bold">{{ $game->game_type_label }}</span>
                        <span class="badge bg-warning-subtle text-dark rounded-pill px-2 py-1 fw-bold">{{ ucfirst($game->difficulty) }}</span>
                    </div>
                    <h4 class="fw-bold mb-2">{{ $game->title }}</h4>
                    <p class="text-muted small flex-grow-1 mb-3">{{ $game->description }}</p>

                    <div class="d-flex justify-content-between align-items-center text-muted small fw-bold mb-3">
                        <span><i data-lucide="list-checks" style="width: 16px;"></i> {{ $game->active_questions_count }} Soal</span>
                        @if($game->duration > 0)
                            <span><i data-lucide="clock" style="width: 16px;"></i> {{ $game->duration }} Detik</span>
                        @else
                            <span><i data-lucide="infinity" style="width: 16px;"></i> Santai</span>
                        @endif
                    </div>

                    <a href="{{ route('child.games.play', $game) }}" class="btn btn-kid btn-kid-green w-100">
                        Mainkan Sekarang!
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="kid-card p-5 text-center">
                <h4 class="fw-bold text-muted">Belum ada permainan di kategori ini.</h4>
                <a href="{{ route('child.games') }}" class="btn btn-kid btn-kid-primary mt-2">Lihat Semua Permainan</a>
            </div>
        </div>
    @endforelse
</div>
@endsection
