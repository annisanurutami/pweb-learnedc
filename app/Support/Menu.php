<?php

namespace App\Support;

/** Menu sidebar menurut peran aktif. Setiap item: label, nama rute, pola rute aktif, ikon, kelas ikon. */
class Menu
{
    public static function untuk(string $peran): array
    {
        $beranda = static::item('Ringkasan', 'beranda', 'beranda', 'fa-house');

        return match ($peran) {
            Akun::ADMIN => [
                $beranda,
                static::item('Data Guru', 'guru.index', 'guru.*', 'fa-chalkboard-user'),
                static::item('Data Siswa', 'siswa.index', 'siswa.*', 'fa-user-graduate', 'icon-siswa'),
                static::item('Kelas', 'kelas.index', 'kelas.*', 'fa-users'),
                static::item('Mata Pelajaran', 'mapel.index', 'mapel.*', 'fa-book-open'),
                static::item('Tingkat Kelas', 'tingkat.index', 'tingkat.*|jurusan.*', 'fa-layer-group'),
                static::item('Jadwal KBM', 'jadwal.index', 'jadwal.*', 'fa-calendar-check', 'icon-jadwal'),
                static::item('Jadwal Piket', 'piket.index', 'piket.*|piket-guru.*', 'fa-clipboard-check'),
                static::item('Pengumuman', 'pengumuman.index', 'pengumuman.*', 'fa-bullhorn', 'icon-pengumuman'),
                static::item('Jenis Pelanggaran', 'jenis-pelanggaran.index', 'jenis-pelanggaran.*', 'fa-list-check'),
            ],
            Akun::MAPEL => [
                $beranda,
                static::item('Jadwal Mengajar', 'jadwal.index', 'jadwal.*', 'fa-calendar-check', 'icon-jadwal'),
                static::item('Presensi Siswa', 'presensi.index', 'presensi.*', 'fa-clipboard-user'),
                static::item('Input Nilai', 'nilai.index', 'nilai.*', 'fa-square-poll-vertical'),
                static::item('Jadwal Piket Guru', 'piket.index', 'piket.*', 'fa-clipboard-check'),
            ],
            Akun::PIKET => [
                $beranda,
                static::item('Jadwal Piket', 'piket.index', 'piket.*', 'fa-clipboard-check'),
                static::item('Input Piket Siswa Tidak Hadir', 'presensi.index', 'presensi.*', 'fa-clipboard-user'),
                static::item('Catatan Ketertiban', 'pelanggaran.index', 'pelanggaran.*', 'fa-triangle-exclamation'),
            ],
            Akun::WALI => [
                $beranda,
                static::item('Data Kelas', 'kelas.index', 'kelas.*', 'fa-users'),
                static::item('Presensi Siswa', 'presensi.index', 'presensi.*', 'fa-clipboard-user'),
                static::item('Input Nilai', 'nilai.index', 'nilai.*', 'fa-square-poll-vertical'),
                static::item('Piket Kelas', 'piket.index', 'piket.*|piket-kelas.*', 'fa-clipboard-check'),
                static::item('Prestasi Siswa', 'prestasi.index', 'prestasi.*', 'fa-trophy'),
                static::item('Catatan BK', 'pelanggaran.index', 'pelanggaran.*', 'fa-triangle-exclamation'),
            ],
            Akun::SISWA => [
                static::item('Dashboard Saya', 'beranda', 'beranda', 'fa-house'),
                static::item('Jadwal Pelajaran', 'saya.jadwal', 'saya.jadwal', 'fa-calendar-days', 'icon-jadwal'),
                static::item('Nilai Saya', 'saya.nilai', 'saya.nilai', 'fa-square-poll-vertical'),
                static::item('Presensi Saya', 'saya.presensi', 'saya.presensi', 'fa-clipboard-user'),
                static::item('Pengumuman', 'saya.pengumuman', 'saya.pengumuman', 'fa-bullhorn', 'icon-pengumuman'),
                static::item('Piket Kelas', 'saya.piket', 'saya.piket', 'fa-clipboard-check'),
                static::item('Prestasi Saya', 'saya.prestasi', 'saya.prestasi', 'fa-trophy'),
                static::item('Catatan BK', 'saya.bk', 'saya.bk', 'fa-triangle-exclamation'),
            ],
            default => [],
        };
    }

    private static function item(string $label, string $rute, string $pola, string $ikon, string $kelasIkon = 'icon-guru'): array
    {
        return compact('label', 'rute', 'pola', 'ikon', 'kelasIkon');
    }
}
