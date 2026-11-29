@extends('layouts.app')
@section('judul', 'Mata Pelajaran')
@section('modul', 'mapel')
@section('ikon', 'fa-book-open')
@section('isi')
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">KURIKULUM</span><h2>{{ $ubah ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' }}</h2></div></div>
        <x-form-simpan :url="$ubah ? route('mapel.update', $ubah->mapel_id) : route('mapel.store')" aksi="save_mapel" :ubah="$ubah">
            <label class="field"><span>Kode mapel</span><input value="{{ $ubah->kode_mapel ?? 'Dibuat otomatis saat disimpan' }}" readonly></label>
            <x-isian label="Nama mapel" name="nama_mapel" :nilai="$ubah->nama_mapel ?? ''" maxlength="100" />
            <fieldset class="role-options"><legend>Jurusan yang menggunakan mata pelajaran <small>Pilih satu atau beberapa</small></legend>
                <div class="role-options-list">
                    @foreach($jurusan as $j)
                        <label class="role-option"><input type="checkbox" name="jurusan_ids[]" value="{{ $j->jurusan_id }}" @checked(in_array($j->jurusan_id, array_map('intval', old('jurusan_ids', $jurusanDipilih))))><span>{{ $j->nama_jurusan }}</span></label>
                    @endforeach
                </div>
            </fieldset>
            <fieldset class="role-options"><legend>Tingkat yang menggunakan mata pelajaran <small>Pilih satu tingkat</small></legend>
                <div class="role-options-list">
                    @foreach($tingkat as $t)
                        <label class="role-option"><input type="radio" name="tingkat_kelas_ids[]" value="{{ $t->tingkat_kelas_id }}" @checked(in_array($t->tingkat_kelas_id, array_map('intval', old('tingkat_kelas_ids', $tingkatDipilih)))) required><span>Kelas {{ $t->nama_tingkat }}</span></label>
                    @endforeach
                </div>
            </fieldset>
            <p class="form-note">Pilihan jurusan dan tingkat akan menyaring mata pelajaran saat membuat Jadwal KBM.</p>
            <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan mapel' }}</button>
            @if($ubah)<a class="button outline cancel-button" href="{{ route('mapel.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
        </x-form-simpan>
    </section>
    <section class="panel">
        <div class="panel-heading"><h2>Daftar Mata Pelajaran</h2></div>
        <x-tabel :kepala="['Kode', 'Nama mata pelajaran', 'Jurusan', 'Tingkat kelas']" :aksi="true" :jumlah="$daftar->count()">
            @foreach($daftar as $m)
                <tr>
                    <td>{{ $m->kode_mapel }}</td><td>{{ $m->nama_mapel }}</td>
                    <td>{{ $m->jurusan->pluck('nama_jurusan')->sort()->implode(', ') ?: '—' }}</td>
                    <td>{{ $m->tingkat->sortBy('urutan')->map(fn ($t) => 'Kelas ' . $t->nama_tingkat)->implode(', ') ?: '—' }}</td>
                    <x-aksi-baris :edit="route('mapel.index', ['edit_mapel' => $m->mapel_id])" :hapus="route('mapel.destroy', $m->mapel_id)" aksi="delete_mapel" pesan="Yakin ingin menghapus mata pelajaran ini?" pesanEdit="Buka data untuk mengedit mata pelajaran ini?" />
                </tr>
            @endforeach
        </x-tabel>
    </section>
@endsection
