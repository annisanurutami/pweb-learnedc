@extends('layouts.app')
@section('judul', 'Input Nilai')
@section('modul', 'nilai')
@section('ikon', 'fa-square-poll-vertical')
@section('isi')
    <section class="panel">
        <div class="panel-heading"><h2>{{ $ubah ? 'Edit Nilai Akademik' : 'Input Nilai Akademik' }}</h2></div>
        <x-form-simpan :url="$ubah ? route('nilai.update', $ubah->nilai_id) : route('nilai.store')" aksi="save_grade" :ubah="$ubah">
            <x-pilihan label="Kelas dan mata pelajaran" name="jadwal_id">
                <option value="">Pilih jadwal</option>
                @foreach($jadwal as $j)<option value="{{ $j->jadwal_id }}" @selected(old('jadwal_id', $jadwalUbah) == $j->jadwal_id)>{{ $j->label }}</option>@endforeach
            </x-pilihan>
            <x-pilihan label="Siswa" name="siswa_id">
                <option value="">Pilih siswa</option>
                @foreach($siswa as $s)<option value="{{ $s->siswa_id }}" @selected(old('siswa_id', $ubah->siswa_id ?? null) == $s->siswa_id)>{{ $s->nama_siswa }}</option>@endforeach
            </x-pilihan>
            <x-isian label="Nilai tugas" name="nilai_tugas" type="number" :nilai="$ubah->nilai_tugas ?? ''" min="0" max="100" step="0.01" />
            <x-isian label="Nilai UTS" name="nilai_uts" type="number" :nilai="$ubah->nilai_uts ?? ''" min="0" max="100" step="0.01" />
            <x-isian label="Nilai UAS" name="nilai_uas" type="number" :nilai="$ubah->nilai_uas ?? ''" min="0" max="100" step="0.01" />
            <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : 'Simpan nilai' }}</button>
            @if($ubah)<a class="button outline cancel-button" href="{{ route('nilai.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
        </x-form-simpan>
    </section>
    <section class="panel">
        <div class="panel-heading"><h2>Daftar Nilai</h2></div>
        <x-tabel :kepala="['Siswa', 'Mata pelajaran', 'Tugas', 'UTS', 'UAS']" :aksi="true" :jumlah="$riwayat->count()">
            @foreach($riwayat as $n)
                <tr><td>{{ $n->siswa->nama_siswa }}</td><td>{{ $n->mapel->nama_mapel }}</td><td>{{ $n->nilai_tugas }}</td><td>{{ $n->nilai_uts }}</td><td>{{ $n->nilai_uas }}</td>
                    <x-aksi-baris :edit="route('nilai.index', ['edit_nilai' => $n->nilai_id])" :hapus="route('nilai.destroy', $n->nilai_id)" aksi="delete_grade" pesan="Yakin ingin menghapus nilai siswa ini?" pesanEdit="Buka nilai ini untuk diedit?" /></tr>
            @endforeach
        </x-tabel>
    </section>
@endsection
