<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kegiatan') &middot; Buku Tamu Kampus</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">BT</div>
                <div>
                    <strong>Buku Tamu</strong>
                    <span>Kegiatan Kampus</span>
                </div>
            </div>

            <nav class="nav">
                <p class="nav-label">Menu Utama</p>

                <a href="{{ route('events.index') }}" class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                        <path d="M16 2v4M8 2v4M3 10h18"></path>
                    </svg>
                    Kegiatan
                </a>

                <a href="{{ route('guests.index') }}" class="nav-link {{ request()->routeIs('guests.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Buku Tamu
                </a>

                <a href="{{ route('rekap.index') }}" class="nav-link {{ request()->routeIs('rekap.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 3v18h18"></path>
                        <path d="M7 15l4-4 3 3 5-6"></path>
                    </svg>
                    Rekap
                </a>
            </nav>

            <div class="sidebar-footer">
                Kelompok 7 &middot; PBO<br>
                <small>Laravel 13 &amp; MySQL</small>
            </div>
        </aside>

        <div class="main">
            <header class="topbar">
                <div>
                    <span class="topbar-eyebrow">Sistem Buku Tamu</span>
                    <span class="topbar-date">{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
                <span class="stage-badge">Tahap 5 &middot; Rekap &amp; Statistik</span>
            </header>

            <main class="content">
                @if (session('success'))
                    <div class="alert alert-success">
                        <span>&#10003;</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
