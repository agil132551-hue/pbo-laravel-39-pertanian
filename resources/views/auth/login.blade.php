<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - TaniRuang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-page">
<div class="auth-art">
    <a class="brand brand-light" href="{{ route('login') }}"><span class="brand-mark">T</span><span><strong>TaniRuang</strong><small>Farm management</small></span></a>
    <div class="auth-hero"><span class="eyebrow">TUMBUH DENGAN PERENCANAAN</span><h1>Setiap musim punya cerita. <em>Kelola dengan lebih baik.</em></h1><p>Ruang kerja sederhana untuk mengatur lahan, jadwal tanam, perawatan, dan hasil panen.</p></div>
    <div class="auth-art-bottom"><span>01 — LAHAN</span><span>02 — TANAM</span><span>03 — PANEN</span></div>
</div>
<main class="auth-panel">
    <div class="auth-form-wrap">
        <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
        <h2>Masuk ke akun</h2>
        <p class="muted">Lanjutkan mengelola aktivitas pertanianmu.</p>
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('login.store') }}" class="form-stack">
            @csrf
            <label>Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus autocomplete="email"></label>
            <label>Kata sandi<input type="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password"></label>
            <label class="check-line"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
            <button class="button button-primary button-wide" type="submit">Masuk ke dashboard <span>→</span></button>
        </form>
        <p class="auth-switch">Belum memiliki akun? <a href="{{ route('register') }}">Daftar gratis</a></p>
        <div class="demo-hint">Akun demo admin: <strong>admin@taniruang.test</strong> / <strong>password</strong><br>Akun demo user: <strong>petani@taniruang.test</strong> / <strong>password</strong><br>Akun identitas: <strong>2025606601048@student.umpi.ac.id</strong> / <strong>password</strong></div>
    </div>
    <div class="auth-source">Terinspirasi dari kebutuhan pengelolaan lahan, jadwal, dan panen pertanian.</div>
</main>
</body>
</html>
