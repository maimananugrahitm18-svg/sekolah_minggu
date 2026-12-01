@extends('layouts.staff')
@section('page_title', 'Hasil Permainan')

@section('content')
<div class="card card-panel p-4">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="game_id" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Permainan</option>
                @foreach($games as $g)
                    <option value="{{ $g->id }}" @selected(request('game_id') == $g->id)>{{ $g->title }}</option>
                @endforeach
            </select>
        </div>
    </form>
    <table class="table align-middle">
        <thead><tr><th>Anak</th><th>Kelas</th><th>Permainan</th><th>Benar / Salah</th><th>Skor</th><th>Waktu</th></tr></thead>
        <tbody>
            @forelse($sessions as $s)
                <tr>
                    <td class="fw-bold">{{ $s->child?->nickname }}</td>
                    <td>{{ $s->child?->schoolClass?->name ?? '-' }}</td>
                    <td>{{ $s->game?->title }}</td>
                    <td><span class="text-success fw-bold">{{ $s->correct_answers }}</span> / <span class="text-danger">{{ $s->wrong_answers }}</span></td>
                    <td><span class="badge bg-primary">{{ $s->score }}</span></td>
                    <td class="small text-muted">{{ $s->completed_at?->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada hasil.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $sessions->links() }}
</div>
@endsection
