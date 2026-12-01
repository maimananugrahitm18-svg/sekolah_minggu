@extends('layouts.child')

@section('title', 'Hasil Permainan – Sekolah Minggu Digital')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="kid-card p-4 p-md-5 text-center">
            <div class="mb-3" style="font-size: 3.5rem;">
                @for($i = 1; $i <= 3; $i++)
                    @if($i <= $starsEarned)
                        <span>⭐</span>
                    @else
                        <span style="opacity: 0.25;">⭐</span>
                    @endif
                @endfor
            </div>

            <h2 class="fw-bold mb-1">Permainan Selesai! 🎉</h2>
            <p class="text-muted fw-bold mb-4">{{ $session->game->title }}</p>

            <div class="p-4 rounded-4 mb-4" style="background: linear-gradient(135deg, #FEF9C3, #E0F2FE);">
                <div class="text-muted fw-bold small">POIN DIPEROLEH</div>
                <div class="display-4 font-display fw-bold text-primary">+{{ $session->score }}</div>
                <div class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold mt-1">
                    Mendapatkan {{ $starsEarned }} Bintang!
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6">
                    <div class="p-3 rounded-4 bg-success-subtle text-success-emphasis">
                        <div class="fs-3 fw-bold">{{ $session->correct_answers }}</div>
                        <div class="small fw-bold">Jawaban Benar</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-4 bg-danger-subtle text-danger-emphasis">
                        <div class="fs-3 fw-bold">{{ $session->wrong_answers }}</div>
                        <div class="small fw-bold">Jawaban Salah</div>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <a href="{{ route('child.games.play', $session->game) }}" class="btn btn-kid btn-kid-primary">
                    🔄 Bermain Kembali
                </a>
                <a href="{{ route('child.home') }}" class="btn btn-kid btn-kid-yellow">
                    🏠 Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
