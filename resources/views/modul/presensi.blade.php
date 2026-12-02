@extends('layouts.app')
@section('judul', 'Presensi Siswa')
@section('modul', 'presensi')
@section('ikon', 'fa-clipboard-user')
@section('isi')
    @if($bolehInput)
        <section class="panel">
            <div class="panel-heading"><h2>{{ $ubah ? 'Edit Pengajuan Ketidakhadiran' : ($wali ? 'Input Absensi Siswa Tidak Hadir' : 'Input Piket Siswa Tidak Hadir') }}</h2></div>
            <x-form-simpan :url="$ubah ? route('presensi.update', $ubah->presensi_id) : route('presensi.store')" aksi="save_attendance" :ubah="$ubah">
                @unless($wali)
                    <x-pilihan label="Kelas" name="kelas_id" id="presensi-kelas">
                        <option value="">Pilih kelas</option>
                        @foreach($kelas as $k)<option value="{{ $k->kelas_id }}" @selected(old('kelas_id', $ubah->kelas_id ?? $ubah->jadwal->kelas_id ?? null) == $k->kelas_id)>{{ $k->label }}</option>@endforeach
                    </x-pilihan>
                @endunless
                <x-pilihan :label="$wali ? 'Nama Siswa' : 'Siswa'" name="siswa_id" id="presensi-siswa">
                    <option value="">Pilih siswa</option>
                    @foreach($siswa as $s)<option value="{{ $s->siswa_id }}" data-kelas-id="{{ $s->kelas_id }}" @selected(old('siswa_id', $ubah->siswa_id ?? null) == $s->siswa_id)>{{ $s->nama_siswa }}</option>@endforeach
                </x-pilihan>
                <x-isian label="Tanggal" name="tanggal" type="date" :nilai="$ubah->tanggal ?? now('Asia/Jakarta')->toDateString()" />
                <x-pilihan :label="$wali && ! $ubah ? 'Alasan ketidakhadiran' : 'Status'" name="status">
                    @foreach($ubah ? \App\Models\PresensiSiswa::STATUS : \App\Models\PresensiSiswa::STATUS_KETIDAKHADIRAN as $st)<option value="{{ $st }}" @selected(old('status', $ubah->status ?? 'Izin') === $st)>{{ $st }}</option>@endforeach
                </x-pilihan>
                <button class="button primary" type="submit">{{ $ubah ? 'Simpan perubahan' : ($wali ? 'Simpan absensi' : 'Kirim pengajuan') }}</button>
                @if($ubah)<a class="button outline cancel-button" href="{{ route('presensi.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
            </x-form-simpan>
        </section>
    @endif
    <section class="panel">
        <div class="panel-heading"><h2>{{ $wali ? 'Pengajuan dan Riwayat Presensi' : ($piket ? 'Pengajuan Ketidakhadiran Saya' : 'Riwayat Presensi') }}</h2></div>
        <x-tabel :kepala="['Tanggal', 'Kelas', 'Siswa', 'Keterangan', 'Status', 'Persetujuan']" :aksi="$bolehInput" :jumlah="$riwayat->count()">
            @foreach($riwayat as $r)
                <tr>
                    <td>{{ $r->tanggal }}</td>
                    <td>{{ $r->kelas->nama_kelas ?? $r->jadwal->kelas->nama_kelas ?? '—' }}</td>
                    <td>{{ $r->siswa->nama_siswa }}</td>
                    <td>{{ $r->jadwal->mapel->nama_mapel ?? '—' }}</td>
                    <td>{{ $r->status }}</td>
                    <td>{{ $r->status_persetujuan }}</td>
                    @if($bolehInput)
                        <x-aksi-baris
                            :edit="$piket && $r->status_persetujuan !== 'Menunggu' ? null : route('presensi.index', ['edit_presensi' => $r->presensi_id])"
                            :hapus="$piket && $r->status_persetujuan !== 'Menunggu' ? null : route('presensi.destroy', $r->presensi_id)"
                            aksi="delete_attendance"
                            pesan="Yakin ingin menghapus data presensi ini?"
                            pesanEdit="Buka presensi ini untuk diedit?"
                        >
                            @if($wali && $r->status_persetujuan === 'Menunggu')
                                <form method="post" action="{{ route('presensi.setujui', $r->presensi_id) }}">
                                    @csrf
                                    <button class="button primary" type="submit">Setujui</button>
                                </form>
                            @endif
                        </x-aksi-baris>
                    @endif
                </tr>
            @endforeach
        </x-tabel>
    </section>
    <script>
        (() => {
            const kelasPresensi = document.getElementById('presensi-kelas');
            const siswaPresensi = document.getElementById('presensi-siswa');

            if (kelasPresensi && siswaPresensi) {
                const filterSiswa = () => {
                    for (const option of siswaPresensi.options) {
                        if (!option.value) {
                            continue;
                        }

                        const cocok = option.dataset.kelasId === kelasPresensi.value;
                        option.hidden = !cocok;
                        option.disabled = !cocok;
                        if (!cocok && option.selected) {
                            siswaPresensi.value = '';
                        }
                    }
                };

                kelasPresensi.addEventListener('change', filterSiswa);
                filterSiswa();
            }
        })();
    </script>
@endsection
