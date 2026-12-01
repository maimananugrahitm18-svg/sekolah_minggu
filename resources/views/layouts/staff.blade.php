<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Pengelola – Iman Mendrofa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #F1F5F9; }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1E1B4B 0%, #312E81 100%);
            color: #E2E8F0;
        }
        .sidebar .nav-link {
            color: #CBD5E1;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 4px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.14);
            color: #FFFFFF;
        }
        .card-panel {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.06);
        }
        @media (max-width: 991.98px) {
            .sidebar { width: 100%; min-height: auto; }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex flex-column flex-lg-row">
    <aside class="sidebar p-3 flex-shrink-0">
        <div class="d-flex align-items-center justify-content-between mb-4 px-2">
            <div>
                <div class="fw-bold text-white fs-6">SEKOLAH MINGGU</div>
                <small class="text-info fw-semibold">Iman Mendrofa ({{ auth()->user()->isAdmin() ? 'Admin' : 'Guru' }})</small>
            </div>
            <button class="btn btn-sm btn-outline-light d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#staffMenu">
                <i data-lucide="menu" style="width: 18px; height: 18px;"></i>
            </button>
        </div>

        <nav id="staffMenu" class="collapse d-lg-block">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard" style="width:18px"></i> Dashboard</a>
                <a href="{{ route('admin.teachers.index') }}" class="nav-link {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}"><i data-lucide="user-check" style="width:18px"></i> Data Guru</a>
                <a href="{{ route('admin.children.index') }}" class="nav-link {{ request()->routeIs('admin.children.*') ? 'active' : '' }}"><i data-lucide="users" style="width:18px"></i> Data Anak</a>
                <a href="{{ route('admin.classes.index') }}" class="nav-link {{ request()->routeIs('admin.classes.*') ? 'active' : '' }}"><i data-lucide="school" style="width:18px"></i> Data Kelas</a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i data-lucide="folder" style="width:18px"></i> Kategori Permainan</a>
                <a href="{{ route('admin.games.index') }}" class="nav-link {{ request()->routeIs('admin.games.*') ? 'active' : '' }}"><i data-lucide="gamepad-2" style="width:18px"></i> Kelola Permainan</a>
                <a href="{{ route('presentation.index') }}" class="nav-link {{ request()->routeIs('presentation.*') ? 'active' : '' }}"><i data-lucide="tv" style="width:18px"></i> Mode Presentasi TV</a>
                <a href="{{ route('admin.questions.index') }}" class="nav-link {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}"><i data-lucide="help-circle" style="width:18px"></i> Kelola Pertanyaan</a>
                <a href="{{ route('admin.media.index') }}" class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}"><i data-lucide="image" style="width:18px"></i> Kelola Gambar</a>
                <a href="{{ route('admin.results') }}" class="nav-link {{ request()->routeIs('admin.results') ? 'active' : '' }}"><i data-lucide="check-square" style="width:18px"></i> Hasil Permainan</a>
                <a href="{{ route('admin.leaderboard') }}" class="nav-link {{ request()->routeIs('admin.leaderboard') ? 'active' : '' }}"><i data-lucide="trophy" style="width:18px"></i> Peringkat Anak</a>
                <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}"><i data-lucide="bar-chart-2" style="width:18px"></i> Laporan</a>
                <a href="{{ route('admin.settings') }}" class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}"><i data-lucide="settings" style="width:18px"></i> Pengaturan</a>
            @else
                <a href="{{ route('teacher.dashboard') }}" class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}"><i data-lucide="layout-dashboard" style="width:18px"></i> Dashboard</a>
                <a href="{{ route('teacher.children') }}" class="nav-link {{ request()->routeIs('teacher.children*') ? 'active' : '' }}"><i data-lucide="users" style="width:18px"></i> Peserta Didik</a>
                <a href="{{ route('teacher.games.index') }}" class="nav-link {{ request()->routeIs('teacher.games*') ? 'active' : '' }}"><i data-lucide="gamepad-2" style="width:18px"></i> Kelola Permainan</a>
                <a href="{{ route('presentation.index') }}" class="nav-link {{ request()->routeIs('presentation.*') ? 'active' : '' }}"><i data-lucide="tv" style="width:18px"></i> Mode Presentasi TV</a>
                <a href="{{ route('teacher.questions.index') }}" class="nav-link {{ request()->routeIs('teacher.questions*') ? 'active' : '' }}"><i data-lucide="help-circle" style="width:18px"></i> Kelola Pertanyaan</a>
                <a href="{{ route('teacher.media.index') }}" class="nav-link {{ request()->routeIs('teacher.media*') ? 'active' : '' }}"><i data-lucide="image" style="width:18px"></i> Kelola Gambar</a>
                <a href="{{ route('teacher.results') }}" class="nav-link {{ request()->routeIs('teacher.results') ? 'active' : '' }}"><i data-lucide="check-square" style="width:18px"></i> Hasil Permainan</a>
                <a href="{{ route('teacher.leaderboard') }}" class="nav-link {{ request()->routeIs('teacher.leaderboard') ? 'active' : '' }}"><i data-lucide="trophy" style="width:18px"></i> Peringkat Kelas</a>
            @endif

            <hr class="border-secondary my-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link w-100 border-0 bg-transparent text-danger">
                    <i data-lucide="log-out" style="width:18px"></i> Logout
                </button>
            </form>
        </nav>
    </aside>

    <div class="flex-grow-1 p-3 p-lg-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">@yield('page_title', 'Dashboard')</h4>
            <span class="badge bg-white text-dark border px-3 py-2 rounded-pill">Halo, {{ auth()->user()->name }}</span>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script>lucide.createIcons();</script>
@stack('scripts')
</body>
</html>
