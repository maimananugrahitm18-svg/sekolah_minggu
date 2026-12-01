@extends('layouts.staff')
@section('page_title', 'Pengaturan Website')

@section('content')
<div class="card card-panel p-4" style="max-width: 680px;">
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold">Nama Aplikasi</label>
            <input type="text" name="app_name" value="{{ $settings['app_name'] ?? 'SEKOLAH MINGGU DIGITAL – IMAN MENDROFA' }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Nama Gereja</label>
            <input type="text" name="church_name" value="{{ $settings['church_name'] ?? 'Sekolah Minggu Iman Mendrofa' }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Pesan Sambutan Beranda</label>
            <textarea name="welcome_message" rows="3" class="form-control">{{ $settings['welcome_message'] ?? '' }}</textarea>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold">Poin Default per Jawaban Benar</label>
            <input type="number" name="points_per_correct" value="{{ $settings['points_per_correct'] ?? 10 }}" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary fw-bold px-4">Simpan Pengaturan</button>
    </form>
</div>
@endsection
