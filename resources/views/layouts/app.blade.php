<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - TaniRuang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}">
            <span class="brand-mark">T</span>
            <span><strong>TaniRuang</strong><small>Farm management</small></span>
        </a>
        <div class="nav-caption">RUANG KERJA</div>
        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><span class="nav-icon">01</span> Ringkasan</a>
            <a href="{{ route('farm.index', 'lands') }}" class="{{ request()->route('resource') === 'lands' ? 'active' : '' }}"><span class="nav-icon">02</span> Lahan</a>
            <a href="{{ route('farm.index', 'crops') }}" class="{{ request()->route('resource') === 'crops' ? 'active' : '' }}"><span class="nav-icon">03</span> Tanaman</a>
            <a href="{{ route('farm.index', 'schedules') }}" class="{{ request()->route('resource') === 'schedules' ? 'active' : '' }}"><span class="nav-icon">04</span> Jadwal tanam</a>
            <a href="{{ route('farm.index', 'harvests') }}" class="{{ request()->route('resource') === 'harvests' ? 'active' : '' }}"><span class="nav-icon">05</span> Hasil panen</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}"><span class="nav-icon">06</span> Pengguna</a>
            @endif
        </nav>
        <div class="sidebar-note">
            <span class="note-kicker">CATATAN MUSIM</span>
            <strong>Rencana baik, panen lebih terukur.</strong>
            <p>Satukan lahan, jadwal, dan hasil dalam satu ruang kerja.</p>
        </div>
        <div class="sidebar-bottom">
            <div class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="profile-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Pengelola' }}</small></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit" title="Keluar">Keluar</button></form>
        </div>
    </aside>
    <main class="main-area">
        <header class="topbar">
            <div><span class="eyebrow">MANAJEMEN PERTANIAN</span><span class="top-date">{{ now()->translatedFormat('l, d F Y') }}</span></div>
            <div class="topbar-right"><span class="live-dot"></span><span>Data tersimpan</span><span class="role-pill">{{ auth()->user()->role === 'admin' ? 'ADMIN' : 'USER' }}</span></div>
        </header>
        <section class="page-content">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @yield('content')
        </section>
        <footer class="footer">TaniRuang <span>·</span> Sistem Manajemen Pertanian <span>·</span> PBO Laravel</footer>
    </main>
</div>
</body>
</html>
