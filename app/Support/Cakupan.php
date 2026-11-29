<?php

namespace App\Support;

use App\Models\JadwalPelajaran;
use App\Models\NilaiSiswa;
use App\Models\PelanggaranSiswa;
use App\Models\PresensiSiswa;
use App\Models\PrestasiMurid;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Builder;

/**
 * Pembatas data menurut peran aktif:
 *  - Guru Mapel dibatasi pada jadwal dan kelas yang diajarnya.
 *  - Wali Kelas dibatasi pada kelas yang ditugaskan.
 */
class Cakupan
{
    public static function jadwal(Akun $akun): Builder
    {
        $query = JadwalPelajaran::query()->with(['kelas.tingkat', 'mapel', 'guru']);

        return $akun->adalah(Akun::WALI)
            ? $query->whereHas('kelas', fn ($k) => $k->where('wali_kelas_id', $akun->id()))
            : $query->where('guru_id', $akun->id());
    }

    public static function siswa(Akun $akun): Builder
    {
        $query = Siswa::query()->orderBy('nama_siswa');

        return $akun->adalah(Akun::WALI)
            ? $query->whereHas('kelas', fn ($k) => $k->where('wali_kelas_id', $akun->id()))
            : $query->whereIn('kelas_id', JadwalPelajaran::where('guru_id', $akun->id())->select('kelas_id'));
    }

    public static function siswaKelasWali(int $guruId): Builder
    {
        return Siswa::query()->orderBy('nama_siswa')
            ->whereHas('kelas', fn ($k) => $k->where('wali_kelas_id', $guruId));
    }

    public static function presensi(Akun $akun): Builder
    {
        $query = PresensiSiswa::query()->with(['siswa', 'jadwal.mapel']);

        return $akun->adalah(Akun::WALI)
            ? $query->whereHas('jadwal.kelas', fn ($k) => $k->where('wali_kelas_id', $akun->id()))
            : $query->whereHas('jadwal', fn ($j) => $j->where('guru_id', $akun->id()));
    }

    public static function nilai(Akun $akun): Builder
    {
        $query = NilaiSiswa::query()->with(['siswa', 'mapel']);

        if ($akun->adalah(Akun::WALI)) {
            return $query->whereHas('siswa.kelas', fn ($k) => $k->where('wali_kelas_id', $akun->id()));
        }

        $guruId = $akun->id();

        return $query->whereExists(function ($sub) use ($guruId) {
            $sub->selectRaw('1')->from('jadwal_pelajaran as j')
                ->join('siswa as s', 's.kelas_id', '=', 'j.kelas_id')
                ->where('j.guru_id', $guruId)
                ->whereColumn('j.mapel_id', 'nilai_siswa.mapel_id')
                ->whereColumn('j.tahun_ajaran_id', 'nilai_siswa.tahun_ajaran_id')
                ->whereColumn('s.siswa_id', 'nilai_siswa.siswa_id');
        });
    }

    /** Guru Piket: catatan yang ia buat sendiri. Wali Kelas: catatan seluruh siswa di kelasnya. */
    public static function pelanggaran(Akun $akun): Builder
    {
        $query = PelanggaranSiswa::query()->with(['siswa.kelas']);

        return $akun->adalah(Akun::WALI)
            ? $query->whereHas('siswa.kelas', fn ($k) => $k->where('wali_kelas_id', $akun->id()))
            : $query->where('guru_piket_id', $akun->id());
    }

    public static function prestasi(int $guruId): Builder
    {
        return PrestasiMurid::query()->with('siswa')
            ->whereHas('siswa.kelas', fn ($k) => $k->where('wali_kelas_id', $guruId));
    }
}
