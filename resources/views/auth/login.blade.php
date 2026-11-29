<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Learn's EDC</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laravel.css') }}">
</head>
<body>
    <div class="bg-watermarks" aria-hidden="true">
        <div class="watermark-item wm-top-left"><img src="{{ asset('assets/logo.png') }}" alt=""><span>LEARN'S EDC</span></div>
        <div class="watermark-item wm-bottom-left"><img src="{{ asset('assets/logo.png') }}" alt=""><span>LEARN'S EDC</span></div>
        <div class="watermark-item wm-right"><img src="{{ asset('assets/logo.png') }}" alt=""><span>LEARN'S EDC</span></div>
        <div class="watermark-item wm-bottom-right"><span>LEARN'S EDC</span></div>
    </div>
    <main class="login-card">
        <div class="card-logo"><img src="{{ asset('assets/logo.png') }}" alt="Logo Learn's EDC"></div>
        <h1 class="brand-title">LEARN'S EDC</h1>
        <p class="brand-subtitle">Education Data Center &mdash; Sistem Manajemen Sekolah</p>

        @if(! $siap)
            <div class="alert alert-error"><span>⚠️ {{ $pesan }}</span></div>
        @elseif($errors->any())
            <div class="alert alert-error"><span>⚠️ {{ $errors->first() }}</span></div>
        @endif

        @if($siap && $perluSetup)
            <p class="setup-note">Belum ada akun di sistem. Buat akun Admin Utama pertama untuk memulai.</p>
            <form method="post" action="{{ route('setup.admin') }}" class="login-form" autocomplete="off">
                @csrf
                <div class="form-group"><label for="nama_admin" class="form-label">Nama Admin Utama</label><input id="nama_admin" name="nama_admin" class="form-input" placeholder="Masukkan nama lengkap..." value="{{ old('nama_admin') }}" required></div>
                <div class="form-group"><label for="username" class="form-label">Username</label><input id="username" name="username" class="form-input" placeholder="Buat username..." autocomplete="username" value="{{ old('username') }}" required></div>
                <div class="form-group"><label for="email" class="form-label">Email (Opsional)</label><input id="email" name="email" type="email" class="form-input" placeholder="Masukkan email..." autocomplete="email" value="{{ old('email') }}"></div>
                <div class="form-group"><label for="password" class="form-label">Password (Minimal 10 Karakter)</label><input id="password" name="password" type="password" class="form-input" placeholder="Buat password..." autocomplete="new-password" minlength="10" required></div>
                <button class="btn-submit" type="submit"><span class="btn-icon">&#x1F510;</span><span>Buat Akun Admin Utama</span></button>
            </form>
        @else
            <form method="post" action="{{ route('login.proses') }}" class="login-form" autocomplete="off">
                @csrf
                <div class="form-group"><label for="username" class="form-label">Username / NIP / NISN</label><input id="username" name="username" class="form-input" placeholder="Masukkan Username..." value="{{ old('username') }}" autocomplete="username" required></div>
                <div class="form-group"><label for="password" class="form-label">Password</label><input id="password" name="password" type="password" class="form-input" placeholder="Masukkan Password..." autocomplete="current-password" required></div>
                <button class="btn-submit" type="submit" @disabled(! $siap)><span class="btn-icon">&#x1F510;</span><span>Masuk ke learnEDC</span></button>
            </form>
        @endif
        <footer class="card-footer">&copy; {{ date('Y') }} Learn's EDC &middot; Sistem Informasi Manajemen Sekolah</footer>
    </main>
</body>
</html>
