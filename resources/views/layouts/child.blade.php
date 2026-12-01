<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sekolah Minggu Digital – Iman Mendrofa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sky-blue: #38BDF8;
            --sky-soft: #E0F2FE;
            --sun-yellow: #FACC15;
            --sun-soft: #FEF9C3;
            --royal-purple: #8B5CF6;
            --purple-soft: #EDE9FE;
            --leaf-green: #22C55E;
            --green-soft: #DCFCE7;
            --bg-canvas: #F0F9FF;
        }
        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(180deg, #E0F2FE 0%, #F8FAFC 45%, #FEF9C3 100%);
            min-height: 100vh;
            color: #1E293B;
            padding-bottom: 84px;
        }
        h1, h2, h3, h4, .font-display {
            font-family: 'Fredoka', sans-serif;
        }
        .kid-card {
            background: #FFFFFF;
            border: 3px solid #E2E8F0;
            border-radius: 24px;
            box-shadow: 0 8px 20px rgba(56, 189, 248, 0.12);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .kid-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(139, 92, 246, 0.16);
        }
        .btn-kid {
            border-radius: 18px;
            font-weight: 800;
            padding: 12px 22px;
            font-size: 1.05rem;
            border-bottom: 4px solid rgba(0, 0, 0, 0.18);
            transition: transform 0.12s ease;
        }
        .btn-kid:active {
            transform: translateY(2px);
            border-bottom-width: 2px;
        }
        .btn-kid-primary {
            background: linear-gradient(135deg, #8B5CF6, #6366F1);
            color: #fff;
            border-color: #4F46E5;
        }
        .btn-kid-primary:hover { color: #fff; filter: brightness(1.05); }
        .btn-kid-yellow {
            background: #FACC15;
            color: #422006;
            border-color: #CA8A04;
        }
        .btn-kid-yellow:hover { color: #422006; background: #FDE047; }
        .btn-kid-green {
            background: #22C55E;
            color: #fff;
            border-color: #15803D;
        }
        .btn-kid-green:hover { color: #fff; background: #16A34A; }
        .top-bar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 3px solid #BAE6FD;
        }
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #FFFFFF;
            border-top: 3px solid #BAE6FD;
            z-index: 1030;
            padding: 8px 0;
        }
        .bottom-nav a {
            color: #64748B;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 700;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }
        .bottom-nav a.active {
            color: #7C3AED;
        }
        .stat-pill {
            border-radius: 999px;
            padding: 6px 14px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        @media (min-width: 992px) {
            body { padding-bottom: 32px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="top-bar sticky-top py-2 px-3">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ route('child.home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white" style="width: 40px; height: 40px; background: linear-gradient(135deg, #38BDF8, #8B5CF6) !important;">
                    <i data-lucide="sparkles" style="width: 22px; height: 22px;"></i>
                </span>
                <div>
                    <div class="font-display fw-bold text-dark lh-1" style="font-size: 1.05rem;">Sekolah Minggu Digital</div>
                    <small class="text-primary fw-bold">Iman Mendrofa</small>
                </div>
            </a>

            <div class="d-none d-lg-flex align-items-center gap-3">
                <a href="{{ route('child.home') }}" class="btn btn-sm {{ request()->routeIs('child.home') ? 'btn-primary' : 'btn-light' }} rounded-pill px-3 fw-bold">Beranda</a>
                <a href="{{ route('child.games') }}" class="btn btn-sm {{ request()->routeIs('child.games*') ? 'btn-primary' : 'btn-light' }} rounded-pill px-3 fw-bold">Pilih Permainan</a>
                <a href="{{ route('child.leaderboard') }}" class="btn btn-sm {{ request()->routeIs('child.leaderboard') ? 'btn-primary' : 'btn-light' }} rounded-pill px-3 fw-bold">Peringkat</a>
                <a href="{{ route('child.progress') }}" class="btn btn-sm {{ request()->routeIs('child.progress') ? 'btn-primary' : 'btn-light' }} rounded-pill px-3 fw-bold">Perkembanganku</a>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold d-flex align-items-center gap-1">
                    <i data-lucide="log-out" style="width: 16px; height: 16px;"></i>
                    <span class="d-none d-sm-inline">Keluar</span>
                </button>
            </form>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('error'))
            <div class="alert alert-danger rounded-4 fw-bold">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success rounded-4 fw-bold">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <nav class="bottom-nav d-lg-none">
        <div class="container d-flex justify-content-around">
            <a href="{{ route('child.home') }}" class="{{ request()->routeIs('child.home') ? 'active' : '' }}">
                <i data-lucide="home" style="width: 22px; height: 22px;"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('child.games') }}" class="{{ request()->routeIs('child.games*') ? 'active' : '' }}">
                <i data-lucide="gamepad-2" style="width: 22px; height: 22px;"></i>
                <span>Main</span>
            </a>
            <a href="{{ route('child.leaderboard') }}" class="{{ request()->routeIs('child.leaderboard') ? 'active' : '' }}">
                <i data-lucide="trophy" style="width: 22px; height: 22px;"></i>
                <span>Peringkat</span>
            </a>
            <a href="{{ route('child.progress') }}" class="{{ request()->routeIs('child.progress') ? 'active' : '' }}">
                <i data-lucide="star" style="width: 22px; height: 22px;"></i>
                <span>Nilaimu</span>
            </a>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>
    @stack('scripts')
</body>
</html>
