@extends('layouts.app')
@section('judul', 'Data Siswa')
@section('modul', 'siswa')
@section('ikon', 'fa-user-graduate')
@section('isi')
    <section class="stat-grid module-stats">
        <article class="stat-card"><span>Total siswa</span><strong>{{ $siswa->count() }}</strong><small>Seluruh tahun ajaran</small></article>
        <article class="stat-card"><span>Laki-laki</span><strong>{{ $jumlahL }}</strong><small>Siswa terdaftar</small></article>
        <article class="stat-card"><span>Perempuan</span><strong>{{ $jumlahP }}</strong><small>Siswa terdaftar</small></article>
        <article class="stat-card"><span>Rombongan belajar</span><strong>{{ $kelas->count() }}</strong><small>Kelas tersedia</small></article>
    </section>
    <section class="panel module-entry-panel">
        <div class="panel-heading"><div><span class="eyebrow">PENDAFTARAN</span><h2>{{ $ubah ? 'Edit Data Siswa' : 'Tambah Siswa' }}</h2></div></div>
        <x-form-simpan :url="$ubah ? route('siswa.update', $ubah->siswa_id) : route('siswa.store')" aksi="save_student" :ubah="$ubah">
            <x-isian label="NISN" name="nisn" :nilai="$ubah->nisn ?? ''" maxlength="10" inputmode="numeric" />
            <x-isian label="Nama lengkap" name="nama_siswa" :nilai="$ubah->nama_siswa ?? ''" maxlength="100" />
            <x-isian label="Username" name="username" :nilai="$ubah->username ?? ''" maxlength="50" />
            <x-isian :label="$ubah ? 'Password baru (opsional)' : 'Password awal'" name="password" type="password" :wajib="! $ubah" minlength="10" autocomplete="new-password" />
            <x-pilihan label="Jenis kelamin" name="jenis_kelamin">
                <option value="">Pilih jenis kelamin</option>
                <option value="L" @selected(old('jenis_kelamin', $ubah->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
                <option value="P" @selected(old('jenis_kelamin', $ubah->jenis_kelamin ?? '') === 'P')>Perempuan</option>
            </x-pilihan>
            <x-pilihan label="Kelas" name="kelas_id">
                <option value="">Pilih kelas</option>
                @foreach($kelas as $k)<option value="{{ $k->kelas_id }}" @selected(old('kelas_id', $ubah->kelas_id ?? null) == $k->kelas_id)>{{ $k->label }}</option>@endforeach
            </x-pilihan>
            <x-pilihan label="Tahun ajaran" name="tahun_ajaran">
                <option value="">Pilih tahun ajaran</option>
                @php $tahunDipilih = old('tahun_ajaran', $ubah ? ($ubah->tahunAjaran->tahun_ajaran ?? '') : $aktif->tahun_ajaran); @endphp
                @foreach($pilihanTahun as $t)<option value="{{ $t }}" @selected($tahunDipilih === $t)>{{ $t }}</option>@endforeach
            </x-pilihan>
            <x-pilihan label="Semester" name="semester">
                @php $semDipilih = old('semester', $ubah ? ($ubah->tahunAjaran->semester ?? $aktif->semester) : $aktif->semester); @endphp
                @foreach(['Ganjil', 'Genap'] as $s)<option value="{{ $s }}" @selected($semDipilih === $s)>{{ $s }}</option>@endforeach
            </x-pilihan>
            <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan siswa' }}</button>
            @if($ubah)<a class="button outline cancel-button" href="{{ route('siswa.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
        </x-form-simpan>
    </section>
    <section class="panel module-list-panel">
        <div class="panel-heading"><div><span class="eyebrow">MASTER DATA</span><h2>Daftar Siswa</h2></div><span class="count">{{ $siswa->count() }} siswa</span></div>
        @foreach($grup as $tahun => $perJurusan)
            <div class="student-year-group" data-search-group>
                <h3 class="student-year-heading">Tahun Ajaran {{ $tahun }}</h3>
                @foreach($perJurusan as $jurusan => $baris)
                    <h4 class="student-major-heading">Jurusan: {{ $jurusan }}</h4>
                    <x-tabel :kepala="['NISN', 'Nama', 'Username', 'JK', 'Kelas', 'Semester']" :aksi="true" :jumlah="$baris->count()">
                        @foreach($baris as $s)
                            <tr>
                                <td>{{ $s->nisn }}</td><td>{{ $s->nama_siswa }}</td><td>{{ $s->username }}</td><td>{{ $s->jenis_kelamin }}</td>
                                <td>{{ $s->kelas ? $s->kelas->nama_lengkap : 'Belum ditempatkan' }}</td><td>{{ $s->tahunAjaran->semester ?? '—' }}</td>
                                <x-aksi-baris :edit="route('siswa.index', ['edit_siswa' => $s->siswa_id])" :hapus="route('siswa.destroy', $s->siswa_id)" aksi="delete_student" pesan="Yakin ingin menghapus siswa ini? Data akademik terkait juga akan terhapus." pesanEdit="Buka data siswa ini untuk diedit?" />
                            </tr>
                        @endforeach
                    </x-tabel>
                @endforeach
            </div>
        @endforeach
        @if($siswa->isEmpty())<div class="empty-state">Belum ada data untuk ditampilkan.</div>@endif
    </section>
@endsection
