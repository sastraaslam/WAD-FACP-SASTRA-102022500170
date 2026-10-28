<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RuangKos') — RuangKos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/kos.css') }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('assets.index') }}">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m3.5 10 8.5-7 8.5 7v10.5h-17V10Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 20.5v-7h6v7M7.5 9.5h.01M16.5 9.5h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span><strong>ruang<span>kos</span></strong><small>PROPERTY MANAGEMENT</small></span>
            </a>

            <div class="sidebar-label">MENU UTAMA</div>
            <nav class="side-nav" aria-label="Navigasi utama">
                <a class="nav-link" href="{{ route('assets.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/></svg>
                    <span>Ringkasan</span>
                </a>
                <a class="nav-link {{ request()->routeIs('assets.*') ? 'active' : '' }}" href="{{ route('assets.index') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v8.5" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                    <span>Data aset</span>
                    <span class="nav-dot"></span>
                </a>
            </nav>

            <div class="sidebar-note">
                <span class="note-icon">✦</span>
                <strong>Kelola lebih mudah</strong>
                <p>Pantau semua aset kos dalam satu tempat.</p>
            </div>

            <div class="sidebar-bottom">
                <div class="avatar">RK</div>
                <div class="user-meta"><strong>Pengelola Kos</strong><span>Administrator</span></div>
                <span class="user-menu" aria-hidden="true">···</span>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="breadcrumb"><span>RuangKos</span><span class="crumb-separator">/</span><strong>@yield('section', 'Dashboard')</strong></div>
                <div class="topbar-right">
                    <span class="today">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                    <span class="topbar-divider"></span>
                    <span class="topbar-avatar">RK</span>
                </div>
            </header>

            @if (session('success'))
                <div class="flash-message" role="status">
                    <span class="flash-check">✓</span>{{ session('success') }}
                    <button type="button" class="flash-close" aria-label="Tutup notifikasi" onclick="this.parentElement.remove()">×</button>
                </div>
            @endif

            @yield('content')

            <footer class="footer">© {{ now()->year }} RuangKos <span>•</span> Kelola kos dengan lebih tenang.</footer>
        </main>
    </div>
</body>
</html>
