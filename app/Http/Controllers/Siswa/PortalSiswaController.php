<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\JadwalPiketMurid;
use App\Models\NilaiSiswa;
use App\Models\PelanggaranSiswa;
use App\Models\Pengumuman;
use App\Models\PresensiSiswa;
use App\Models\PrestasiMurid;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Support\Akun;
use Illuminate\View\View;

/** Portal siswa: hanya membaca data miliknya; tidak ada perubahan data akademik. */
class PortalSiswaController extends Controller
{
    public function __construct(private Akun $akun)
    {
    }

    public function jadwal(): View
    {
        $siswa = Siswa::findOrFail($this->akun->id());
        $jadwal = $siswa->kelas_id
            ? JadwalPelajaran::with(['mapel', 'guru'])->where('kelas_id', $siswa->kelas_id)
                ->where('tahun_ajaran_id', TahunAjaran::aktif()->tahun_ajaran_id)->urutHari()->orderBy('jam_mulai')->get()
            : collect();

        return view('modul.saya', ['halaman' => 'jadwal', 'judul' => 'Jadwal Pelajaran Saya', 'baris' => $jadwal]);
    }

    public function nilai(): View
    {
        $baris = NilaiSiswa::with('mapel')->where('siswa_id', $this->akun->id())->get()->sortBy('mapel.nama_mapel');

        return view('modul.saya', ['halaman' => 'nilai', 'judul' => 'Rekap Nilai', 'baris' => $baris]);
    }

    public function presensi(): View
    {
        $baris = PresensiSiswa::with(['kelas', 'jadwal.mapel'])->where('siswa_id', $this->akun->id())->orderByDesc('tanggal')->get();

        return view('modul.saya', ['halaman' => 'presensi', 'judul' => 'Riwayat Presensi', 'baris' => $baris]);
    }

    public function pengumuman(): View
    {
        $baris = Pengumuman::untukPeran(Akun::SISWA)->orderByDesc('tanggal_post')->get();

        return view('modul.saya', ['halaman' => 'pengumuman', 'judul' => 'Pengumuman Sekolah', 'baris' => $baris]);
    }

    public function piket(): View
    {
        $siswa = Siswa::findOrFail($this->akun->id());
        $saya = JadwalPiketMurid::where('siswa_id', $siswa->siswa_id)->urutHari()->get();
        $kelas = $siswa->kelas_id
            ? JadwalPiketMurid::with('siswa')->whereHas('siswa', fn ($s) => $s->where('kelas_id', $siswa->kelas_id))->urutHari()->get()
            : collect();

        return view('modul.saya', ['halaman' => 'piket', 'judul' => 'Jadwal Piket', 'baris' => $saya, 'kelas' => $kelas]);
    }

    public function prestasi(): View
    {
        $baris = PrestasiMurid::where('siswa_id', $this->akun->id())->orderByDesc('tanggal')->get();

        return view('modul.saya', ['halaman' => 'prestasi', 'judul' => 'Prestasi Saya', 'baris' => $baris]);
    }

    public function bk(): View
    {
        $baris = PelanggaranSiswa::where('siswa_id', $this->akun->id())->orderByDesc('tanggal')->get();

        return view('modul.saya', ['halaman' => 'bk', 'judul' => 'Catatan BK', 'baris' => $baris]);
    }
}
