<?php

namespace App\Support;

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\NilaiSiswa;
use App\Models\PelanggaranSiswa;
use App\Models\PresensiSiswa;
use App\Models\PrestasiMurid;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use LogicException;

/**
 * Pembatas data menurut peran aktif:
 *  - Guru Mapel dibatasi pada kelas dan hari jadwal tahun ajaran aktif.
 *  - Wali Kelas dibatasi pada kelas yang ditugaskan.
 *  - Guru Piket dibatasi pada absensi yang diajukan sendiri.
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

        if ($akun->adalah(Akun::WALI)) {
            return $query->whereHas('kelas', fn ($k) => $k->where('wali_kelas_id', $akun->id()));
        }

        return $akun->adalah(Akun::PIKET)
            ? $query
            : $query->whereIn('kelas_id', JadwalPelajaran::where('guru_id', $akun->id())->select('kelas_id'));
    }

    public static function siswaKelasWali(int $guruId): Builder
    {
        return Siswa::query()->orderBy('nama_siswa')
            ->whereHas('kelas', fn ($k) => $k->where('wali_kelas_id', $guruId));
    }

    public static function kelasPresensi(Akun $akun): Builder
    {
        $query = Kelas::query()->with(['tingkat', 'jurusan'])->orderBy('nama_kelas');

        if ($akun->adalah(Akun::WALI)) {
            return $query->where('wali_kelas_id', $akun->id());
        }

        return $akun->adalah(Akun::PIKET)
            ? $query
            : $query->whereIn('kelas_id', JadwalPelajaran::where('guru_id', $akun->id())->select('kelas_id'));
    }

    public static function presensi(Akun $akun): Builder
    {
        $query = PresensiSiswa::query()->with(['siswa', 'kelas', 'jadwal.mapel', 'jadwal.kelas', 'guruPiket']);
        if ($akun->adalah(Akun::PIKET)) {
            return $query->where('guru_piket_id', $akun->id());
        }

        if ($akun->adalah(Akun::MAPEL)) {
            $tahunAjaranId = TahunAjaran::aktif()->tahun_ajaran_id;
            $hariTanggal = match (DB::connection()->getDriverName()) {
                'mysql', 'mariadb' => 'WEEKDAY(presensi_siswa.tanggal)',
                'sqlite' => "((CAST(strftime('%w', presensi_siswa.tanggal) AS INTEGER) + 6) % 7)",
                'pgsql' => '(EXTRACT(ISODOW FROM presensi_siswa.tanggal)::INTEGER - 1)',
                'sqlsrv' => '((DATEPART(WEEKDAY, presensi_siswa.tanggal) + @@DATEFIRST - 2) % 7)',
                default => throw new LogicException('Database driver tidak didukung untuk pencocokan hari presensi.'),
            };

            return $query->where('status_persetujuan', 'Disetujui')
                ->whereExists(function ($jadwal) use ($akun, $tahunAjaranId, $hariTanggal) {
                    $jadwal->selectRaw('1')
                        ->from('jadwal_pelajaran as jadwal_mapel')
                        ->join('siswa as siswa_presensi', 'siswa_presensi.kelas_id', '=', 'jadwal_mapel.kelas_id')
                        ->whereColumn('siswa_presensi.siswa_id', 'presensi_siswa.siswa_id')
                        ->whereColumn('siswa_presensi.kelas_id', 'presensi_siswa.kelas_id')
                        ->where('jadwal_mapel.guru_id', $akun->id())
                        ->where('jadwal_mapel.tahun_ajaran_id', $tahunAjaranId)
                        ->whereRaw(
                            $hariTanggal.' = CASE jadwal_mapel.hari WHEN ? THEN 0 WHEN ? THEN 1 WHEN ? THEN 2 WHEN ? THEN 3 WHEN ? THEN 4 ELSE -1 END',
                            ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']
                        );
                });
        }

        $kelas = self::kelasPresensi($akun)->select('kelas_id');

        return $query->where(function (Builder $presensi) use ($akun, $kelas) {
            $presensi->whereIn('kelas_id', $kelas);

            if ($akun->adalah(Akun::WALI)) {
                $presensi->orWhereHas('jadwal.kelas', fn ($k) => $k->where('wali_kelas_id', $akun->id()));
            } else {
                $presensi->orWhereHas('jadwal', fn ($j) => $j->where('guru_id', $akun->id()));
            }
        });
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
