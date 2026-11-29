<?php

namespace App\Http\Controllers\Guru;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\PrestasiMurid;
use App\Support\Akun;
use App\Support\Cakupan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Wali Kelas mencatat prestasi siswa di kelasnya. */
class PrestasiController extends Controller
{
    use Notifikasi;

    public function index(Request $request, Akun $akun): View
    {
        $id = $akun->id();

        return view('modul.prestasi', [
            'ubah' => $request->integer('edit_prestasi') ? Cakupan::prestasi($id)->find($request->integer('edit_prestasi')) : null,
            'riwayat' => Cakupan::prestasi($id)->orderByDesc('tanggal')->get(),
            'siswa' => Cakupan::siswaKelasWali($id)->get(),
        ]);
    }

    public function store(Request $request, Akun $akun): RedirectResponse
    {
        PrestasiMurid::create($this->validasi($request, $akun));

        return $this->sukses('prestasi.index', 'Prestasi siswa berhasil dicatat.', 'save_achievement');
    }

    public function update(Request $request, Akun $akun, int $id): RedirectResponse
    {
        $prestasi = Cakupan::prestasi($akun->id())->find($id) ?? throw new GagalProses('Prestasi ini bukan data kelas yang Anda walikan.', 'save_achievement');
        $prestasi->update($this->validasi($request, $akun));

        return $this->sukses('prestasi.index', 'Prestasi siswa berhasil diperbarui.', 'save_achievement');
    }

    public function destroy(Akun $akun, int $id): RedirectResponse
    {
        (Cakupan::prestasi($akun->id())->find($id) ?? throw new GagalProses('Prestasi ini bukan data kelas yang Anda walikan.', 'delete_achievement'))->delete();

        return $this->sukses('prestasi.index', 'Prestasi siswa berhasil dihapus.', 'delete_achievement');
    }

    private function validasi(Request $request, Akun $akun): array
    {
        $data = $request->validate([
            'siswa_id' => ['required', 'integer'],
            'nama_prestasi' => ['required', 'string', 'max:150'],
            'tingkat' => ['required', 'in:' . implode(',', PrestasiMurid::TINGKAT)],
            'tanggal' => ['required', 'date_format:Y-m-d'],
        ], [
            'siswa_id.required' => 'Siswa bukan anggota kelas yang Anda walikan.',
            'nama_prestasi.required' => 'Nama prestasi wajib diisi.',
            'tingkat.required' => 'Tingkat atau tanggal prestasi tidak valid.',
            'tingkat.in' => 'Tingkat atau tanggal prestasi tidak valid.',
            'tanggal.required' => 'Tingkat atau tanggal prestasi tidak valid.',
            'tanggal.date_format' => 'Tingkat atau tanggal prestasi tidak valid.',
        ]);

        if (! Cakupan::siswaKelasWali($akun->id())->whereKey($data['siswa_id'])->exists()) {
            throw new GagalProses('Siswa bukan anggota kelas yang Anda walikan.', 'save_achievement');
        }

        return $data;
    }
}
