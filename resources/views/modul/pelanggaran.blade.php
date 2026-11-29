@extends('layouts.app')
@section('judul', $wali ? 'Catatan BK' : 'Catatan Ketertiban')
@section('modul', 'pelanggaran')
@section('ikon', 'fa-triangle-exclamation')
@section('isi')
    <section class="panel">
        <div class="panel-heading"><h2>{{ $ubah ? ($wali ? 'Edit Catatan BK Siswa' : 'Edit Catatan Ketertiban') : ($wali ? 'Catat Pelanggaran Siswa' : 'Catat Ketertiban & Poin BK') }}</h2></div>
        @if($siswa->isEmpty())
            <div class="empty-state">Belum ada siswa yang dapat dicatat.</div>
        @elseif($jenis->isEmpty())
            <div class="empty-state">Belum ada jenis pelanggaran. Hubungi Admin Utama untuk menambahkannya.</div>
        @else
            <x-form-simpan :url="$ubah ? route('pelanggaran.update', $ubah->pelanggaran_id) : route('pelanggaran.store')" aksi="save_violation" :ubah="$ubah">
                <x-pilihan label="Siswa" name="siswa_id">
                    <option value="">Pilih siswa</option>
                    @foreach($siswa as $s)<option value="{{ $s->siswa_id }}" @selected(old('siswa_id', $ubah->siswa_id ?? null) == $s->siswa_id)>{{ $s->nama_siswa }}</option>@endforeach
                </x-pilihan>
                <x-pilihan label="Jenis pelanggaran" name="jenis_pelanggaran_id">
                    <option value="">Pilih jenis pelanggaran</option>
                    @foreach($jenis as $j)<option value="{{ $j->jenis_pelanggaran_id }}" @selected(old('jenis_pelanggaran_id', $ubah->jenis_pelanggaran_id ?? null) == $j->jenis_pelanggaran_id)>{{ $j->label }}</option>@endforeach
                </x-pilihan>
                <x-isian label="Tanggal" name="tanggal" type="date" :nilai="$ubah->tanggal ?? now('Asia/Jakarta')->toDateString()" />
                <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan catatan' }}</button>
                @if($ubah)<a class="button outline cancel-button" href="{{ route('pelanggaran.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
            </x-form-simpan>
        @endif
    </section>
    <section class="panel">
        <div class="panel-heading"><h2>{{ $wali ? 'Catatan BK Kelas Saya' : 'Riwayat Catatan Saya' }}</h2></div>
        <x-tabel :kepala="['Tanggal', 'Siswa', 'Kelas', 'Pelanggaran', 'Poin']" :aksi="true" :jumlah="$riwayat->count()">
            @foreach($riwayat as $r)
                <tr><td>{{ $r->tanggal }}</td><td>{{ $r->siswa->nama_siswa }}</td><td>{{ $r->siswa->kelas->nama_kelas ?? '—' }}</td><td>{{ $r->nama_pelanggaran }}</td><td>{{ $r->poin }}</td>
                    <x-aksi-baris :edit="route('pelanggaran.index', ['edit_pelanggaran' => $r->pelanggaran_id])" :hapus="route('pelanggaran.destroy', $r->pelanggaran_id)" aksi="delete_violation" pesan="Yakin ingin menghapus catatan ini?" pesanEdit="Buka catatan ini untuk diedit?" /></tr>
            @endforeach
        </x-tabel>
    </section>
@endsection
