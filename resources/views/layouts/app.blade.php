<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinika - Rawat Jalan Pratama')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        @font-face {
            font-family: 'PetrovSans';
            src: url("{{ asset('Fonts/petrov_sans/PetrovSans-Regular.ttf') }}") format('truetype');
            font-weight: 400;
        }
        @font-face {
            font-family: 'PetrovSans';
            src: url("{{ asset('Fonts/petrov_sans/PetrovSans-SemiBold.ttf') }}") format('truetype');
            font-weight: 600;
        }
        @font-face {
            font-family: 'PetrovSans';
            src: url("{{ asset('Fonts/petrov_sans/PetrovSans-Bold.ttf') }}") format('truetype');
            font-weight: 700;
        }

        :root {
            --sidebar-bg: #0B1727;
            --sidebar-hover: #14243B;
            --emerald: #19B878;
            --emerald-dark: #129A63;
            --emerald-soft: #ECFDF5;
            --canvas-bg: #F5F7FA;
            --border-color: #E5E9F0;
            --text-main: #0F172A;
            --text-muted: #64748B;
        }

        body {
            font-family: 'PetrovSans', system-ui, -apple-system, sans-serif;
            background-color: var(--canvas-bg);
            color: var(--text-main);
            overflow-x: hidden;
            font-size: 0.92rem;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Figma (#0B1727) */
        .sidebar {
            width: 245px;
            background-color: var(--sidebar-bg);
            color: #94A3B8;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 1.25rem 0.9rem;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.25rem 0.5rem 1.35rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            margin-bottom: 1.25rem;
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            background-color: var(--emerald);
            border-radius: 10px;
            display: grid;
            place-items: center;
            color: #fff;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.68rem 0.95rem;
            border-radius: 10px;
            color: #94A3B8;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.18s ease;
        }

        .sidebar-link:hover {
            background-color: var(--sidebar-hover);
            color: #F8FAFC;
        }

        .sidebar-link.active {
            background-color: var(--emerald);
            color: #FFFFFF;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(25, 184, 120, 0.28);
        }

        .sidebar-link.logout-link {
            color: #F87171;
            margin-top: 0.25rem;
        }

        .sidebar-link.logout-link:hover {
            background-color: rgba(248, 113, 113, 0.12);
            color: #FCA5A5;
        }

        /* Main Area & Topbar */
        .main-area {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background: #FFFFFF;
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .topbar-search {
            display: flex;
            align-items: center;
            background: #F8FAFC;
            border: 1px solid var(--border-color);
            border-radius: 999px;
            padding: 0.25rem 0.3rem 0.25rem 1rem;
            width: 100%;
            max-width: 400px;
        }

        .topbar-search input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 0.84rem;
            color: var(--text-main);
            width: 100%;
        }

        .topbar-search-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background-color: var(--emerald);
            color: #fff;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .notif-btn {
            position: relative;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--border-color);
            background: #fff;
            display: grid;
            place-items: center;
            color: #475569;
            text-decoration: none;
        }

        .notif-badge {
            position: absolute;
            top: -3px;
            right: -3px;
            background-color: var(--emerald);
            color: #fff;
            font-size: 0.65rem;
            font-weight: 700;
            width: 17px;
            height: 17px;
            border-radius: 50%;
            display: grid;
            place-items: center;
        }

        .user-avatar-top {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #19B878, #0D9488);
            color: #fff;
            font-weight: 700;
            font-size: 0.85rem;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .place-items-center {
            place-items: center;
            line-height: 1;
        }

        /* Shared Buttons & Cards */
        .btn-emerald {
            background-color: var(--emerald);
            border-color: var(--emerald);
            color: #fff;
            font-weight: 600;
            font-size: 0.84rem;
            border-radius: 9px;
            padding: 0.52rem 1rem;
        }

        .btn-emerald:hover {
            background-color: var(--emerald-dark);
            border-color: var(--emerald-dark);
            color: #fff;
        }

        .btn-white-outline {
            background-color: #fff;
            border: 1px solid var(--border-color);
            color: #334155;
            font-weight: 600;
            font-size: 0.84rem;
            border-radius: 9px;
            padding: 0.52rem 1rem;
        }

        .btn-white-outline:hover {
            background-color: #F8FAFC;
            border-color: #CBD5E1;
            color: #0F172A;
        }

        .figma-card {
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
        }

        .kpi-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        @media (max-width: 991.98px) {
            .sidebar { display: none; }
        }
    </style>
</head>
<body>
<div class="app-wrapper">
    <!-- Sidebar Figma -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <i class="bi bi-plus-square-fill"></i>
            </div>
            <div>
                <div class="text-white fw-bold fs-6 lh-sm">Klinika</div>
                <div style="font-size: 0.72rem; color: #8FA3B8;">Rawat Jalan Pratama</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('patients.index') }}" class="sidebar-link" title="Modul Individu A">
                <i class="bi bi-people"></i>
                <span>Pasien</span>
            </a>
            <a href="{{ route('dokter.index') }}" class="sidebar-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}">
                <i class="bi bi-heart-pulse"></i>
                <span>Dokter & Medis</span>
            </a>
            <a href="{{ route('obat.daftar') }}" class="sidebar-link {{ request()->routeIs('obat.*') ? 'active' : '' }}" title="Modul Individu C">
                <i class="bi bi-capsule"></i>
                <span>Farmasi & Obat</span>
            </a>
            </a>
            <a href="#" class="sidebar-link" title="Modul Individu D">
                <i class="bi bi-hospital"></i>
                <span>Ruang Poli</span>
            </a>

            <a href="#" class="sidebar-link logout-link"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-left"></i>
                <span>Log Out</span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="main-area">
        <header class="topbar">
            <form action="{{ route('dokter.index') }}" method="GET" class="topbar-search">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari No. RM, Pasien, Dokter, atau Obat...">
                <button type="submit" class="topbar-search-btn" title="Cari">
                    <i class="bi bi-search" style="font-size: 0.8rem;"></i>
                </button>
            </form>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/api/dokter') }}" target="_blank" class="notif-btn" title="REST API JSON Aktif">
                    <i class="bi bi-bell"></i>
                    <span class="notif-badge">4</span>
                </a>

                <div class="vr text-secondary opacity-25" style="height: 28px;"></div>

                <div class="d-flex align-items-center gap-2">
                    <div class="user-avatar-top">
                        {{ strtoupper(substr(auth()->user()->name ?? 'SJ', 0, 2)) }}
                    </div>
                    <div class="lh-sm d-none sm-block d-sm-block">
                        <div class="fw-bold text-dark" style="font-size: 0.84rem;">{{ auth()->user()->name ?? 'Admin Klinik' }}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">
                            {{ (auth()->user()->role ?? 'admin') === 'admin' ? 'Kepala Poliklinik & Admin' : 'Staff Operasional Klinik' }}
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-4">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>