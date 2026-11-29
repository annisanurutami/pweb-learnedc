<?php

namespace App\Http\Controllers\Guru;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\PresensiSiswa;
use App\Models\Siswa;
use App\Support\Akun;
use App\Support\Cakupan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Guru Mapel: presensi pada jadwal yang ia ajar. Wali Kelas: presensi pada kelas yang ia walikan. */
class PresensiController extends Controller
{
    use Notifikasi;

    public function index(Request $request, Akun $akun): View
    {
        $ubah = $request->integer('edit_presensi') ? Cakupan::presensi($akun)->find($request->integer('edit_presensi')) : null;

        return view('modul.presensi', [
            'ubah' => $ubah,
            'riwayat' => Cakupan::presensi($akun)->orderByDesc('tanggal')->orderByDesc('presensi_id')->limit(100)->get(),
            'jadwal' => Cakupan::jadwal($akun)->orderBy('kelas_id')->urutHari()->orderBy('jam_mulai')->get(),
            'siswa' => Cakupan::siswa($akun)->get(),
        ]);
    }

    public function store(Request $request, Akun $akun): RedirectResponse
    {
        $data = $this->validasi($request, $akun);

        // Satu presensi per siswa, jadwal, dan tanggal: simpan ulang berarti memperbarui status.
        PresensiSiswa::updateOrCreate(
            ['jadwal_id' => $data['jadwal_id'], 'siswa_id' => $data['siswa_id'], 'tanggal' => $data['tanggal']],
            ['status' => $data['status']]
        );

        return $this->sukses('presensi.index', 'Presensi berhasil disimpan.', 'save_attendance');
    }

    public function update(Request $request, Akun $akun, int $id): RedirectResponse
    {
        $presensi = Cakupan::presensi($akun)->find($id) ?? throw new GagalProses('Presensi ini bukan data yang Anda kelola.', 'save_attendance');
        $data = $this->validasi($request, $akun);

        $ganda = PresensiSiswa::where('jadwal_id', $data['jadwal_id'])->where('siswa_id', $data['siswa_id'])
            ->where('tanggal', $data['tanggal'])->where('presensi_id', '<>', $id)->exists();
        if ($ganda) {
            throw new GagalProses('Presensi untuk siswa, jadwal, dan tanggal tersebut sudah tercatat.', 'save_attendance');
        }
        $presensi->update($data);

        return $this->sukses('presensi.index', 'Presensi berhasil diperbarui.', 'save_attendance');
    }

    public function destroy(Akun $akun, int $id): RedirectResponse
    {
        (Cakupan::presensi($akun)->find($id) ?? throw new GagalProses('Presensi ini bukan data yang Anda kelola.', 'delete_attendance'))->delete();

        return $this->sukses('presensi.index', 'Presensi berhasil dihapus.', 'delete_attendance');
    }

    private function validasi(Request $request, Akun $akun): array
    {
        $data = $request->validate([
            'jadwal_id' => ['required', 'integer'],
            'siswa_id' => ['required', 'integer'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', 'in:' . implode(',', PresensiSiswa::STATUS)],
        ], [
            'tanggal.required' => 'Tanggal atau status presensi tidak valid.',
            'tanggal.date_format' => 'Tanggal atau status presensi tidak valid.',
            'status.required' => 'Tanggal atau status presensi tidak valid.',
            'status.in' => 'Tanggal atau status presensi tidak valid.',
        ]);

        $jadwal = Cakupan::jadwal($akun)->find($data['jadwal_id']);
        if (! $jadwal || ! Siswa::where('siswa_id', $data['siswa_id'])->where('kelas_id', $jadwal->kelas_id)->exists()) {
            throw new GagalProses('Siswa tidak berada di kelas yang dapat Anda kelola pada jadwal tersebut.', 'save_attendance');
        }

        return $data;
    }
}
