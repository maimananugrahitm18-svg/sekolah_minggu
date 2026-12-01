@extends('layouts.staff')
@section('page_title', 'Hasil Permainan')

@section('content')
<div class="card card-panel p-4">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="game_id" class="form-select">
                <option value="">Semua Permainan</option>
                @foreach($games as $g)
                    <option value="{{ $g->id }}" @selected(request('game_id') == $g->id)>{{ $g->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select name="class_id" class="form-select">
                <option value="">Semua Kelas</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" @selected(request('class_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-secondary w-100">Filter</button></div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Anak</th><th>Kelas</th><th>Permainan</th><th>Benar</th><th>Salah</th><th>Skor</th><th>Selesai</th></tr></thead>
            <tbody>
                @forelse($sessions as $s)
                    <tr>
                        <td class="fw-bold">{{ $s->child?->nickname }} <small class="text-muted">({{ $s->child?->participant_code }})</small></td>
                        <td>{{ $s->child?->schoolClass?->name ?? '-' }}</td>
                        <td>{{ $s->game?->title }}</td>
                        <td class="text-success fw-bold">{{ $s->correct_answers }}</td>
                        <td class="text-danger">{{ $s->wrong_answers }}</td>
                        <td><span class="badge bg-primary">{{ $s->score }}</span></td>
                        <td class="small text-muted">{{ $s->completed_at?->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada hasil permainan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $sessions->links() }}
</div>
@endsection
