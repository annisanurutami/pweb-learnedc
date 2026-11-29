@extends('layouts.app')
@section('judul', 'Jenis Pelanggaran')
@section('modul', 'jenis_pelanggaran')
@section('ikon', 'fa-list-check')
@section('isi')
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">MASTER DATA</span><h2>{{ $ubah ? 'Edit Jenis Pelanggaran' : 'Tambah Jenis Pelanggaran' }}</h2></div></div>
        <x-form-simpan :url="$ubah ? route('jenis-pelanggaran.update', $ubah->jenis_pelanggaran_id) : route('jenis-pelanggaran.store')" aksi="save_violation_type" :ubah="$ubah">
            <x-isian label="Nama pelanggaran" name="nama_pelanggaran" :nilai="$ubah->nama_pelanggaran ?? ''" maxlength="150" />
            <x-isian label="Poin BK" name="poin" type="number" :nilai="$ubah->poin ?? 0" min="0" />
            <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan jenis pelanggaran' }}</button>
            @if($ubah)<a class="button outline cancel-button" href="{{ route('jenis-pelanggaran.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
        </x-form-simpan>
    </section>
    <section class="panel">
        <div class="panel-heading"><h2>Daftar Jenis Pelanggaran</h2></div>
        <x-tabel :kepala="['Nama pelanggaran', 'Poin BK']" :aksi="true" :jumlah="$daftar->count()">
            @foreach($daftar as $j)
                <tr><td>{{ $j->nama_pelanggaran }}</td><td>{{ $j->poin }}</td>
                    <x-aksi-baris :edit="route('jenis-pelanggaran.index', ['edit_jenis_pelanggaran' => $j->jenis_pelanggaran_id])" :hapus="route('jenis-pelanggaran.destroy', $j->jenis_pelanggaran_id)" aksi="delete_violation_type" pesan="Yakin ingin menghapus jenis pelanggaran ini? Catatan yang sudah dibuat tetap tersimpan." pesanEdit="Buka jenis pelanggaran ini untuk diedit?" /></tr>
            @endforeach
        </x-tabel>
    </section>
@endsection
