<?php

namespace App\Http\Controllers\Guru;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\JenisPelanggaran;
use App\Models\PelanggaranSiswa;
use App\Models\Siswa;
use App\Support\Akun;
use App\Support\Cakupan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Guru Piket: catatan pelanggaran/ketertiban yang ia buat sendiri.
 * Wali Kelas: catatan BK seluruh siswa di kelasnya.
 */
class PelanggaranController extends Controller
{
    use Notifikasi;

    public function index(Request $request, Akun $akun): View
    {
        $wali = $akun->adalah(Akun::WALI);

        return view('modul.pelanggaran', [
            'wali' => $wali,
            'ubah' => $request->integer('edit_pelanggaran') ? Cakupan::pelanggaran($akun)->find($request->integer('edit_pelanggaran')) : null,
            'riwayat' => Cakupan::pelanggaran($akun)->orderByDesc('tanggal')->orderByDesc('pelanggaran_id')->get(),
            'jenis' => JenisPelanggaran::orderBy('nama_pelanggaran')->get(),
            'siswa' => $wali ? Cakupan::siswaKelasWali($akun->id())->get() : Siswa::orderBy('nama_siswa')->get(),
        ]);
    }

    public function store(Request $request, Akun $akun): RedirectResponse
    {
        [$data, $jenis] = $this->validasi($request, $akun);

        PelanggaranSiswa::create([
            'siswa_id' => $data['siswa_id'],
            'guru_piket_id' => $akun->adalah(Akun::PIKET) ? $akun->id() : null,
            'jenis_pelanggaran_id' => $jenis->jenis_pelanggaran_id,
            'nama_pelanggaran' => $jenis->nama_pelanggaran,
            'poin' => $jenis->poin,
            'tanggal' => $data['tanggal'],
        ]);

        return $this->sukses('pelanggaran.index', 'Pelanggaran dan poin BK berhasil dicatat.', 'save_violation');
    }

    public function update(Request $request, Akun $akun, int $id): RedirectResponse
    {
        $catatan = Cakupan::pelanggaran($akun)->find($id) ?? throw new GagalProses('Catatan ini bukan data yang Anda kelola.', 'save_violation');
        [$data, $jenis] = $this->validasi($request, $akun);

        $catatan->update([
            'siswa_id' => $data['siswa_id'],
            'jenis_pelanggaran_id' => $jenis->jenis_pelanggaran_id,
            'nama_pelanggaran' => $jenis->nama_pelanggaran,
            'poin' => $jenis->poin,
            'tanggal' => $data['tanggal'],
        ]);

        return $this->sukses('pelanggaran.index', 'Catatan pelanggaran berhasil diperbarui.', 'save_violation');
    }

    public function destroy(Akun $akun, int $id): RedirectResponse
    {
        (Cakupan::pelanggaran($akun)->find($id) ?? throw new GagalProses('Catatan ini bukan data yang Anda kelola.', 'delete_violation'))->delete();

        return $this->sukses('pelanggaran.index', 'Catatan pelanggaran berhasil dihapus.', 'delete_violation');
    }

    private function validasi(Request $request, Akun $akun): array
    {
        $pesan = 'Siswa, jenis pelanggaran, atau tanggal tidak valid.';
        $data = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,siswa_id'],
            'jenis_pelanggaran_id' => ['required', 'exists:jenis_pelanggaran,jenis_pelanggaran_id'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
        ], [
            'siswa_id.required' => $pesan, 'siswa_id.exists' => $pesan,
            'jenis_pelanggaran_id.required' => $pesan, 'jenis_pelanggaran_id.exists' => $pesan,
            'tanggal.required' => $pesan, 'tanggal.date_format' => $pesan,
        ]);

        if ($akun->adalah(Akun::WALI) && ! Cakupan::siswaKelasWali($akun->id())->whereKey($data['siswa_id'])->exists()) {
            throw new GagalProses('Siswa bukan anggota kelas yang Anda walikan.', 'save_violation');
        }

        return [$data, JenisPelanggaran::findOrFail($data['jenis_pelanggaran_id'])];
    }
}
