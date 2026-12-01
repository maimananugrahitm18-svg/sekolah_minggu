@extends('layouts.staff')
@section('page_title', 'Mode Presentasi TV & Videotron')

@section('content')
<div class="alert alert-info rounded-4 border-0 shadow-sm mb-4 d-flex align-items-center gap-3">
    <i data-lucide="tv" style="width: 28px; height: 28px;"></i>
    <div>
        <strong>Tampilkan Permainan di TV / Videotron Kelas!</strong>
        <div class="small">Setiap soal ditampilkan dalam 2 slide: <strong>Slide 1 (Pertanyaan &amp; Pilihan)</strong> untuk ditebak bersama anak-anak, dan <strong>Slide 2 (Jawaban Benar &amp; Pembahasan)</strong> saat tombol/panah kanan ditekan.</div>
    </div>
</div>

<div class="row g-4">
    @forelse($games as $game)
        <div class="col-md-6 col-lg-4">
            <div class="card card-panel h-100 overflow-hidden d-flex flex-column">
                <div class="p-4 text-center" style="background: linear-gradient(135deg, #38BDF8 0%, #8B5CF6 100%); color: #fff;">
                    <div class="fs-1 mb-1">
                        @switch($game->game_type)
                            @case('tebak_gambar') 🖼️ @break
                            @case('tebak_tokoh') 👑 @break
                            @case('kuis') ❓ @break
                            @case('susun_ayat') 📖 @break
                            @case('tebak_cerita') ✨ @break
                            @default 🎮
                        @endswitch
                    </div>
                    <span class="badge bg-warning text-dark rounded-pill px-3 fw-bold">{{ $game->game_type_label }}</span>
                </div>
                <div class="p-4 d-flex flex-column flex-grow-1">
                    <h5 class="fw-bold mb-1">{{ $game->title }}</h5>
                    <p class="text-muted small flex-grow-1 mb-3">{{ $game->description }}</p>
                    <div class="d-flex justify-content-between align-items-center small fw-bold text-secondary mb-3">
                        <span>{{ $game->active_questions_count }} Soal Siap Tayang</span>
                        <span>Level: {{ ucfirst($game->difficulty) }}</span>
                    </div>
                    <a href="{{ route('presentation.show', $game) }}" class="btn btn-primary w-100 fw-bold py-2 rounded-3 d-flex align-items-center justify-content-center gap-2 {{ $game->active_questions_count === 0 ? 'disabled' : '' }}">
                        <i data-lucide="presentation" style="width: 18px;"></i>
                        Mulai Presentasi TV
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-panel p-5 text-center text-muted">Belum ada permainan aktif untuk ditampilkan.</div>
        </div>
    @endforelse
</div>
@endsection
