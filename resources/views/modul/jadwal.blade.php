@extends('layouts.app')
@section('judul', $admin ? 'Jadwal KBM' : 'Jadwal Mengajar')
@section('modul', 'jadwal')
@section('ikon', 'fa-calendar-days')
@section('isi')
    <section class="stat-grid module-stats">
        <article class="stat-card"><span>Jadwal tersimpan</span><strong>{{ $jadwal->count() }}</strong><small>Jam pelajaran</small></article>
        <article class="stat-card"><span>Hari aktif</span><strong>{{ $jumlahHari }}</strong><small>Dari Senin sampai Jumat</small></article>
        <article class="stat-card"><span>Kelas terjadwal</span><strong>{{ $jumlahKelas }}</strong><small>Rombongan belajar</small></article>
        <article class="stat-card"><span>Mata pelajaran</span><strong>{{ $jumlahMapel }}</strong><small>Dalam jadwal</small></article>
    </section>
    @if($admin)
        <section class="panel module-entry-panel">
            <div class="panel-heading"><div><span class="eyebrow">JADWAL KBM</span><h2>{{ $ubah ? 'Edit Jadwal Pelajaran' : 'Tambah Jadwal Pelajaran' }}</h2></div></div>
            <x-form-simpan :url="$ubah ? route('jadwal.update', $ubah->jadwal_id) : route('jadwal.store')" aksi="save_lesson" :ubah="$ubah">
                <x-pilihan label="Kelas" name="kelas_id" id="lesson-class">
                    <option value="">Pilih kelas</option>
                    @foreach($kelas as $k)<option value="{{ $k->kelas_id }}" data-grade-id="{{ $k->tingkat_kelas_id }}" data-major-id="{{ $k->jurusan_id }}" @selected(old('kelas_id', $ubah->kelas_id ?? null) == $k->kelas_id)>{{ $k->label }}</option>@endforeach
                </x-pilihan>
                <x-pilihan label="Mata pelajaran" name="mapel_id" id="lesson-subject">
                    <option value="">Pilih mata pelajaran</option>
                    @foreach($mapel as $m)<option value="{{ $m->mapel_id }}" data-grade-ids="{{ $m->tingkat->pluck('tingkat_kelas_id')->implode(',') }}" data-major-ids="{{ $m->jurusan->pluck('jurusan_id')->implode(',') }}" @selected(old('mapel_id', $ubah->mapel_id ?? null) == $m->mapel_id)>{{ $m->nama_mapel }} · {{ $m->jurusan->pluck('nama_jurusan')->implode(', ') }}</option>@endforeach
                </x-pilihan>
                <x-pilihan label="Guru pengajar" name="guru_id">
                    <option value="">Pilih guru</option>
                    @foreach($guru as $g)<option value="{{ $g->guru_id }}" @selected(old('guru_id', $ubah->guru_id ?? null) == $g->guru_id)>{{ $g->nama_guru }}</option>@endforeach
                </x-pilihan>
                <x-pilihan label="Hari" name="hari">
                    <option value="">Pilih hari</option>
                    @foreach(\App\Models\JadwalPelajaran::HARI as $h)<option value="{{ $h }}" @selected(old('hari', $ubah->hari ?? '') === $h)>{{ $h }}</option>@endforeach
                </x-pilihan>
                <x-isian label="Jam mulai" name="jam_mulai" type="time" :nilai="$ubah->mulai ?? ''" />
                <x-isian label="Jam selesai" name="jam_selesai" type="time" :nilai="$ubah->selesai ?? ''" />
                <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan jadwal' }}</button>
                @if($ubah)<a class="button outline cancel-button" href="{{ route('jadwal.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
            </x-form-simpan>
        </section>
    @endif
    <section class="module-list-panel schedule-panel">
        <div class="panel-heading"><div><span class="eyebrow">AKADEMIK</span><h2>{{ $admin ? 'Jadwal Pelajaran' : 'Jadwal Mengajar Saya' }}</h2></div><span class="count">{{ $aktif->tahun_ajaran }} · {{ $aktif->semester }}</span></div>
        @forelse($perKelas as $baris)
            <section class="panel">
                <div class="panel-heading"><h2>{{ $baris->first()->kelas->nama_lengkap }}</h2></div>
                <x-tabel :kepala="['Hari', 'Mulai', 'Selesai', 'Mata pelajaran', 'Guru']" :aksi="$admin" :jumlah="$baris->count()">
                    @foreach($baris as $j)
                        <tr><td>{{ $j->hari }}</td><td>{{ $j->mulai }}</td><td>{{ $j->selesai }}</td><td>{{ $j->mapel->nama_mapel }}</td><td>{{ $j->guru->nama_guru }}</td>
                            @if($admin)<x-aksi-baris :edit="route('jadwal.index', ['edit_jadwal' => $j->jadwal_id])" :hapus="route('jadwal.destroy', $j->jadwal_id)" aksi="delete_lesson" pesan="Yakin ingin menghapus jadwal pelajaran ini? Jadwal yang sudah memiliki presensi tidak dapat dihapus." pesanEdit="Buka jadwal ini untuk diedit?" />@endif
                        </tr>
                    @endforeach
                </x-tabel>
            </section>
        @empty
            <div class="panel"><div class="empty-state">Belum ada jadwal pelajaran untuk ditampilkan.</div></div>
        @endforelse
    </section>
@endsection
