@extends('layouts.app')
@section('judul', 'Dashboard Saya')
@section('modul', 'home')
@section('isi')
    <section class="welcome"><div><span class="eyebrow">DASHBOARD SISWA</span><h2>Halo, {{ $siswa->nama_siswa }} 👋</h2>
        <p>{{ $siswa->kelas ? $siswa->kelas->nama_lengkap : 'Kelas belum ditentukan' }} · {{ $siswa->tahunAjaran ? $siswa->tahunAjaran->label : 'Tahun ajaran belum ditentukan' }} · Pilih menu untuk membuka tiap bagian secara terpisah.</p></div><div class="welcome-icon">✦</div></section>
    <section class="stat-grid">
        <article class="stat-card"><span>Presensi tercatat</span><strong>{{ $presensiTotal }}</strong><small>Hadir {{ $presensiHadir }} kali</small></article>
        <article class="stat-card"><span>Poin pelanggaran BK</span><strong>{{ $poinBk }}</strong><small>Total poin tercatat</small></article>
        <article class="stat-card"><span>Prestasi</span><strong>{{ $prestasi }}</strong><small>Prestasi yang dicatat</small></article>
    </section>
    @include('modul._pengumuman', ['pengumuman' => $pengumuman])
@endsection
