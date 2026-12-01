@extends('layouts.child')

@section('title', $game->title . ' – Bermain')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Header Permainan -->
        <div class="kid-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="badge bg-primary rounded-pill px-3">{{ $game->game_type_label }}</span>
                <h5 class="fw-bold mb-0 mt-1">{{ $game->title }}</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                @if($game->duration > 0)
                    <div class="stat-pill bg-danger-subtle text-danger" id="timerBox">
                        <i data-lucide="clock" style="width: 18px;"></i>
                        <span id="timerText">{{ $game->duration }}s</span>
                    </div>
                @endif
                <div class="stat-pill bg-warning-subtle text-dark">
                    <span id="progressText">Soal 1 / {{ $preparedQuestions->count() }}</span>
                </div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="progress rounded-pill mb-4" style="height: 14px; background: #E2E8F0;">
            <div id="progressBar" class="progress-bar bg-success progress-bar-striped progress-bar-animated" style="width: 0%;"></div>
        </div>

        <!-- Area Soal -->
        <div class="kid-card p-3 p-md-4" id="questionCard">
            <div id="questionImageBox" class="text-center mb-3 d-none">
                <div class="d-inline-block p-1 rounded-4" style="background: #E0F2FE; border: 3px solid #38BDF8;">
                    <img id="questionImage" src="" alt="Ilustrasi Alkitab" loading="lazy" class="img-fluid rounded-4 shadow-sm" style="max-height: clamp(130px, 26vh, 220px); object-fit: contain;">
                </div>
            </div>

            <h4 class="fw-bold text-center mb-3" id="questionText">Memuat pertanyaan...</h4>

            <!-- Mode Pilihan Ganda (Tebak Gambar / Tokoh / Kuis / Cerita) -->
            <div id="mcqOptions" class="row g-3"></div>

            <!-- Mode Susun Ayat -->
            <div id="verseArrangeBox" class="d-none">
                <div class="p-3 rounded-4 border border-2 border-primary bg-light mb-3" style="min-height: 76px;">
                    <small class="text-muted fw-bold d-block mb-2">Susunan Ayatmu:</small>
                    <div id="verseTarget" class="d-flex flex-wrap gap-2"></div>
                </div>
                <div class="p-3 rounded-4 bg-warning-subtle mb-3">
                    <small class="text-dark fw-bold d-block mb-2">Pilih Kata di Bawah Ini:</small>
                    <div id="verseBank" class="d-flex flex-wrap gap-2"></div>
                </div>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" id="resetVerseBtn" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">Ulangi Kata</button>
                    <button type="button" id="submitVerseBtn" class="btn btn-kid btn-kid-primary px-4">Kirim Jawaban!</button>
                </div>
            </div>

            <!-- Feedback Setelah Menjawab -->
            <div id="feedbackBox" class="mt-4 p-4 rounded-4 d-none">
                <h4 class="fw-bold mb-1" id="feedbackTitle"></h4>
                <p class="mb-3" id="feedbackExplanation"></p>
                <button type="button" id="nextQuestionBtn" class="btn btn-kid btn-kid-yellow w-100">
                    Soal Berikutnya &rarr;
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const questions = @json($preparedQuestions);
const answerUrl = @json(route('child.sessions.answer', $session));
const completeUrl = @json(route('child.sessions.complete', $session));
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const totalDuration = {{ (int) $game->duration }};

let currentIndex = 0;
let isLocked = false;
let selectedWords = [];
let remainingTime = totalDuration;
let timerInterval = null;

function renderQuestion() {
    isLocked = false;
    const q = questions[currentIndex];
    document.getElementById('progressText').textContent = `Soal ${currentIndex + 1} / ${questions.length}`;
    document.getElementById('progressBar').style.width = `${((currentIndex) / questions.length) * 100}%`;
    document.getElementById('questionText').textContent = q.question;

    const imgBox = document.getElementById('questionImageBox');
    const imgEl = document.getElementById('questionImage');
    if (q.image_url) {
        imgEl.src = q.image_url;
        imgBox.classList.remove('d-none');
    } else {
        imgBox.classList.add('d-none');
    }

    const feedbackBox = document.getElementById('feedbackBox');
    feedbackBox.classList.add('d-none');

    const mcqBox = document.getElementById('mcqOptions');
    const verseBox = document.getElementById('verseArrangeBox');
    mcqBox.innerHTML = '';

    if (q.question_type === 'verse_arrange') {
        mcqBox.classList.add('d-none');
        verseBox.classList.remove('d-none');
        renderVerseBuilder(q.shuffled_words || []);
    } else {
        verseBox.classList.add('d-none');
        mcqBox.classList.remove('d-none');
        const colors = ['#E0F2FE', '#FEF9C3', '#EDE9FE', '#DCFCE7'];
        q.options.forEach((opt, idx) => {
            const col = document.createElement('div');
            col.className = 'col-12 col-sm-6';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn w-100 p-3 text-start fw-bold rounded-4 border-2 shadow-sm';
            btn.style.backgroundColor = colors[idx % 4];
            btn.style.borderColor = '#CBD5E1';
            btn.style.fontSize = '1.05rem';
            btn.dataset.optionId = opt.id;
            btn.textContent = `${String.fromCharCode(65 + idx)}. ${opt.text}`;
            btn.addEventListener('click', () => submitMcq(q.id, opt.id, btn));
            col.appendChild(btn);
            mcqBox.appendChild(col);
        });
    }
}

function renderVerseBuilder(words) {
    selectedWords = [];
    const target = document.getElementById('verseTarget');
    const bank = document.getElementById('verseBank');
    target.innerHTML = '';
    bank.innerHTML = '';

    words.forEach((word, index) => {
        const chip = document.createElement('button');
        chip.type = 'button';
        chip.className = 'btn btn-light border-2 border-warning fw-bold rounded-pill px-3 py-2';
        chip.textContent = word;
        chip.dataset.idx = index;
        chip.addEventListener('click', () => {
            if (isLocked || chip.disabled) return;
            chip.disabled = true;
            chip.classList.add('opacity-25');
            selectedWords.push({ word, index });
            updateVerseTarget();
        });
        bank.appendChild(chip);
    });
}

function updateVerseTarget() {
    const target = document.getElementById('verseTarget');
    target.innerHTML = '';
    selectedWords.forEach((item, pos) => {
        const chip = document.createElement('button');
        chip.type = 'button';
        chip.className = 'btn btn-primary fw-bold rounded-pill px-3 py-2';
        chip.textContent = item.word;
        chip.addEventListener('click', () => {
            if (isLocked) return;
            selectedWords.splice(pos, 1);
            const bankBtn = document.querySelector(`#verseBank button[data-idx="${item.index}"]`);
            if (bankBtn) {
                bankBtn.disabled = false;
                bankBtn.classList.remove('opacity-25');
            }
            updateVerseTarget();
        });
        target.appendChild(chip);
    });
}

document.getElementById('resetVerseBtn').addEventListener('click', () => {
    if (isLocked) return;
    renderVerseBuilder(questions[currentIndex].shuffled_words || []);
});

document.getElementById('submitVerseBtn').addEventListener('click', () => {
    if (isLocked) return;
    const answerText = selectedWords.map(w => w.word).join(' ');
    if (!answerText.trim()) {
        alert('Pilih kata-kata terlebih dahulu ya!');
        return;
    }
    sendAnswer({ question_id: questions[currentIndex].id, answer_text: answerText });
});

function submitMcq(questionId, optionId, clickedBtn) {
    if (isLocked) return;
    sendAnswer({ question_id: questionId, selected_option_id: optionId }, clickedBtn);
}

async function sendAnswer(payload, clickedBtn = null) {
    isLocked = true;
    try {
        const res = await fetch(answerUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        });
        const data = await res.json();
        showFeedback(data, clickedBtn);
    } catch (e) {
        isLocked = false;
        alert('Koneksi terganggu, coba kirim jawaban lagi.');
    }
}

function showFeedback(data, clickedBtn) {
    const feedbackBox = document.getElementById('feedbackBox');
    const titleEl = document.getElementById('feedbackTitle');
    const expEl = document.getElementById('feedbackExplanation');
    const nextBtn = document.getElementById('nextQuestionBtn');

    feedbackBox.classList.remove('d-none', 'bg-success-subtle', 'bg-danger-subtle', 'text-success-emphasis', 'text-danger-emphasis');

    if (data.is_correct) {
        feedbackBox.classList.add('bg-success-subtle', 'text-success-emphasis');
        titleEl.textContent = `🎉 Hebat! Jawaban Benar (+${data.earned_points} Poin)`;
        if (clickedBtn) {
            clickedBtn.style.backgroundColor = '#22C55E';
            clickedBtn.style.color = '#FFFFFF';
        }
    } else {
        feedbackBox.classList.add('bg-danger-subtle', 'text-danger-emphasis');
        titleEl.textContent = '😊 Hampir tepat! Tetap semangat ya!';
        if (clickedBtn) {
            clickedBtn.style.backgroundColor = '#EF4444';
            clickedBtn.style.color = '#FFFFFF';
        }
        if (data.correct_option_id) {
            const rightBtn = document.querySelector(`#mcqOptions button[data-option-id="${data.correct_option_id}"]`);
            if (rightBtn) {
                rightBtn.style.backgroundColor = '#22C55E';
                rightBtn.style.color = '#FFFFFF';
            }
        }
    }

    let expText = data.explanation || '';
    if (data.correct_text && !data.is_correct) {
        expText = `Ayat yang benar: "${data.correct_text}". ${expText}`;
    }
    expEl.textContent = expText;

    nextBtn.textContent = (currentIndex + 1 >= questions.length) ? 'Lihat Hasil Akhir 🏆' : 'Soal Berikutnya →';
}

document.getElementById('nextQuestionBtn').addEventListener('click', () => {
    if (currentIndex + 1 < questions.length) {
        currentIndex++;
        renderQuestion();
    } else {
        finishGame();
    }
});

async function finishGame() {
    if (timerInterval) clearInterval(timerInterval);
    document.getElementById('progressBar').style.width = '100%';
    const res = await fetch(completeUrl, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
        },
    });
    const data = await res.json();
    window.location.href = data.redirect_url;
}

if (totalDuration > 0) {
    timerInterval = setInterval(() => {
        remainingTime--;
        document.getElementById('timerText').textContent = `${remainingTime}s`;
        if (remainingTime <= 0) {
            clearInterval(timerInterval);
            finishGame();
        }
    }, 1000);
}

renderQuestion();
</script>
@endpush
