@extends('layouts.app')
@section('judul', $admin ? 'Jadwal Piket' : ($wali ? 'Piket Kelas' : 'Jadwal Piket'))
@section('modul', 'piket')
@section('ikon', 'fa-clipboard-check')
@section('isi')
    @if($admin)
        <section class="panel">
            <div class="panel-heading"><h2>{{ $ubahGuru ? 'Edit Jadwal Piket Guru' : 'Tambah Jadwal Piket Guru' }}</h2></div>
            <x-form-simpan :url="$ubahGuru ? route('piket-guru.update', $ubahGuru->piket_guru_id) : route('piket-guru.store')" aksi="save_teacher_duty" :ubah="$ubahGuru">
                <x-pilihan label="Guru" name="guru_id">
                    <option value="">Pilih guru</option>
                    @foreach($guru as $g)<option value="{{ $g->guru_id }}" @selected(old('guru_id', $ubahGuru->guru_id ?? null) == $g->guru_id)>{{ $g->nama_guru }}</option>@endforeach
                </x-pilihan>
                <x-pilihan label="Hari" name="hari">
                    <option value="">Pilih hari</option>
                    @foreach(\App\Models\JadwalPelajaran::HARI as $h)<option value="{{ $h }}" @selected(old('hari', $ubahGuru->hari ?? '') === $h)>{{ $h }}</option>@endforeach
                </x-pilihan>
                <x-isian label="Lokasi piket" name="lokasi_piket" :nilai="$ubahGuru->lokasi_piket ?? ''" :wajib="false" maxlength="50" />
                <button class="button primary" type="submit">{{ $ubahGuru ? 'Simpan perubahan' : 'Simpan jadwal' }}</button>
                @if($ubahGuru)<a class="button outline cancel-button" href="{{ route('piket.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
            </x-form-simpan>
        </section>
    @endif
    <section class="panel">
        <div class="panel-heading"><h2>Jadwal Piket Guru</h2></div>
        <x-tabel :kepala="['Guru', 'Hari', 'Lokasi']" :aksi="$admin" :jumlah="$piketGuru->count()">
            @foreach($piketGuru as $p)
                <tr><td>{{ $p->guru->nama_guru }}{{ $p->guru_id == $saya && ! $admin ? ' (saya)' : '' }}</td><td>{{ $p->hari }}</td><td>{{ $p->lokasi_piket ?: '—' }}</td>
                    @if($admin)<x-aksi-baris :edit="route('piket.index', ['edit_teacher_duty' => $p->piket_guru_id])" :hapus="route('piket-guru.destroy', $p->piket_guru_id)" aksi="delete_teacher_duty" pesan="Yakin ingin menghapus jadwal piket guru ini?" pesanEdit="Buka jadwal piket ini untuk diedit?" />@endif
                </tr>
            @endforeach
        </x-tabel>
    </section>
    @if($admin || $wali)
        <section class="panel">
            <div class="panel-heading"><h2>{{ $ubahKelas ? 'Edit Jadwal Piket Siswa' : 'Atur Jadwal Piket Siswa' }}</h2></div>
            @if($siswaKelas->isNotEmpty())
                <x-form-simpan :url="$ubahKelas ? route('piket-kelas.update', $ubahKelas->piket_murid_id) : route('piket-kelas.store')" aksi="save_class_duty" :ubah="$ubahKelas">
                    <x-pilihan label="Kelas" name="kelas_id" id="piket-kelas">
                        <option value="">Pilih kelas</option>
                        @foreach($kelasSiswa as $k)<option value="{{ $k->kelas_id }}" @selected(old('kelas_id', $ubahKelas->siswa->kelas_id ?? null) == $k->kelas_id)>{{ $k->label }}</option>@endforeach
                    </x-pilihan>
                    <x-pilihan label="Nama siswa" name="siswa_id" id="piket-siswa">
                        <option value="">Pilih siswa</option>
                        @foreach($siswaKelas as $s)<option value="{{ $s->siswa_id }}" data-kelas-id="{{ $s->kelas_id }}" @selected(old('siswa_id', $ubahKelas->siswa_id ?? null) == $s->siswa_id)>{{ $s->nama_siswa }}</option>@endforeach
                    </x-pilihan>
                    <x-pilihan label="Hari" name="hari">
                        <option value="">Pilih hari</option>
                        @foreach(\App\Models\JadwalPelajaran::HARI as $h)<option value="{{ $h }}" @selected(old('hari', $ubahKelas->hari ?? '') === $h)>{{ $h }}</option>@endforeach
                    </x-pilihan>
                    <button class="button primary" type="submit">{{ $ubahKelas ? 'Simpan perubahan' : 'Simpan piket' }}</button>
                    @if($ubahKelas)<a class="button outline cancel-button" href="{{ route('piket.index') }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Batal edit</a>@endif
                </x-form-simpan>
            @else
                <div class="empty-state">{{ $wali ? 'Belum ada siswa di kelas yang Anda walikan.' : 'Belum ada data kelas dan siswa.' }}</div>
            @endif
        </section>
        <section class="panel">
            <div class="panel-heading"><h2>{{ $admin ? 'Jadwal Piket Siswa' : 'Jadwal Piket Siswa di Kelas Saya' }}</h2></div>
            <x-tabel :kepala="['Kelas', 'Hari', 'Siswa']" :aksi="true" :jumlah="$piketKelas->count()">
                @foreach($piketKelas as $p)
                    <tr><td>{{ $p->siswa->kelas->nama_kelas ?? '—' }}</td><td>{{ $p->hari }}</td><td>{{ $p->siswa->nama_siswa }}</td>
                        <x-aksi-baris :edit="route('piket.index', ['edit_class_duty' => $p->piket_murid_id])" :hapus="route('piket-kelas.destroy', $p->piket_murid_id)" aksi="delete_class_duty" pesan="Yakin ingin menghapus jadwal piket siswa ini?" pesanEdit="Buka jadwal piket ini untuk diedit?" /></tr>
                @endforeach
            </x-tabel>
        </section>
        <script>
            (() => {
                const kelasPiket = document.getElementById('piket-kelas');
                const siswaPiket = document.getElementById('piket-siswa');

                if (kelasPiket && siswaPiket) {
                    const filterSiswa = (reset = false) => {
                        if (reset) {
                            siswaPiket.value = '';
                        }

                        for (const option of siswaPiket.options) {
                            if (!option.value) {
                                continue;
                            }

                            const cocok = option.dataset.kelasId === kelasPiket.value;
                            option.hidden = !cocok;
                            option.disabled = !cocok;
                            if (!cocok && option.selected) {
                                siswaPiket.value = '';
                            }
                        }
                    };

                    kelasPiket.addEventListener('change', () => filterSiswa(true));
                    filterSiswa();
                }
            })();
        </script>
    @endif
@endsection
