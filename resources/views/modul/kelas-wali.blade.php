@extends('layouts.app')
@section('judul', 'Data Kelas')
@section('modul', 'kelas')
@section('ikon', 'fa-people-roof')
@section('isi')
    @if($kelas)
        <section class="stat-grid">
            <article class="stat-card"><span>Siswa di kelas</span><strong>{{ $siswa->count() }}</strong><small>Data siswa aktif di kelas</small></article>
            <article class="stat-card"><span>Presensi tercatat</span><strong>{{ $presensi }}</strong><small>Seluruh status kehadiran</small></article>
            <article class="stat-card"><span>Rata-rata nilai</span><strong>{{ $nilaiRata }}</strong><small>Dari {{ $nilaiJumlah }} data nilai</small></article>
            <article class="stat-card"><span>Poin BK kelas</span><strong>{{ $poin }}</strong><small>Total poin tercatat</small></article>
            <article class="stat-card"><span>Prestasi</span><strong>{{ $prestasi }}</strong><small>Prestasi kelas</small></article>
        </section>
    @endif
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">DATA AKADEMIK</span><h2>{{ $kelas ? $kelas->nama_lengkap : 'Kelas belum ditetapkan' }}</h2></div></div>
        @if($kelas)
            <x-tabel :kepala="['Kelas', 'NISN', 'Nama siswa', 'Jenis kelamin']" :jumlah="$siswa->count()">
                @foreach($siswa as $s)<tr><td>{{ $kelas->nama_kelas }}</td><td>{{ $s->nisn }}</td><td>{{ $s->nama_siswa }}</td><td>{{ $s->jenis_kelamin }}</td></tr>@endforeach
            </x-tabel>
        @else
            <div class="empty-state">Anda belum ditugaskan sebagai wali kelas.</div>
        @endif
    </section>
@endsection
