<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\PelanggaranSiswa;
use App\Models\PresensiSiswa;
use App\Models\Pengumuman;
use App\Models\PrestasiMurid;
use App\Models\Siswa;
use App\Support\Akun;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(Akun $akun): View
    {
        $peran = $akun->peranAktif();
        $pengumuman = Pengumuman::untukPeran($peran)->orderByDesc('tanggal_post')->limit(5)->get();

        if ($peran === Akun::SISWA) {
            $siswa = Siswa::with(['kelas.tingkat', 'tahunAjaran'])->findOrFail($akun->id());
            $presensiTotal = PresensiSiswa::where('siswa_id', $siswa->siswa_id)->count();
            $presensiHadir = PresensiSiswa::where('siswa_id', $siswa->siswa_id)->where('status', 'Hadir')->count();
            $poinBk = (int) PelanggaranSiswa::where('siswa_id', $siswa->siswa_id)->sum('poin');
            $prestasi = PrestasiMurid::where('siswa_id', $siswa->siswa_id)->count();

            return view('beranda.siswa', compact('siswa', 'presensiTotal', 'presensiHadir', 'poinBk', 'prestasi', 'pengumuman'));
        }

        $id = $akun->id();
        $metrik = [
            ['Siswa terdaftar', Siswa::count()],
            ['Guru terdaftar', Guru::count()],
            ['Kelas aktif', Kelas::count()],
            ['Pengumuman', Pengumuman::count()],
        ];

        if ($peran === Akun::MAPEL) {
            $metrik[0] = ['Jadwal mengajar', JadwalPelajaran::where('guru_id', $id)->count()];
            $metrik[1] = ['Presensi hari ini', PresensiSiswa::whereDate('tanggal', now('Asia/Jakarta')->toDateString())
                ->whereHas('jadwal', fn ($j) => $j->where('guru_id', $id))->count()];
        } elseif ($peran === Akun::PIKET) {
            $metrik[0] = ['Catatan pelanggaran', PelanggaranSiswa::where('guru_piket_id', $id)->count()];
            $metrik[1] = ['Poin tercatat', (int) PelanggaranSiswa::where('guru_piket_id', $id)->sum('poin')];
        } elseif ($peran === Akun::WALI) {
            $metrik[0] = ['Siswa di kelas', Siswa::whereHas('kelas', fn ($k) => $k->where('wali_kelas_id', $id))->count()];
            $metrik[1] = ['Prestasi tercatat', PrestasiMurid::whereHas('siswa.kelas', fn ($k) => $k->where('wali_kelas_id', $id))->count()];
        }

        return view('beranda.staf', compact('metrik', 'pengumuman'));
    }
}
