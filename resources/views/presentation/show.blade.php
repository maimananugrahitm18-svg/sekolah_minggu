<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presentasi: {{ $game->title }} – Iman Mendrofa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-grad: linear-gradient(135deg, #1E1B4B 0%, #312E81 45%, #4C1D95 100%);
        }
        * { box-sizing: border-box; }
        html, body {
            height: 100dvh;
            margin: 0;
            overflow: hidden;
        }
        body {
            font-family: 'Nunito', sans-serif;
            background: var(--bg-grad);
            color: #FFFFFF;
            display: flex;
            flex-direction: column;
        }
        h1, h2, h3, .font-display { font-family: 'Fredoka', sans-serif; }
        .tv-topbar {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            padding: 8px 20px;
            flex-shrink: 0;
        }
        .slide-stage {
            flex: 1;
            min-height: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(8px, 1.5vh, 20px) clamp(12px, 2vw, 28px);
        }
        .slide-card {
            background: #FFFFFF;
            color: #1E293B;
            border-radius: 28px;
            max-width: 1260px;
            width: 100%;
            max-height: 100%;
            padding: clamp(14px, 2.2vh, 28px) clamp(18px, 2.5vw, 36px);
            box-shadow: 0 28px 60px rgba(0, 0, 0, 0.38);
            border: 5px solid #FACC15;
            animation: slidePop 0.28s ease-out;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
        }
        @keyframes slidePop {
            from { opacity: 0; transform: translateY(10px) scale(0.99); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .tv-question {
            font-size: clamp(1.1rem, 2.5vh, 2rem);
            line-height: 1.28;
            font-weight: 700;
            color: #0F172A;
        }
        .tv-image {
            max-height: clamp(140px, 50vh, 430px);
            width: 100%;
            object-fit: contain;
            border-radius: 20px;
            border: 4px solid #BAE6FD;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
            background: #F0F9FF;
        }
        @media (max-width: 767.98px) {
            html, body { height: auto; min-height: 100dvh; overflow-y: auto; }
            .slide-card { max-height: none; overflow: visible; }
            .tv-image { max-height: 24vh; }
        }
        .opt-box {
            border-radius: 16px;
            padding: clamp(8px, 1.4vh, 14px) 16px;
            font-size: clamp(0.92rem, 2vh, 1.35rem);
            font-weight: 800;
            border: 3px solid #CBD5E1;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: transform 0.2s ease, background-color 0.25s ease;
        }
        .opt-badge {
            width: clamp(32px, 4.2vh, 42px);
            height: clamp(32px, 4.2vh, 42px);
            border-radius: 11px;
            background: #1E293B;
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: clamp(0.9rem, 1.8vh, 1.15rem);
        }
        .opt-correct {
            background: linear-gradient(135deg, #22C55E, #16A34A) !important;
            color: #FFFFFF !important;
            border-color: #15803D !important;
            transform: scale(1.02);
            box-shadow: 0 10px 22px rgba(34, 197, 94, 0.35);
        }
        .opt-correct .opt-badge {
            background: #FACC15;
            color: #422006;
        }
        .opt-dim {
            opacity: 0.42;
        }
        .verse-chip {
            font-size: clamp(0.9rem, 2vh, 1.35rem);
            font-weight: 800;
            padding: clamp(6px, 1vh, 10px) clamp(12px, 1.5vw, 18px);
            border-radius: 999px;
            background: #FEF9C3;
            color: #422006;
            border: 3px solid #FACC15;
        }
        .answer-banner {
            background: linear-gradient(135deg, #DCFCE7, #FEF9C3);
            border: 3px solid #22C55E;
            border-radius: 18px;
            padding: clamp(10px, 1.5vh, 16px) 20px;
        }
        .tv-controls {
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(8px);
            padding: 8px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            flex-shrink: 0;
        }
        .btn-tv {
            border-radius: 14px;
            font-weight: 800;
            padding: 8px 20px;
            font-size: clamp(0.9rem, 1.8vh, 1.05rem);
        }
    </style>
</head>
<body>

<div class="tv-topbar d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('presentation.index') }}" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-bold">&larr; Daftar Game</a>
        <div>
            <span class="badge bg-warning text-dark rounded-pill px-3 fw-bold me-2">{{ $game->game_type_label }}</span>
            <span class="fw-bold fs-5">{{ $game->title }}</span>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-info text-dark rounded-pill px-3 py-2 fs-6 fw-bold" id="slideIndicator">Slide Pembuka</span>
        <button type="button" id="soundToggleBtn" class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-bold">🔊 Suara: ON</button>
        <button type="button" id="fullscreenBtn" class="btn btn-sm btn-light rounded-pill px-3 fw-bold">⛶ Layar Penuh (F)</button>
    </div>
</div>

<main class="slide-stage">
    <div id="slideContainer" class="slide-card"></div>
</main>

<footer class="tv-controls d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="small opacity-75 d-none d-md-block">
        Pintasan Keyboard / Clicker: <strong>Spasi / Panah Kanan (&rarr;)</strong> Lanjut &bull; <strong>Panah Kiri (&larr;)</strong> Kembali &bull; <strong>F</strong> Layar Penuh
    </div>
    <div class="d-flex gap-2 mx-auto mx-md-0">
        <button type="button" id="prevBtn" class="btn btn-outline-light btn-tv">&larr; Sebelumnya</button>
        <button type="button" id="nextBtn" class="btn btn-warning text-dark btn-tv">Mulai Presentasi &rarr;</button>
    </div>
</footer>

<script>
const game = @json($game);
const slides = @json($slides);

// State:
// step = 0 => Cover Slide
// step = 1..(slides.length * 2) => odd = Slide 1 (Soal), even = Slide 2 (Jawaban)
// step = (slides.length * 2) + 1 => Closing Slide
let currentStep = 0;
let soundEnabled = true;
const maxStep = (slides.length * 2) + 1;
const optionColors = ['#E0F2FE', '#FEF9C3', '#EDE9FE', '#FCE7F3'];

function playChime(type = 'reveal') {
    if (!soundEnabled) return;
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const notes = type === 'reveal' ? [523.25, 659.25, 783.99, 1046.5] : [440, 554.37];
        notes.forEach((freq, i) => {
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'triangle';
            osc.frequency.value = freq;
            gain.gain.setValueAtTime(0.14, ctx.currentTime + i * 0.09);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + i * 0.09 + 0.35);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start(ctx.currentTime + i * 0.09);
            osc.stop(ctx.currentTime + i * 0.09 + 0.35);
        });
    } catch (e) {}
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function renderSlide() {
    const container = document.getElementById('slideContainer');
    const indicator = document.getElementById('slideIndicator');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    // Re-trigger animation cleanly
    container.style.animation = 'none';
    container.offsetHeight;
    container.style.animation = null;

    prevBtn.disabled = currentStep === 0;

    if (currentStep === 0) {
        indicator.textContent = `Pembuka • ${slides.length} Soal`;
        nextBtn.textContent = slides.length > 0 ? 'Tampilkan Soal 1 →' : 'Selesai';
        nextBtn.className = 'btn btn-warning text-dark btn-tv';
        container.innerHTML = `
            <div class="text-center py-4">
                <div class="mb-3" style="font-size: 4.5rem;">🎉📖✨</div>
                <span class="badge bg-primary rounded-pill px-4 py-2 fs-6 mb-3">${escapeHtml(game.game_type_label || game.game_type)}</span>
                <h1 class="display-4 fw-bold text-dark mb-3">${escapeHtml(game.title)}</h1>
                <p class="fs-4 text-secondary mb-4 mx-auto" style="max-width: 720px;">${escapeHtml(game.description || 'Ayo kita tebak bersama-sama!')}</p>
                <div class="d-inline-flex gap-3 flex-wrap justify-content-center">
                    <span class="badge bg-warning text-dark fs-5 px-4 py-2 rounded-pill">Total ${slides.length} Pertanyaan</span>
                    <span class="badge bg-success fs-5 px-4 py-2 rounded-pill">Mode Layar TV / Videotron</span>
                </div>
            </div>
        `;
        return;
    }

    if (currentStep >= maxStep) {
        indicator.textContent = 'Selesai 🏆';
        nextBtn.textContent = 'Ulangi dari Awal ↺';
        nextBtn.className = 'btn btn-info text-dark btn-tv';
        container.innerHTML = `
            <div class="text-center py-5">
                <div style="font-size: 5rem;">🏆🌟🙌</div>
                <h1 class="display-3 fw-bold text-primary mt-2 mb-3">Hebat Sekali!</h1>
                <p class="fs-3 text-secondary mb-4">Semua pertanyaan pada permainan <strong>${escapeHtml(game.title)}</strong> sudah selesai dibahas bersama!</p>
                <div class="fs-4 fw-bold text-success">Tuhan Yesus Memberkati! 💛</div>
            </div>
        `;
        return;
    }

    const qIndex = Math.floor((currentStep - 1) / 2);
    const isAnswerSlide = (currentStep % 2 === 0);
    const q = slides[qIndex];

    if (!isAnswerSlide) {
        indicator.textContent = `Soal ${q.number} / ${slides.length} • Slide 1 (Tebak!)`;
        nextBtn.textContent = 'Tampilkan Jawaban (Slide 2) 💡';
        nextBtn.className = 'btn btn-success btn-tv';
    } else {
        indicator.textContent = `Soal ${q.number} / ${slides.length} • Slide 2 (Jawaban!)`;
        nextBtn.textContent = (qIndex + 1 < slides.length) ? `Soal ${q.number + 1} →` : 'Slide Penutup 🏆';
        nextBtn.className = 'btn btn-warning text-dark btn-tv';
    }

    let bodyHtml = '';
    if (q.question_type === 'verse_arrange') {
        if (!isAnswerSlide) {
            const chips = (q.shuffled_words || []).map(w => `<span class="verse-chip">${escapeHtml(w)}</span>`).join('');
            bodyHtml = `
                <div class="p-3 rounded-4 bg-light border border-2 border-primary text-center mt-2">
                    <div class="fw-bold text-muted mb-2 small">Susun kata-kata acak di bawah ini menjadi ayat yang benar:</div>
                    <div class="d-flex flex-wrap justify-content-center gap-2">${chips}</div>
                </div>
            `;
        } else {
            bodyHtml = `
                <div class="answer-banner text-center mt-2">
                    <div class="badge bg-success px-3 py-1 rounded-pill mb-1">✅ JAWABAN YANG BENAR</div>
                    <div class="fs-3 font-display fw-bold text-dark my-1">"${escapeHtml(q.correct_text)}"</div>
                    ${q.explanation ? `<p class="mb-0 mt-1 text-secondary"><strong>Pembahasan:</strong> ${escapeHtml(q.explanation)}</p>` : ''}
                </div>
            `;
        }
    } else {
        const optsHtml = (q.options || []).map((opt, idx) => {
            let cls = 'opt-box';
            let style = `background-color: ${optionColors[idx % 4]};`;
            let check = '';
            if (isAnswerSlide) {
                if (opt.is_correct) {
                    cls += ' opt-correct';
                    style = '';
                    check = '<span class="ms-auto fs-5">✅</span>';
                } else {
                    cls += ' opt-dim';
                }
            }
            return `
                <div class="col-12 col-sm-6">
                    <div class="${cls}" style="${style}">
                        <span class="opt-badge">${opt.label}</span>
                        <span>${escapeHtml(opt.text)}</span>
                        ${check}
                    </div>
                </div>
            `;
        }).join('');

        let expBanner = '';
        if (isAnswerSlide) {
            expBanner = `
                <div class="answer-banner mt-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success px-3 py-1 rounded-pill">🎉 JAWABAN BENAR: ${escapeHtml(q.correct_text)}</span>
                    </div>
                    ${q.explanation ? `<div class="text-dark mt-1" style="font-size: clamp(0.9rem, 1.8vh, 1.1rem);"><strong>Pembahasan:</strong> ${escapeHtml(q.explanation)}</div>` : ''}
                </div>
            `;
        }

        bodyHtml = `<div class="row g-2 mt-1">${optsHtml}</div>${expBanner}`;
    }

    const headerBar = `
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge ${isAnswerSlide ? 'bg-success' : 'bg-primary'} rounded-pill px-3 py-1">
                ${isAnswerSlide ? 'SLIDE 2 • JAWABAN' : 'SLIDE 1 • PERTANYAAN'} (${q.number}/${slides.length})
            </span>
            <span class="badge bg-warning text-dark rounded-pill px-3 py-1">+${q.points} Poin</span>
        </div>
    `;

    if (q.image_url) {
        container.innerHTML = `
            ${headerBar}
            <div class="row g-3 align-items-center">
                <div class="col-12 col-md-5 text-center">
                    <img src="${escapeHtml(q.image_url)}" alt="Ilustrasi Alkitab" class="tv-image">
                </div>
                <div class="col-12 col-md-7">
                    <div class="tv-question mb-2">${escapeHtml(q.question)}</div>
                    ${bodyHtml}
                </div>
            </div>
        `;
    } else {
        container.innerHTML = `
            ${headerBar}
            <div class="tv-question text-center mb-2">${escapeHtml(q.question)}</div>
            ${bodyHtml}
        `;
    }
}

function goNext() {
    if (currentStep >= maxStep) {
        currentStep = 0;
    } else {
        currentStep++;
        if (currentStep > 0 && currentStep < maxStep && currentStep % 2 === 0) {
            playChime('reveal');
        }
    }
    renderSlide();
}

function goPrev() {
    if (currentStep > 0) {
        currentStep--;
        renderSlide();
    }
}

document.getElementById('nextBtn').addEventListener('click', goNext);
document.getElementById('prevBtn').addEventListener('click', goPrev);

document.getElementById('soundToggleBtn').addEventListener('click', function () {
    soundEnabled = !soundEnabled;
    this.textContent = soundEnabled ? '🔊 Suara: ON' : '🔇 Suara: OFF';
});

document.getElementById('fullscreenBtn').addEventListener('click', () => {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().catch(() => {});
    } else {
        document.exitFullscreen().catch(() => {});
    }
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight' || e.key === ' ' || e.key === 'Enter' || e.key === 'PageDown') {
        e.preventDefault();
        goNext();
    } else if (e.key === 'ArrowLeft' || e.key === 'PageUp') {
        e.preventDefault();
        goPrev();
    } else if (e.key.toLowerCase() === 'f') {
        document.getElementById('fullscreenBtn').click();
    }
});

renderSlide();
</script>
</body>
</html>
