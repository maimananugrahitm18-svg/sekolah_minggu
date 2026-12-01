@extends('layouts.staff')
@section('page_title', 'Laporan Sekolah Minggu')

@section('content')
<div class="mb-3 text-end">
    <a href="{{ route('admin.reports.export') }}" class="btn btn-success fw-bold">
        <i data-lucide="download" style="width:16px"></i> Export CSV Hasil Permainan
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-panel p-4 h-100">
            <h6 class="fw-bold mb-3">Statistik per Permainan</h6>
            <table class="table table-sm">
                <thead><tr><th>Permainan</th><th>Dimainkan</th><th>Rata-rata Skor</th></tr></thead>
                <tbody>
                    @foreach($byGame as $g)
                        <tr>
                            <td class="fw-bold">{{ $g->title }}</td>
                            <td>{{ $g->completed_count }} kali</td>
                            <td>{{ number_format($g->avg_score ?? 0, 1) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card card-panel p-4 h-100">
            <h6 class="fw-bold mb-3">Statistik per Kelas</h6>
            <table class="table table-sm">
                <thead><tr><th>Kelas</th><th>Jumlah Anak</th><th>Total Akumulasi Poin</th></tr></thead>
                <tbody>
                    @foreach($byClass as $c)
                        <tr>
                            <td class="fw-bold">{{ $c->name }}</td>
                            <td>{{ $c->children_count }} anak</td>
                            <td>{{ number_format($c->children_sum_total_points ?? 0) }} pts</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
