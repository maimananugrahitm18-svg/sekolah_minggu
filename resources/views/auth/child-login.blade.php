<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk – Sekolah Minggu Digital Iman Mendrofa</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #38BDF8 0%, #8B5CF6 55%, #FACC15 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .login-card {
            background: #FFFFFF;
            border-radius: 32px;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
            border: 4px solid #FEF08A;
        }
        h1, .font-display { font-family: 'Fredoka', sans-serif; }
        .form-control-lg {
            border-radius: 16px;
            border: 2px solid #CBD5E1;
            font-weight: 700;
            text-align: center;
            letter-spacing: 1px;
        }
        .form-control-lg:focus {
            border-color: #8B5CF6;
            box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.2);
        }
        .btn-login {
            background: linear-gradient(135deg, #22C55E, #16A34A);
            border: none;
            border-bottom: 4px solid #15803D;
            border-radius: 18px;
            font-size: 1.15rem;
            font-weight: 800;
            color: #fff;
            padding: 14px;
        }
        .btn-login:hover { color: #fff; filter: brightness(1.06); }
    </style>
</head>
<body>
<div class="login-card p-4 p-sm-5 text-center">
    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 78px; height: 78px; background: linear-gradient(135deg, #E0F2FE, #EDE9FE); border: 3px solid #38BDF8;">
        <i data-lucide="book-open-check" class="text-primary" style="width: 38px; height: 38px;"></i>
    </div>
    <h1 class="fs-3 fw-bold text-dark mb-1">SEKOLAH MINGGU DIGITAL</h1>
    <p class="fw-bold text-primary mb-4">IMAN MENDROFA</p>

    @if($errors->any())
        <div class="alert alert-danger rounded-4 fw-bold py-2">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.child.submit') }}" method="POST" class="text-start">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold text-secondary">Kode Peserta</label>
            <input type="text" name="participant_code" value="{{ old('participant_code') }}" class="form-control form-control-lg text-uppercase" placeholder="Contoh: BTH001" required autofocus>
        </div>
        <div class="mb-4">
            <label class="form-label fw-bold text-secondary">PIN Rahasia</label>
            <input type="password" name="pin" inputmode="numeric" class="form-control form-control-lg" placeholder="••••" required>
        </div>
        <button type="submit" class="btn btn-login w-100 d-flex align-items-center justify-content-center gap-2">
            <i data-lucide="log-in" style="width: 22px; height: 22px;"></i>
            MASUK &amp; MAIN!
        </button>
    </form>

    <div class="mt-4 pt-3 border-top">
        <a href="{{ route('staff.login') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
            Login Guru / Admin &rarr;
        </a>
    </div>
</div>
<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>
</body>
</html>
