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

/** Mapel melihat absensi disetujui sesuai kelas dan hari jadwal aktif; Piket mengajukan, Wali mengelola kelasnya. */
class PresensiController extends Controller
{
    use Notifikasi;

    public function index(Request $request, Akun $akun): View
    {
        $presensi = Cakupan::presensi($akun);
        if ($akun->adalah(Akun::PIKET)) {
            $presensi->where('status_persetujuan', 'Menunggu');
        }
        $ubah = $request->integer('edit_presensi') ? $presensi->find($request->integer('edit_presensi')) : null;

        return view('modul.presensi', [
            'ubah' => $ubah,
            'riwayat' => Cakupan::presensi($akun)->orderByDesc('tanggal')->orderByDesc('presensi_id')->limit(100)->get(),
            'kelas' => Cakupan::kelasPresensi($akun)->get(),
            'siswa' => Cakupan::siswa($akun)->get(),
            'wali' => $akun->adalah(Akun::WALI),
            'piket' => $akun->adalah(Akun::PIKET),
            'bolehInput' => $akun->adalah(Akun::WALI) || $akun->adalah(Akun::PIKET),
        ]);
    }

    public function store(Request $request, Akun $akun): RedirectResponse
    {
        $data = $this->validasi($request, $akun);

        if (PresensiSiswa::where('siswa_id', $data['siswa_id'])->where('tanggal', $data['tanggal'])->exists()) {
            throw new GagalProses('Pengajuan ketidakhadiran untuk siswa dan tanggal tersebut sudah tercatat.', 'save_attendance');
        }

        $menunggu = $akun->adalah(Akun::PIKET);
        PresensiSiswa::create([
            ...$data,
            'jadwal_id' => null,
            'status_persetujuan' => $menunggu ? 'Menunggu' : 'Disetujui',
            'guru_piket_id' => $menunggu ? $akun->id() : null,
        ]);

        return $this->sukses('presensi.index', 'Presensi berhasil disimpan.', 'save_attendance');
    }

    public function update(Request $request, Akun $akun, int $id): RedirectResponse
    {
        $presensiQuery = Cakupan::presensi($akun);
        if ($akun->adalah(Akun::PIKET)) {
            $presensiQuery->where('status_persetujuan', 'Menunggu');
        }
        $presensi = $presensiQuery->find($id) ?? throw new GagalProses('Presensi ini bukan data yang Anda kelola.', 'save_attendance');
        $data = $this->validasi($request, $akun, true);

        $ganda = PresensiSiswa::where('siswa_id', $data['siswa_id'])
            ->where('tanggal', $data['tanggal'])->where('presensi_id', '<>', $id)->exists();
        if ($ganda) {
            throw new GagalProses('Pengajuan ketidakhadiran untuk siswa dan tanggal tersebut sudah tercatat.', 'save_attendance');
        }
        $presensi->update([...$data, 'jadwal_id' => $presensi->jadwal_id]);

        return $this->sukses('presensi.index', 'Presensi berhasil diperbarui.', 'save_attendance');
    }

    public function setujui(Akun $akun, int $id): RedirectResponse
    {
        $presensi = Cakupan::presensi($akun)
            ->where('status_persetujuan', 'Menunggu')
            ->find($id) ?? throw new GagalProses('Pengajuan ini bukan milik kelas yang Anda walikan atau sudah diproses.', 'save_attendance');

        $presensi->update(['status_persetujuan' => 'Disetujui']);

        return $this->sukses('presensi.index', 'Pengajuan ketidakhadiran berhasil disetujui.', 'save_attendance');
    }

    public function destroy(Akun $akun, int $id): RedirectResponse
    {
        $presensi = Cakupan::presensi($akun);
        if ($akun->adalah(Akun::PIKET)) {
            $presensi->where('status_persetujuan', 'Menunggu');
        }
        ($presensi->find($id) ?? throw new GagalProses('Presensi ini bukan data yang Anda kelola.', 'delete_attendance'))->delete();

        return $this->sukses('presensi.index', 'Presensi berhasil dihapus.', 'delete_attendance');
    }

    private function validasi(Request $request, Akun $akun, bool $mengubah = false): array
    {
        $aturan = [
            'siswa_id' => ['required', 'integer'],
            'tanggal' => ['required', 'date_format:Y-m-d'],
            'status' => ['required', 'in:'.implode(',', $akun->adalah(Akun::PIKET) || ! $mengubah
                ? PresensiSiswa::STATUS_KETIDAKHADIRAN
                : PresensiSiswa::STATUS)],
        ];

        if (! $akun->adalah(Akun::WALI)) {
            $aturan['kelas_id'] = ['required', 'integer'];
        }

        $data = $request->validate($aturan, [
            'kelas_id.required' => 'Pilih kelas, siswa, tanggal, dan status ketidakhadiran yang valid.',
            'siswa_id.required' => 'Pilih kelas, siswa, tanggal, dan status ketidakhadiran yang valid.',
            'tanggal.required' => 'Tanggal atau status presensi tidak valid.',
            'tanggal.date_format' => 'Tanggal atau status presensi tidak valid.',
            'status.required' => 'Tanggal atau status presensi tidak valid.',
            'status.in' => 'Tanggal atau status presensi tidak valid.',
        ]);

        if ($akun->adalah(Akun::WALI)) {
            $siswa = Cakupan::siswa($akun)->find($data['siswa_id']);
            if (! $siswa) {
                throw new GagalProses('Siswa bukan data yang dapat Anda kelola.', 'save_attendance');
            }

            $data['kelas_id'] = $siswa->kelas_id;

            return $data;
        }

        if (! Cakupan::kelasPresensi($akun)->whereKey($data['kelas_id'])->exists()) {
            throw new GagalProses('Kelas bukan data yang dapat Anda kelola.', 'save_attendance');
        }

        if (! Siswa::where('siswa_id', $data['siswa_id'])->where('kelas_id', $data['kelas_id'])->exists()) {
            throw new GagalProses('Siswa tidak berada di kelas yang dipilih.', 'save_attendance');
        }

        return $data;
    }
}
