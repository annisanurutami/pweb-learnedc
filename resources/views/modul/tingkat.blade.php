@extends('layouts.app')
@section('judul', 'Tingkat Kelas')
@section('modul', 'tingkat')
@section('ikon', 'fa-layer-group')
@section('isi')
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">MASTER DATA</span><h2>{{ $ubahTingkat ? 'Edit Tingkat Kelas' : 'Tambah Tingkat Kelas' }}</h2></div></div>
        <x-form-simpan :url="$ubahTingkat ? route('tingkat.update', $ubahTingkat->tingkat_kelas_id) : route('tingkat.store')" aksi="save_grade_level" :ubah="$ubahTingkat">
            <x-isian label="Tingkat kelas" name="nama_tingkat" :nilai="$ubahTingkat->nama_tingkat ?? ''" maxlength="30" placeholder="Contoh: 10, 11, 12" />
            <button class="button primary" type="submit">{{ $ubahTingkat ? 'Simpan perubahan' : 'Simpan tingkat' }}</button>
            @if($ubahTingkat)<a class="button outline cancel-button" href="{{ route('tingkat.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
        </x-form-simpan>
    </section>
    <section class="panel">
        <div class="panel-heading"><h2>Daftar Tingkat Kelas</h2></div>
        <x-tabel :kepala="['Tingkat kelas']" :aksi="true" :jumlah="$tingkat->count()">
            @foreach($tingkat as $t)
                <tr><td>Kelas {{ $t->nama_tingkat }}</td>
                    <x-aksi-baris :edit="route('tingkat.index', ['edit_tingkat' => $t->tingkat_kelas_id])" :hapus="route('tingkat.destroy', $t->tingkat_kelas_id)" aksi="delete_grade_level" pesan="Yakin ingin menghapus tingkat kelas ini?" :pesanEdit="'Ubah nama tingkat kelas ' . $t->nama_tingkat . '?'" /></tr>
            @endforeach
        </x-tabel>
    </section>
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">MASTER DATA</span><h2>{{ $ubahJurusan ? 'Edit Jurusan' : 'Tambah Jurusan' }}</h2></div></div>
        <x-form-simpan :url="$ubahJurusan ? route('jurusan.update', $ubahJurusan->jurusan_id) : route('jurusan.store')" aksi="save_major" :ubah="$ubahJurusan">
            <x-isian label="Nama jurusan" name="nama_jurusan" :nilai="$ubahJurusan->nama_jurusan ?? ''" maxlength="50" />
            <button class="button primary" type="submit">{{ $ubahJurusan ? 'Simpan perubahan' : 'Simpan jurusan' }}</button>
            @if($ubahJurusan)<a class="button outline cancel-button" href="{{ route('tingkat.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
        </x-form-simpan>
    </section>
    <section class="panel">
        <div class="panel-heading"><h2>Daftar Jurusan</h2></div>
        <x-tabel :kepala="['Nama jurusan']" :aksi="true" :jumlah="$jurusan->count()">
            @foreach($jurusan as $j)
                <tr><td>{{ $j->nama_jurusan }}</td>
                    <x-aksi-baris :edit="route('tingkat.index', ['edit_jurusan' => $j->jurusan_id])" :hapus="route('jurusan.destroy', $j->jurusan_id)" aksi="delete_major" pesan="Yakin ingin menghapus jurusan ini?" pesanEdit="Buka jurusan ini untuk diedit?" /></tr>
            @endforeach
        </x-tabel>
    </section>
@endsection
