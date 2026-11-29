<?php

namespace App\Http\Controllers\Guru;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\NilaiSiswa;
use App\Models\Siswa;
use App\Support\Akun;
use App\Support\Cakupan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Nilai tugas, UTS, UAS per siswa per mata pelajaran per tahun ajaran. */
class NilaiController extends Controller
{
    use Notifikasi;

    public function index(Request $request, Akun $akun): View
    {
        $jadwal = Cakupan::jadwal($akun)->orderBy('kelas_id')->urutHari()->orderBy('jam_mulai')->get();
        $ubah = $request->integer('edit_nilai') ? Cakupan::nilai($akun)->with('siswa')->find($request->integer('edit_nilai')) : null;

        $jadwalUbah = $ubah ? $jadwal->first(fn ($j) => $j->kelas_id == $ubah->siswa->kelas_id
            && $j->mapel_id == $ubah->mapel_id && $j->tahun_ajaran_id == $ubah->tahun_ajaran_id)?->jadwal_id : null;

        return view('modul.nilai', [
            'ubah' => $ubah, 'jadwalUbah' => $jadwalUbah, 'jadwal' => $jadwal,
            'riwayat' => Cakupan::nilai($akun)->get()->sortBy(fn ($n) => [$n->siswa->nama_siswa ?? '', $n->mapel->nama_mapel ?? '']),
            'siswa' => Cakupan::siswa($akun)->get(),
        ]);
    }

    public function store(Request $request, Akun $akun): RedirectResponse
    {
        [$data, $jadwal] = $this->validasi($request, $akun);

        NilaiSiswa::updateOrCreate(
            ['siswa_id' => $data['siswa_id'], 'mapel_id' => $jadwal->mapel_id, 'tahun_ajaran_id' => $jadwal->tahun_ajaran_id],
            $this->angka($data)
        );

        return $this->sukses('nilai.index', 'Nilai tugas, UTS, dan UAS berhasil disimpan.', 'save_grade');
    }

    public function update(Request $request, Akun $akun, int $id): RedirectResponse
    {
        $nilai = Cakupan::nilai($akun)->find($id) ?? throw new GagalProses('Nilai ini bukan data yang Anda kelola.', 'save_grade');
        [$data, $jadwal] = $this->validasi($request, $akun);

        $ganda = NilaiSiswa::where('siswa_id', $data['siswa_id'])->where('mapel_id', $jadwal->mapel_id)
            ->where('tahun_ajaran_id', $jadwal->tahun_ajaran_id)->where('nilai_id', '<>', $id)->exists();
        if ($ganda) {
            throw new GagalProses('Nilai siswa untuk mata pelajaran dan tahun ajaran tersebut sudah ada.', 'save_grade');
        }

        $nilai->update($this->angka($data) + [
            'siswa_id' => $data['siswa_id'], 'mapel_id' => $jadwal->mapel_id, 'tahun_ajaran_id' => $jadwal->tahun_ajaran_id,
        ]);

        return $this->sukses('nilai.index', 'Nilai berhasil diperbarui.', 'save_grade');
    }

    public function destroy(Akun $akun, int $id): RedirectResponse
    {
        (Cakupan::nilai($akun)->find($id) ?? throw new GagalProses('Nilai ini bukan data yang Anda kelola.', 'delete_grade'))->delete();

        return $this->sukses('nilai.index', 'Nilai berhasil dihapus.', 'delete_grade');
    }

    private function angka(array $data): array
    {
        return ['nilai_tugas' => $data['nilai_tugas'], 'nilai_uts' => $data['nilai_uts'], 'nilai_uas' => $data['nilai_uas']];
    }

    private function validasi(Request $request, Akun $akun): array
    {
        $pesan = 'Setiap nilai harus berada pada rentang 0–100.';
        $data = $request->validate([
            'jadwal_id' => ['required', 'integer'],
            'siswa_id' => ['required', 'integer'],
            'nilai_tugas' => ['required', 'numeric', 'between:0,100'],
            'nilai_uts' => ['required', 'numeric', 'between:0,100'],
            'nilai_uas' => ['required', 'numeric', 'between:0,100'],
        ], [
            'nilai_tugas.required' => $pesan, 'nilai_tugas.numeric' => $pesan, 'nilai_tugas.between' => $pesan,
            'nilai_uts.required' => $pesan, 'nilai_uts.numeric' => $pesan, 'nilai_uts.between' => $pesan,
            'nilai_uas.required' => $pesan, 'nilai_uas.numeric' => $pesan, 'nilai_uas.between' => $pesan,
        ]);

        $jadwal = Cakupan::jadwal($akun)->find($data['jadwal_id']);
        if (! $jadwal || ! Siswa::where('siswa_id', $data['siswa_id'])->where('kelas_id', $jadwal->kelas_id)->exists()) {
            throw new GagalProses('Siswa tidak berada di kelas yang dapat Anda kelola pada jadwal tersebut.', 'save_grade');
        }

        return [$data, $jadwal];
    }
}
