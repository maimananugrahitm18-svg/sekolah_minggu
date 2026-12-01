@extends('layouts.staff')
@section('page_title', 'Kelola Pertanyaan')

@php $prefix = auth()->user()->isAdmin() ? 'admin' : 'teacher'; @endphp

@section('content')
<div class="card card-panel p-4 mb-4">
    <h6 class="fw-bold mb-3">Tambah Pertanyaan Baru</h6>
    <form id="createQuestionForm" action="{{ route($prefix . '.questions.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
        @csrf
        <div class="col-md-4">
            <label class="form-label small fw-bold">Permainan</label>
            <select name="game_id" class="form-select" required>
                @foreach($games as $g)
                    <option value="{{ $g->id }}" @selected(request('game_id') == $g->id)>{{ $g->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Tipe Soal</label>
            <select name="question_type" id="qTypeSelect" class="form-select" required>
                <option value="multiple_choice">Pilihan Ganda (4 Opsi)</option>
                <option value="verse_arrange">Susun Ayat</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-bold">Pilih Gambar Tersimpan <span class="text-danger">*</span></label>
            <select name="image_id" id="createImageSelect" class="form-select">
                <option value="">-- Pilih Gambar (atau upload di bawah) --</option>
                @foreach($mediaAssets as $m)
                    <option value="{{ $m->id }}">[{{ $m->category }}] {{ $m->filename }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1">
            <label class="form-label small fw-bold">Poin</label>
            <input type="number" name="points" value="10" class="form-control" required>
        </div>
        <div class="col-md-1">
            <label class="form-label small fw-bold">Urutan</label>
            <input type="number" name="order_number" value="1" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label small fw-bold">Atau Upload Gambar Baru Langsung <span class="text-danger">*</span> (Ukuran Bebas, Otomatis WebP)</label>
            <input type="file" name="upload_image" id="createUploadImage" accept="image/*" class="form-control">
        </div>
        <div class="col-md-6 d-flex align-items-end">
            <a href="{{ route($prefix . '.media.index') }}" class="btn btn-outline-primary btn-sm fw-bold">Buka Galeri Kelola Gambar &rarr;</a>
        </div>

        <div class="col-12">
            <label class="form-label small fw-bold">Teks Pertanyaan</label>
            <textarea name="question" rows="2" class="form-control" placeholder="Tulis pertanyaan di sini..." required></textarea>
        </div>

        <div id="mcqInputs" class="row g-2">
            <div class="col-md-3"><input type="text" name="options[0]" class="form-control" placeholder="Opsi A"></div>
            <div class="col-md-3"><input type="text" name="options[1]" class="form-control" placeholder="Opsi B"></div>
            <div class="col-md-3"><input type="text" name="options[2]" class="form-control" placeholder="Opsi C"></div>
            <div class="col-md-3"><input type="text" name="options[3]" class="form-control" placeholder="Opsi D"></div>
            <div class="col-md-4 mt-2">
                <label class="form-label small fw-bold">Jawaban Benar</label>
                <select name="correct_option" class="form-select">
                    <option value="0">Opsi A</option>
                    <option value="1">Opsi B</option>
                    <option value="2">Opsi C</option>
                    <option value="3">Opsi D</option>
                </select>
            </div>
        </div>

        <div id="verseInputs" class="col-12 d-none">
            <label class="form-label small fw-bold">Teks Ayat Lengkap (untuk Susun Ayat)</label>
            <input type="text" name="verse_text" class="form-control" placeholder="Contoh: TUHAN ADALAH GEMBALAKU TAKKAN KEKURANGAN AKU">
        </div>

        <div class="col-md-8">
            <input type="text" name="explanation" class="form-control" placeholder="Pembahasan jawaban (ditampilkan setelah anak menjawab)">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select"><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Soal</button>
        </div>
    </form>
</div>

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

    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Permainan</th><th>Pertanyaan</th><th>Gambar</th><th>Jawaban Benar</th><th>Poin</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($questions as $q)
                    <tr>
                        <td class="small fw-bold">{{ $q->game?->title }}</td>
                        <td>{{ Str::limit($q->question, 80) }}</td>
                        <td>
                            @if($q->image)
                                <img src="{{ $q->image->public_url }}" loading="lazy" class="rounded" style="width: 48px; height: 48px; object-fit: cover;">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="small text-success fw-bold">{{ $q->options->firstWhere('is_correct', true)?->option_text }}</td>
                        <td>{{ $q->points }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editQuestion{{ $q->id }}">Edit / Gambar</button>
                            @if(auth()->user()->isAdmin())
                                <form action="{{ route('admin.questions.destroy', $q) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus soal ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    <div class="modal fade" id="editQuestion{{ $q->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg"><div class="modal-content">
                            <form action="{{ route($prefix . '.questions.update', $q) }}" method="POST" enctype="multipart/form-data">
                                @csrf @method('PUT')
                                <div class="modal-header"><h5 class="modal-title">Edit Pertanyaan &amp; Gambar</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Permainan</label>
                                        <select name="game_id" class="form-select">
                                            @foreach($games as $g)
                                                <option value="{{ $g->id }}" @selected($q->game_id == $g->id)>{{ $g->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-bold">Tipe Soal</label>
                                        <select name="question_type" class="form-select">
                                            <option value="multiple_choice" @selected($q->question_type === 'multiple_choice')>Pilihan Ganda</option>
                                            <option value="verse_arrange" @selected($q->question_type === 'verse_arrange')>Susun Ayat</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small fw-bold">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="active" @selected($q->status === 'active')>Aktif</option>
                                            <option value="inactive" @selected($q->status === 'inactive')>Nonaktif</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Teks Pertanyaan</label>
                                        <textarea name="question" rows="2" class="form-control" required>{{ $q->question }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Pilih Gambar Tersimpan <span class="text-danger">*</span></label>
                                        <select name="image_id" class="form-select">
                                            <option value="">-- Pilih Gambar (atau upload baru) --</option>
                                            @foreach($mediaAssets as $m)
                                                <option value="{{ $m->id }}" @selected($q->image_id == $m->id)>[{{ $m->category }}] {{ $m->filename }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Atau Upload Gambar Baru <span class="text-danger">*</span></label>
                                        <input type="file" name="upload_image" accept="image/*" class="form-control">
                                    </div>
                                    @if($q->question_type === 'verse_arrange')
                                        <div class="col-12">
                                            <label class="form-label small fw-bold">Teks Ayat Lengkap</label>
                                            <input type="text" name="verse_text" value="{{ $q->options->firstWhere('is_correct', true)?->option_text }}" class="form-control">
                                        </div>
                                    @else
                                        @php $correctIdx = 0; @endphp
                                        @foreach($q->options->values() as $idx => $opt)
                                            @if($opt->is_correct) @php $correctIdx = $idx; @endphp @endif
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Opsi {{ chr(65 + $idx) }}</label>
                                                <input type="text" name="options[{{ $idx }}]" value="{{ $opt->option_text }}" class="form-control">
                                            </div>
                                        @endforeach
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold">Jawaban Benar</label>
                                            <select name="correct_option" class="form-select">
                                                @foreach($q->options->values() as $idx => $opt)
                                                    <option value="{{ $idx }}" @selected($correctIdx === $idx)>Opsi {{ chr(65 + $idx) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Poin</label>
                                        <input type="number" name="points" value="{{ $q->points }}" class="form-control" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Urutan</label>
                                        <input type="number" name="order_number" value="{{ $q->order_number }}" class="form-control" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">Pembahasan</label>
                                        <input type="text" name="explanation" value="{{ $q->explanation }}" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer"><button type="submit" class="btn btn-primary fw-bold">Simpan Perubahan</button></div>
                            </form>
                        </div></div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $questions->links() }}
</div>
@endsection

@push('scripts')
<script>
document.getElementById('qTypeSelect').addEventListener('change', function() {
    const isVerse = this.value === 'verse_arrange';
    document.getElementById('mcqInputs').classList.toggle('d-none', isVerse);
    document.getElementById('verseInputs').classList.toggle('d-none', !isVerse);
});

document.getElementById('createQuestionForm').addEventListener('submit', function(e) {
    const hasSelected = document.getElementById('createImageSelect').value !== '';
    const hasUpload = document.getElementById('createUploadImage').files.length > 0;
    if (!hasSelected && !hasUpload) {
        e.preventDefault();
        alert('Gambar wajib diisi! Silakan pilih gambar tersimpan atau upload gambar baru terlebih dahulu.');
    }
});
</script>
@endpush
