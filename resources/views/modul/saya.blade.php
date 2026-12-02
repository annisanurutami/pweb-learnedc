@extends('layouts.app')
@section('judul', $judul)
@section('modul', 'saya')
@section('ikon', 'fa-graduation-cap')
@section('isi')
    @if($halaman === 'pengumuman')
        <section class="panel">
            <div class="panel-heading"><h2>{{ $judul }}</h2></div>
            @forelse($baris as $p)
                <article class="announcement"><small>{{ $p->tanggal_post->translatedFormat('d F Y') }}</small><b>{{ $p->judul }}</b><p>{{ $p->isi_pengumuman }}</p></article>
            @empty
                <div class="empty-state">Belum ada pengumuman.</div>
            @endforelse
        </section>
    @elseif($halaman === 'piket')
        <section class="panel"><div class="panel-heading"><h2>Jadwal Piket Saya</h2></div>
            <x-tabel :kepala="['Hari']" :jumlah="$baris->count()">@foreach($baris as $r)<tr><td>{{ $r->hari }}</td></tr>@endforeach</x-tabel></section>
        <section class="panel"><div class="panel-heading"><h2>Jadwal Piket Kelas</h2></div>
            <x-tabel :kepala="['Hari', 'Siswa']" :jumlah="$kelas->count()">@foreach($kelas as $r)<tr><td>{{ $r->hari }}</td><td>{{ $r->siswa->nama_siswa }}</td></tr>@endforeach</x-tabel></section>
    @else
        <section class="panel">
            <div class="panel-heading"><h2>{{ $judul }}</h2></div>
            @if($halaman === 'jadwal')
                <x-tabel :kepala="['Hari', 'Mulai', 'Selesai', 'Mata pelajaran', 'Guru']" :jumlah="$baris->count()">
                    @foreach($baris as $r)<tr><td>{{ $r->hari }}</td><td>{{ $r->mulai }}</td><td>{{ $r->selesai }}</td><td>{{ $r->mapel->nama_mapel }}</td><td>{{ $r->guru->nama_guru }}</td></tr>@endforeach
                </x-tabel>
            @elseif($halaman === 'nilai')
                <x-tabel :kepala="['Mata pelajaran', 'Tugas', 'UTS', 'UAS']" :jumlah="$baris->count()">
                    @foreach($baris as $r)<tr><td>{{ $r->mapel->nama_mapel }}</td><td>{{ $r->nilai_tugas }}</td><td>{{ $r->nilai_uts }}</td><td>{{ $r->nilai_uas }}</td></tr>@endforeach
                </x-tabel>
            @elseif($halaman === 'presensi')
                <x-tabel :kepala="['Tanggal', 'Keterangan', 'Status', 'Persetujuan']" :jumlah="$baris->count()">
                    @foreach($baris as $r)<tr><td>{{ $r->tanggal }}</td><td>{{ $r->jadwal->mapel->nama_mapel ?? '—' }}</td><td>{{ $r->status }}</td><td>{{ $r->status_persetujuan }}</td></tr>@endforeach
                </x-tabel>
            @elseif($halaman === 'prestasi')
                <x-tabel :kepala="['Prestasi', 'Tingkat', 'Tanggal']" :jumlah="$baris->count()">
                    @foreach($baris as $r)<tr><td>{{ $r->nama_prestasi }}</td><td>{{ $r->tingkat }}</td><td>{{ $r->tanggal }}</td></tr>@endforeach
                </x-tabel>
            @elseif($halaman === 'bk')
                <x-tabel :kepala="['Tanggal', 'Catatan', 'Poin']" :jumlah="$baris->count()">
                    @foreach($baris as $r)<tr><td>{{ $r->tanggal }}</td><td>{{ $r->nama_pelanggaran }}</td><td>{{ $r->poin }}</td></tr>@endforeach
                </x-tabel>
            @endif
        </section>
    @endif
@endsection
