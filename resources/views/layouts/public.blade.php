<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Buku Tamu') &middot; Buku Tamu Kampus</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="public-body">
    <header class="public-topbar">
        <a href="{{ route('guests.index') }}" class="public-brand">
            <span class="brand-mark">BT</span>
            <span>
                <strong>Buku Tamu</strong>
                <small>Kegiatan Kampus</small>
            </span>
        </a>

        <nav class="public-nav">
            <a href="{{ route('guests.index') }}">Daftar Kegiatan</a>
            <a href="{{ route('events.index') }}" class="public-nav-admin">Kelola Kegiatan</a>
        </nav>
    </header>

    <main class="public-main">
        @if (session('success'))
            <div class="alert alert-success">
                <span>&#10003;</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="public-footer">
        Buku Tamu Kegiatan Kampus &middot; Kelompok 7 PBO
    </footer>
</body>
</html>
