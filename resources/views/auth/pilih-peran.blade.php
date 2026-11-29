<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Peran - Learn's EDC</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laravel.css') }}">
</head>
<body>
    <main class="login-card">
        <div class="card-logo"><img src="{{ asset('assets/logo.png') }}" alt="Logo Learn's EDC"></div>
        <h1 class="brand-title">PILIH PERAN</h1>
        <p class="brand-subtitle">Akun Anda memiliki lebih dari satu peran. Masuk sebagai apa hari ini?</p>
        @if($errors->any())<div class="alert alert-error"><span>⚠️ {{ $errors->first() }}</span></div>@endif
        @if(session('notice') && (session('notice')['type'] ?? '') === 'error')<div class="alert alert-error"><span>⚠️ {{ session('notice')['message'] }}</span></div>@endif
        <div class="role-choice-list">
            @foreach($peran as $p)
                <form method="post" action="{{ route('peran.simpan') }}">
                    @csrf
                    <input type="hidden" name="active_role" value="{{ $p }}">
                    <button class="btn-submit" type="submit"><span>Masuk sebagai {{ \App\Support\Akun::LABEL_PERAN[$p] ?? $p }}</span></button>
                </form>
            @endforeach
        </div>
        <form method="post" action="{{ route('logout') }}" style="text-align:center">
            @csrf
            <button type="submit" class="card-footer" style="background:none;border:0;cursor:pointer">Keluar</button>
        </form>
    </main>
</body>
</html>
