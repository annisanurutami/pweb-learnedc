@extends('layouts.app')
@section('judul', 'Kelas')
@section('modul', 'kelas')
@section('ikon', 'fa-people-roof')
@section('isi')
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">MASTER DATA</span><h2>{{ $ubah ? 'Edit Data Kelas' : 'Tambah Kelas' }}</h2></div></div>
        <x-form-simpan :url="$ubah ? route('kelas.update', $ubah->kelas_id) : route('kelas.store')" aksi="save_class" :ubah="$ubah">
            <x-isian label="Nama kelas / rombongan" name="nama_kelas" :nilai="$ubah->nama_kelas ?? ''" maxlength="50" />
            <x-pilihan label="Tingkat kelas" name="tingkat_kelas_id">
                <option value="">Pilih tingkat</option>
                @foreach($tingkat as $t)<option value="{{ $t->tingkat_kelas_id }}" @selected(old('tingkat_kelas_id', $ubah->tingkat_kelas_id ?? null) == $t->tingkat_kelas_id)>{{ $t->nama_tingkat }}</option>@endforeach
            </x-pilihan>
            <x-pilihan label="Jurusan (opsional)" name="jurusan_id" :wajib="false">
                <option value="">Tanpa jurusan</option>
                @foreach($jurusan as $j)<option value="{{ $j->jurusan_id }}" @selected(old('jurusan_id', $ubah->jurusan_id ?? null) == $j->jurusan_id)>{{ $j->nama_jurusan }}</option>@endforeach
            </x-pilihan>
            <x-pilihan label="Wali kelas (opsional)" name="wali_kelas_id" :wajib="false">
                <option value="">Belum ditentukan</option>
                @foreach($guru as $g)<option value="{{ $g->guru_id }}" @selected(old('wali_kelas_id', $ubah->wali_kelas_id ?? null) == $g->guru_id)>{{ $g->nama_guru }}</option>@endforeach
            </x-pilihan>
            <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan kelas' }}</button>
            @if($ubah)<a class="button outline cancel-button" href="{{ route('kelas.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
        </x-form-simpan>
        @if($tingkat->isEmpty())
            <p class="form-note">Belum ada tingkat kelas. Tambahkan terlebih dahulu di <a href="{{ route('tingkat.index') }}">menu Tingkat Kelas</a>.</p>
        @else
            <p class="form-note">Rombongan yang disimpan akan tersedia saat mendaftarkan siswa dan membuat jadwal. Guru yang ditugaskan sebagai wali kelas otomatis mendapat peran Wali Kelas.</p>
        @endif
    </section>
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">DATA AKADEMIK</span><h2>Daftar Kelas</h2></div></div>
        <x-tabel :kepala="['Nama kelas', 'Tingkat', 'Jurusan', 'Wali kelas']" :aksi="true" :jumlah="$daftar->count()">
            @foreach($daftar as $k)
                <tr>
                    <td>{{ $k->nama_kelas }}</td><td>{{ $k->tingkat->nama_tingkat ?? '—' }}</td><td>{{ $k->jurusan->nama_jurusan ?? '—' }}</td><td>{{ $k->wali->nama_guru ?? 'Belum ditentukan' }}</td>
                    <x-aksi-baris :edit="route('kelas.index', ['edit_kelas' => $k->kelas_id])" :hapus="route('kelas.destroy', $k->kelas_id)" aksi="delete_class" pesan="Yakin ingin menghapus kelas ini?" pesanEdit="Buka data untuk mengedit kelas ini?" />
                </tr>
            @endforeach
        </x-tabel>
    </section>
@endsection
