@extends('layouts.app')
@section('judul', 'Data Guru')
@section('modul', 'guru')
@section('ikon', 'fa-chalkboard-user')
@section('isi')
    <section class="stat-grid module-stats">
        <article class="stat-card"><span>Total akun pengajar</span><strong>{{ $daftar->count() }}</strong><small>Guru dan petugas terdaftar</small></article>
        @foreach($ringkas as $label => $jumlah)
            <article class="stat-card"><span>{{ $label }}</span><strong>{{ $jumlah }}</strong><small>Akun dengan peran ini</small></article>
        @endforeach
    </section>
    <section class="panel module-entry-panel">
        <div class="panel-heading"><div><span class="eyebrow">KELOLA AKUN</span><h2>{{ $ubah ? 'Edit Data Guru' : 'Tambah Guru' }}</h2></div></div>
        <x-form-simpan :url="$ubah ? route('guru.update', $ubah->guru_id) : route('guru.store')" aksi="save_teacher" :ubah="$ubah">
            <x-isian label="NIP" name="nip" :nilai="$ubah->nip ?? ''" maxlength="20" />
            <x-isian label="Nama lengkap" name="nama_guru" :nilai="$ubah->nama_guru ?? ''" maxlength="100" />
            <x-isian label="Username" name="username" :nilai="$ubah->username ?? ''" maxlength="50" />
            <x-isian :label="$ubah ? 'Password baru (opsional)' : 'Password awal'" name="password" type="password" :wajib="! $ubah" minlength="10" autocomplete="new-password" />
            <x-isian label="Email (opsional)" name="email" type="email" :nilai="$ubah->email ?? ''" :wajib="false" />
            <x-isian label="Nomor HP (opsional)" name="no_hp" :nilai="$ubah->no_hp ?? ''" :wajib="false" maxlength="20" />
            <fieldset class="role-options"><legend>Peran guru <small>Pilih satu atau beberapa</small></legend>
                <div class="role-options-list">
                    @foreach(['Guru Mapel', 'Guru Piket'] as $p)
                        <label class="role-option"><input type="checkbox" name="peran[]" value="{{ $p }}" @checked(in_array($p, old('peran', $peranUbah)))><span>{{ $p }}</span></label>
                    @endforeach
                </div>
            </fieldset>
            <small class="form-note">Peran Wali Kelas tidak diatur di sini: guru otomatis menjadi Wali Kelas saat ditugaskan pada sebuah kelas melalui menu Kelas.</small>
            <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan akun' }}</button>
            @if($ubah)<a class="button outline cancel-button" href="{{ route('guru.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
        </x-form-simpan>
    </section>
    <section class="panel module-list-panel">
        <div class="panel-heading"><div><span class="eyebrow">MASTER DATA</span><h2>Daftar Guru</h2></div><span class="count">{{ $daftar->count() }} akun</span></div>
        <x-tabel :kepala="['NIP', 'Nama', 'Username', 'Peran', 'Email', 'No. HP']" :aksi="true" :jumlah="$daftar->count()">
            @foreach($daftar as $g)
                <tr>
                    <td>{{ $g->nip }}</td><td>{{ $g->nama_guru }}</td><td>{{ $g->username }}</td>
                    <td>{{ implode(', ', $peranGuru[$g->guru_id] ?? []) ?: '—' }}</td>
                    <td>{{ $g->email ?: '—' }}</td><td>{{ $g->no_hp ?: '—' }}</td>
                    <x-aksi-baris :edit="route('guru.index', ['edit_guru' => $g->guru_id])" :hapus="route('guru.destroy', $g->guru_id)" aksi="delete_teacher" pesan="Yakin ingin menghapus guru ini?" pesanEdit="Buka data untuk mengedit guru ini?" />
                </tr>
            @endforeach
        </x-tabel>
    </section>
@endsection
