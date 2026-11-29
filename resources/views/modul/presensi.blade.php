@extends('layouts.app')
@section('judul', 'Presensi Siswa')
@section('modul', 'presensi')
@section('ikon', 'fa-clipboard-user')
@section('isi')
    <section class="panel">
        <div class="panel-heading"><h2>{{ $ubah ? 'Edit Presensi Harian' : 'Input Presensi Harian' }}</h2></div>
        <x-form-simpan :url="$ubah ? route('presensi.update', $ubah->presensi_id) : route('presensi.store')" aksi="save_attendance" :ubah="$ubah">
            <x-pilihan label="Jadwal / kelas" name="jadwal_id">
                <option value="">Pilih jadwal</option>
                @foreach($jadwal as $j)<option value="{{ $j->jadwal_id }}" @selected(old('jadwal_id', $ubah->jadwal_id ?? null) == $j->jadwal_id)>{{ $j->label }}</option>@endforeach
            </x-pilihan>
            <x-pilihan label="Siswa" name="siswa_id">
                <option value="">Pilih siswa</option>
                @foreach($siswa as $s)<option value="{{ $s->siswa_id }}" @selected(old('siswa_id', $ubah->siswa_id ?? null) == $s->siswa_id)>{{ $s->nama_siswa }}</option>@endforeach
            </x-pilihan>
            <x-isian label="Tanggal" name="tanggal" type="date" :nilai="$ubah->tanggal ?? now('Asia/Jakarta')->toDateString()" />
            <x-pilihan label="Status" name="status">
                @foreach(\App\Models\PresensiSiswa::STATUS as $st)<option value="{{ $st }}" @selected(old('status', $ubah->status ?? 'Hadir') === $st)>{{ $st }}</option>@endforeach
            </x-pilihan>
            <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan presensi' }}</button>
            @if($ubah)<a class="button outline cancel-button" href="{{ route('presensi.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
        </x-form-simpan>
    </section>
    <section class="panel">
        <div class="panel-heading"><h2>Riwayat Presensi</h2></div>
        <x-tabel :kepala="['Tanggal', 'Siswa', 'Mata pelajaran', 'Status']" :aksi="true" :jumlah="$riwayat->count()">
            @foreach($riwayat as $r)
                <tr><td>{{ $r->tanggal }}</td><td>{{ $r->siswa->nama_siswa }}</td><td>{{ $r->jadwal->mapel->nama_mapel ?? '—' }}</td><td>{{ $r->status }}</td>
                    <x-aksi-baris :edit="route('presensi.index', ['edit_presensi' => $r->presensi_id])" :hapus="route('presensi.destroy', $r->presensi_id)" aksi="delete_attendance" pesan="Yakin ingin menghapus data presensi ini?" pesanEdit="Buka presensi ini untuk diedit?" /></tr>
            @endforeach
        </x-tabel>
    </section>
@endsection
