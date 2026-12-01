@extends('layouts.staff')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <div class="card card-panel p-3">
            <small class="text-muted fw-bold">Total Anak</small>
            <h2 class="fw-bold mb-0 text-primary">{{ number_format($totalChildren) }}</h2>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card card-panel p-3">
            <small class="text-muted fw-bold">Total Guru</small>
            <h2 class="fw-bold mb-0 text-info">{{ number_format($totalTeachers) }}</h2>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card card-panel p-3">
            <small class="text-muted fw-bold">Total Permainan</small>
            <h2 class="fw-bold mb-0 text-success">{{ number_format($totalGames) }}</h2>
        </div>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <div class="card card-panel p-3">
            <small class="text-muted fw-bold">Total Pertanyaan</small>
            <h2 class="fw-bold mb-0 text-warning">{{ number_format($totalQuestions) }}</h2>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl">
        <div class="card card-panel p-3">
            <small class="text-muted fw-bold">Permainan Dimainkan</small>
            <h2 class="fw-bold mb-0 text-danger">{{ number_format($totalSessionsPlayed) }}</h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-panel p-4 mb-4">
            <h6 class="fw-bold mb-3">Grafik Aktivitas Permainan (7 Hari Terakhir)</h6>
            <canvas id="activityChart" height="110"></canvas>
        </div>

        <div class="card card-panel p-4">
            <h6 class="fw-bold mb-3">Aktivitas Terbaru</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr><th>Anak</th><th>Permainan</th><th>Benar</th><th>Skor</th><th>Waktu</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentActivities as $act)
                            <tr>
                                <td class="fw-bold">{{ $act->child?->nickname }}</td>
                                <td>{{ $act->game?->title }}</td>
                                <td>{{ $act->correct_answers }}</td>
                                <td><span class="badge bg-primary">{{ $act->score }}</span></td>
                                <td class="text-muted small">{{ $act->completed_at?->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada aktivitas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-panel p-4">
            <h6 class="fw-bold mb-3">Anak Nilai Tertinggi</h6>
            @forelse($topChildren as $idx => $child)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div>
                        <span class="fw-bold">#{{ $idx + 1 }} {{ $child->nickname }}</span>
                        <div class="small text-muted">{{ $child->schoolClass?->name ?? '-' }} &bull; Lv. {{ $child->level }}</div>
                    </div>
                    <span class="badge bg-warning text-dark">{{ number_format($child->total_points) }} pts</span>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada data anak.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('activityChart'), {
    type: 'line',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Sesi Selesai',
            data: @json($chartValues),
            borderColor: '#6366F1',
            backgroundColor: 'rgba(99, 102, 241, 0.12)',
            fill: true,
            tension: 0.35
        }]
    },
    options: {
        responsive: true,
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});
</script>
@endpush
