<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Guru &amp; Admin – Iman Mendrofa</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background: #1E1B4B; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 16px; }
        .staff-card { background: #fff; border-radius: 20px; max-width: 400px; width: 100%; box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
    </style>
</head>
<body>
<div class="staff-card p-4 p-sm-5">
    <div class="text-center mb-4">
        <h4 class="fw-bold mb-1">Portal Guru &amp; Admin</h4>
        <small class="text-muted fw-semibold">Sekolah Minggu Digital – Iman Mendrofa</small>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-3 py-2">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('staff.login.submit') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-bold">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3">Masuk Dashboard</button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ route('login') }}" class="text-decoration-none small fw-bold text-secondary">&larr; Kembali ke Login Anak</a>
    </div>
</div>
</body>
</html>
