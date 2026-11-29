@extends('layouts.app')
@section('judul', 'Ringkasan')
@section('modul', 'home')
@section('isi')
    <section class="welcome"><div><span class="eyebrow">PORTAL SEKOLAH</span><h2>Selamat datang, {{ $akun->nama() }}</h2><p>Kelola aktivitas belajar dan data sekolah dari satu tempat.</p></div><div class="welcome-icon">✦</div></section>
    <section class="stat-grid">
        @foreach($metrik as [$label, $nilai])
            <article class="stat-card"><span>{{ $label }}</span><strong>{{ $nilai }}</strong><small>Data dalam sistem</small></article>
        @endforeach
    </section>
    @include('modul._pengumuman', ['pengumuman' => $pengumuman])
@endsection
