@extends('layouts.app')
@section('judul', 'Prestasi Siswa')
@section('modul', 'prestasi')
@section('ikon', 'fa-trophy')
@section('isi')
    <section class="panel">
        <div class="panel-heading"><h2>{{ $ubah ? 'Edit Prestasi Siswa' : 'Catat Prestasi Siswa' }}</h2></div>
        @if($siswa->isEmpty())
            <div class="empty-state">Belum ada siswa di kelas yang Anda walikan.</div>
        @else
            <x-form-simpan :url="$ubah ? route('prestasi.update', $ubah->prestasi_id) : route('prestasi.store')" aksi="save_achievement" :ubah="$ubah">
                <x-pilihan label="Siswa" name="siswa_id">
                    <option value="">Pilih siswa</option>
                    @foreach($siswa as $s)<option value="{{ $s->siswa_id }}" @selected(old('siswa_id', $ubah->siswa_id ?? null) == $s->siswa_id)>{{ $s->nama_siswa }}</option>@endforeach
                </x-pilihan>
                <x-isian label="Nama prestasi" name="nama_prestasi" :nilai="$ubah->nama_prestasi ?? ''" maxlength="150" />
                <x-pilihan label="Tingkat" name="tingkat">
                    @foreach(\App\Models\PrestasiMurid::TINGKAT as $t)<option value="{{ $t }}" @selected(old('tingkat', $ubah->tingkat ?? 'Sekolah') === $t)>{{ $t }}</option>@endforeach
                </x-pilihan>
                <x-isian label="Tanggal" name="tanggal" type="date" :nilai="$ubah->tanggal ?? now('Asia/Jakarta')->toDateString()" />
                <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan prestasi' }}</button>
                @if($ubah)<a class="button outline cancel-button" href="{{ route('prestasi.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
            </x-form-simpan>
        @endif
    </section>
    <section class="panel">
        <div class="panel-heading"><h2>Prestasi Kelas Saya</h2></div>
        <x-tabel :kepala="['Tanggal', 'Siswa', 'Prestasi', 'Tingkat']" :aksi="true" :jumlah="$riwayat->count()">
            @foreach($riwayat as $r)
                <tr><td>{{ $r->tanggal }}</td><td>{{ $r->siswa->nama_siswa }}</td><td>{{ $r->nama_prestasi }}</td><td>{{ $r->tingkat }}</td>
                    <x-aksi-baris :edit="route('prestasi.index', ['edit_prestasi' => $r->prestasi_id])" :hapus="route('prestasi.destroy', $r->prestasi_id)" aksi="delete_achievement" pesan="Yakin ingin menghapus prestasi siswa ini?" pesanEdit="Buka prestasi ini untuk diedit?" /></tr>
            @endforeach
        </x-tabel>
    </section>
@endsection
