<?php

namespace App\Http\Controllers\Guru;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\JadwalPiketMurid;
use App\Support\Akun;
use App\Support\Cakupan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Wali Kelas mengatur jadwal piket siswa di kelas yang ia walikan. */
class PiketKelasController extends Controller
{
    use Notifikasi;

    public function store(Request $request, Akun $akun): RedirectResponse
    {
        $data = $this->validasi($request, $akun);
        JadwalPiketMurid::create($data);

        return $this->sukses('piket.index', 'Jadwal piket kelas berhasil disimpan.', 'save_class_duty');
    }

    public function update(Request $request, Akun $akun, int $id): RedirectResponse
    {
        $piket = $this->milikKelas($akun, $id, 'save_class_duty');
        $piket->update($this->validasi($request, $akun, $id));

        return $this->sukses('piket.index', 'Jadwal piket kelas berhasil diperbarui.', 'save_class_duty');
    }

    public function destroy(Akun $akun, int $id): RedirectResponse
    {
        $this->milikKelas($akun, $id, 'delete_class_duty')->delete();

        return $this->sukses('piket.index', 'Jadwal piket kelas berhasil dihapus.', 'delete_class_duty');
    }

    private function milikKelas(Akun $akun, int $id, string $aksi): JadwalPiketMurid
    {
        return JadwalPiketMurid::whereHas('siswa.kelas', fn ($k) => $k->where('wali_kelas_id', $akun->id()))->find($id)
            ?? throw new GagalProses('Jadwal piket bukan milik kelas yang Anda walikan.', $aksi);
    }

    private function validasi(Request $request, Akun $akun, ?int $id = null): array
    {
        $data = $request->validate([
            'siswa_id' => ['required', 'integer'],
            'hari' => ['required', 'in:' . implode(',', JadwalPelajaran::HARI)],
        ], [
            'siswa_id.required' => 'Pilih siswa dan hari piket yang valid.',
            'hari.required' => 'Pilih siswa dan hari piket yang valid.',
            'hari.in' => 'Pilih siswa dan hari piket yang valid.',
        ]);

        if (! Cakupan::siswaKelasWali($akun->id())->whereKey($data['siswa_id'])->exists()) {
            throw new GagalProses('Siswa bukan anggota kelas yang Anda walikan.', 'save_class_duty');
        }
        $ganda = JadwalPiketMurid::where('siswa_id', $data['siswa_id'])->where('hari', $data['hari']);
        if ($id) {
            $ganda->where('piket_murid_id', '<>', $id);
        }
        if ($ganda->exists()) {
            throw new GagalProses('Siswa sudah memiliki jadwal piket pada hari tersebut.', 'save_class_duty');
        }

        return $data;
    }
}
