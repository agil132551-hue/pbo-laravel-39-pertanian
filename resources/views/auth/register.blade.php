<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - TaniRuang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-page auth-register">
<div class="auth-art">
    <a class="brand brand-light" href="{{ route('login') }}"><span class="brand-mark">T</span><span><strong>TaniRuang</strong><small>Farm management</small></span></a>
    <div class="auth-hero"><span class="eyebrow">RUANG KERJA PERTANIAN</span><h1>Rencana hari ini, <em>hasil esok hari.</em></h1><p>Mulai catat lahan dan siklus tanam dalam satu tempat.</p></div>
    <div class="auth-art-bottom"><span>TERUKUR</span><span>TERHUBUNG</span><span>TERARAH</span></div>
</div>
<main class="auth-panel">
    <div class="auth-form-wrap">
        <span class="eyebrow">MULAI MENGELOLA</span><h2>Buat akun baru</h2><p class="muted">Pendaftaran baru otomatis menggunakan peran User.</p>
        @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('register.store') }}" class="form-stack">
            @csrf
            <label>Nama lengkap<input type="text" name="name" value="{{ old('name') }}" placeholder="Nama kamu" required autocomplete="name"></label>
            <label>Email<input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="email"></label>
            <label>Kata sandi<input type="password" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password"></label>
            <label>Ulangi kata sandi<input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required autocomplete="new-password"></label>
            <button class="button button-primary button-wide" type="submit">Buat akun <span>→</span></button>
        </form>
        <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
    </div>
</main>
</body>
</html>
