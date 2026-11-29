@php
    $peranAktif = $akun->peranAktif();
    $menu = \App\Support\Menu::untuk($peranAktif);
    $namaAkun = $akun->nama();
    $foto = $akun->fotoUrl();
    $notice = session('notice');
    if (! $notice && $errors->any()) {
        $notice = ['message' => $errors->first(), 'type' => 'error', 'action' => ''];
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Ringkasan') · learnEDC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laravel.css') }}">
</head>
<body>
<div class="admin-wrapper">
    <header class="navbar-admin">
        <div class="navbar-brand-section">
            <button type="button" class="navbar-toggle-btn" id="sidebarToggleBtn" aria-label="Buka menu"><i class="fa-solid fa-bars"></i></button>
            <a href="{{ route('beranda') }}" class="brand-link">
                <img src="{{ asset('assets/logo.png') }}" alt="Learn's EDC" class="brand-logo-img">
                <span class="brand-text-group"><span class="brand-title">LEARN'S EDC</span><span class="brand-subtitle">Education Management</span></span>
            </a>
        </div>
        <div class="navbar-search-section">
            <div class="search-box"><i class="fa-solid fa-magnifying-glass search-icon"></i><input class="search-input page-search-input" id="pageSearch" type="search" placeholder="Cari data di halaman ini..." aria-label="Cari data di halaman ini"><span class="search-result-count" id="pageSearchStatus" aria-live="polite"></span></div>
        </div>
        <div class="navbar-actions-section">
            <div class="time-capsule" aria-label="Waktu lokal perangkat">
                <span class="time-hour" id="liveTimeClock">--:--:--</span>
                <span class="time-date" id="liveDateText">Memuat tanggal...</span>
                <span class="time-zone" id="liveTimeZone"></span>
            </div>
            <a class="notif-button-wrapper" href="{{ route('beranda') }}" title="Buka ringkasan dan pengumuman" aria-label="Buka ringkasan dan pengumuman">
                <span class="notif-btn" aria-hidden="true"><i class="fa-solid fa-bell"></i></span>
            </a>
            <div class="profile-section">
                <div class="profile-display">
                    <div class="profile-avatar-circle">@if($foto)<img src="{{ $foto }}" alt="Foto profil">@else{{ mb_strtoupper(mb_substr($namaAkun, 0, 1)) }}@endif</div>
                    <div class="profile-info"><span class="profile-name">{{ $namaAkun }}</span><span class="profile-role">{{ $akun->labelPeranAktif() }}</span></div>
                </div>
            </div>
        </div>
    </header>
    <div class="admin-body">
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
        <aside class="sidebar-admin" id="sidebarAdmin">
            <div class="sidebar-admin-mobile-header">
                <span class="brand-title">MENU LEARN'S EDC</span>
                <button type="button" class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Tutup menu"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="sidebar-role-card"><span class="role-badge-label">ROLE AKTIF</span><span class="role-badge-title">{{ $akun->labelPeranAktif() }}</span></div>
            @if(count($akun->peranTersedia()) > 1)
                <div class="role-switcher">
                    <span class="role-switcher-label">Ganti akun/peran</span>
                    <div class="role-switcher-options">
                        @foreach($akun->peranTersedia() as $p)
                            @continue($p === $peranAktif)
                            <form method="post" action="{{ route('peran.simpan') }}">
                                @csrf
                                <input type="hidden" name="active_role" value="{{ $p }}">
                                <button class="role-switcher-button" type="submit">Beralih ke {{ \App\Support\Akun::LABEL_PERAN[$p] ?? $p }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                            </form>
                        @endforeach
                    </div>
                    <small class="role-switcher-help">Guru mapel melihat kelas sesuai jadwal; wali kelas melihat siswa di kelas yang ditugaskan.</small>
                </div>
            @endif
            <div class="sidebar-section-title">MENU UTAMA</div>
            <ul class="sidebar-menu-list">
                @foreach($menu as $item)
                    <li class="sidebar-menu-item"><a class="sidebar-link {{ request()->routeIs(...explode('|', $item['pola'])) ? 'active' : '' }}" href="{{ route($item['rute']) }}"><span class="sidebar-icon {{ $item['kelasIkon'] }}"><i class="fa-solid {{ $item['ikon'] }}"></i></span><span class="sidebar-text">{{ $item['label'] }}</span></a></li>
                @endforeach
            </ul>
            <div class="sidebar-bottom-group">
                <a href="{{ route('profil.edit') }}" class="sidebar-link btn-setting {{ request()->routeIs('profil.*') ? 'active' : '' }}"><span class="sidebar-icon"><i class="fa-solid fa-gear"></i></span><span class="sidebar-text">Pengaturan</span></a>
                <a href="#" class="sidebar-link btn-logout" id="logoutLink"><span class="sidebar-icon"><i class="fa-solid fa-arrow-right-from-bracket"></i></span><span class="sidebar-text">Keluar (Logout)</span></a>
            </div>
        </aside>
        <main class="admin-content module-@yield('modul', 'home')">
            <header class="page-header-banner app-page-header">
                <div class="banner-icon-box"><i class="fa-solid @yield('ikon', 'fa-graduation-cap')"></i></div>
                <div class="banner-title-group"><h1 class="banner-title">@yield('judul', 'Ringkasan')</h1><p class="banner-subtitle">{{ $akun->labelPeranAktif() }} · Sistem Informasi Sekolah</p></div>
            </header>
            @if($notice)
                <div class="action-flash" data-type="{{ $notice['type'] ?? 'success' }}" data-action="{{ $notice['action'] ?? '' }}" data-message="{{ $notice['message'] ?? '' }}" hidden></div>
            @endif

            @yield('isi')

            <footer class="footer">Learn's EDC · Sistem Informasi Sekolah</footer>
        </main>
    </div>
</div>
<div class="action-toast-region" id="actionToastRegion" aria-live="polite" aria-atomic="true"></div>
<dialog class="action-confirm-dialog" id="actionConfirmDialog" aria-labelledby="actionConfirmTitle" aria-describedby="actionConfirmDescription">
    <div class="action-confirm-art" id="actionConfirmArt" aria-hidden="true">🧸</div>
    <p class="action-confirm-eyebrow" id="actionConfirmEyebrow">CEK DULU YUK!</p>
    <h2 id="actionConfirmTitle">Yakin mau melanjutkan?</h2>
    <p id="actionConfirmDescription"></p>
    <div class="action-confirm-buttons">
        <button type="button" class="action-confirm-cancel" id="cancelActionConfirm">Jangan dulu</button>
        <button type="button" class="action-confirm-delete" id="acceptActionConfirm">Lanjutkan</button>
    </div>
</dialog>
<dialog class="logout-dialog" id="logoutDialog" aria-labelledby="logoutDialogTitle" aria-describedby="logoutDialogDescription">
    <div class="logout-dialog-art" aria-hidden="true"><i class="fa-solid fa-moon"></i><span>✦</span></div>
    <p class="logout-dialog-eyebrow">SEBENTAR LAGI!</p>
    <h2 id="logoutDialogTitle">Mau istirahat dulu?</h2>
    <p id="logoutDialogDescription">Kamu yakin ingin keluar dari akun learnEDC?</p>
    <div class="logout-dialog-actions">
        <button type="button" class="logout-dialog-cancel" id="cancelLogout">Tetap di sini</button>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-dialog-confirm"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> Ya, keluar</button>
        </form>
    </div>
</dialog>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
