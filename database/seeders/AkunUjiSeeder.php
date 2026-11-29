<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\JadwalPiketGuru;
use App\Models\JadwalPiketMurid;
use App\Models\JenisPelanggaran;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\NilaiSiswa;
use App\Models\PelanggaranSiswa;
use App\Models\Pengumuman;
use App\Models\PresensiSiswa;
use App\Models\PrestasiMurid;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use Illuminate\Database\Seeder;

/**
 * Akun dummy untuk uji coba. Semua password: Password123!
 *
 *   php artisan migrate:fresh --seed --seeder=AkunUjiSeeder
 *
 * JANGAN dipakai di server produksi.
 */
class AkunUjiSeeder extends Seeder
{
    private const PASSWORD = 'Password123!';

    public function run(): void
    {
        if (Admin::where('username', 'admin')->exists()) {
            $this->command?->warn('Akun uji sudah ada, seeder dilewati.');

            return;
        }

        $ta = TahunAjaran::aktif();
        $tingkat = TingkatKelas::create(['nama_tingkat' => '12', 'urutan' => 1]);
        $jurusan = Jurusan::create(['nama_jurusan' => 'Rekayasa Perangkat Lunak']);

        Admin::create(['nama_admin' => 'Admin Uji', 'username' => 'admin', 'email' => 'admin@contoh.test', 'password' => self::PASSWORD]);

        $mapel = $this->guru('198001010001', 'Budi Guru Mapel', 'guru.mapel', ['Guru Mapel']);
        $piket = $this->guru('198001010002', 'Sari Guru Piket', 'guru.piket', ['Guru Piket']);
        $wali = $this->guru('198001010003', 'Dewi Wali Kelas', 'wali.kelas', ['Guru Mapel']); // + Wali Kelas => 2 peran

        $kelas = Kelas::create([
            'nama_kelas' => '12 RPL 1', 'tingkat_kelas_id' => $tingkat->tingkat_kelas_id,
            'jurusan_id' => $jurusan->jurusan_id, 'wali_kelas_id' => $wali->guru_id,
        ]);

        $pelajaran = MataPelajaran::create(['kode_mapel' => 'MUJI0001', 'nama_mapel' => 'Pemrograman Web']);
        $pelajaran->tingkat()->sync([$tingkat->tingkat_kelas_id]);
        $pelajaran->jurusan()->sync([$jurusan->jurusan_id]);

        $siswa1 = $this->siswa('0012345678', 'Andi Siswa', 'siswa1', 'L', $kelas, $ta);
        $siswa2 = $this->siswa('0012345679', 'Rina Siswa', 'siswa2', 'P', $kelas, $ta);

        $jadwal = JadwalPelajaran::create([
            'kelas_id' => $kelas->kelas_id, 'mapel_id' => $pelajaran->mapel_id, 'guru_id' => $mapel->guru_id,
            'tahun_ajaran_id' => $ta->tahun_ajaran_id, 'hari' => 'Senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30',
        ]);
        JadwalPelajaran::create([
            'kelas_id' => $kelas->kelas_id, 'mapel_id' => $pelajaran->mapel_id, 'guru_id' => $mapel->guru_id,
            'tahun_ajaran_id' => $ta->tahun_ajaran_id, 'hari' => 'Rabu', 'jam_mulai' => '09:00', 'jam_selesai' => '10:30',
        ]);

        JadwalPiketGuru::create(['guru_id' => $piket->guru_id, 'hari' => 'Senin', 'lokasi_piket' => 'Gerbang utama']);
        JadwalPiketGuru::create(['guru_id' => $mapel->guru_id, 'hari' => 'Kamis', 'lokasi_piket' => 'Ruang guru']);
        JadwalPiketMurid::create(['siswa_id' => $siswa1->siswa_id, 'hari' => 'Selasa']);

        $terlambat = JenisPelanggaran::create(['nama_pelanggaran' => 'Terlambat masuk kelas', 'poin' => 5]);
        JenisPelanggaran::create(['nama_pelanggaran' => 'Tidak memakai seragam lengkap', 'poin' => 10]);
        PelanggaranSiswa::create([
            'siswa_id' => $siswa1->siswa_id, 'guru_piket_id' => $piket->guru_id, 'jenis_pelanggaran_id' => $terlambat->jenis_pelanggaran_id,
            'nama_pelanggaran' => $terlambat->nama_pelanggaran, 'poin' => $terlambat->poin, 'tanggal' => now('Asia/Jakarta')->toDateString(),
        ]);

        PresensiSiswa::create(['jadwal_id' => $jadwal->jadwal_id, 'siswa_id' => $siswa1->siswa_id, 'tanggal' => now('Asia/Jakarta')->toDateString(), 'status' => 'Hadir']);
        PresensiSiswa::create(['jadwal_id' => $jadwal->jadwal_id, 'siswa_id' => $siswa2->siswa_id, 'tanggal' => now('Asia/Jakarta')->toDateString(), 'status' => 'Izin']);
        NilaiSiswa::create([
            'siswa_id' => $siswa1->siswa_id, 'mapel_id' => $pelajaran->mapel_id, 'tahun_ajaran_id' => $ta->tahun_ajaran_id,
            'nilai_tugas' => 85, 'nilai_uts' => 80, 'nilai_uas' => 90,
        ]);
        PrestasiMurid::create(['siswa_id' => $siswa2->siswa_id, 'nama_prestasi' => 'Juara 1 Lomba Web Design', 'tingkat' => 'Kota', 'tanggal' => now('Asia/Jakarta')->toDateString()]);

        $admin = Admin::first();
        Pengumuman::create(['judul' => 'Selamat datang di Learn\'s EDC', 'isi_pengumuman' => 'Pengumuman untuk semua warga sekolah (uji coba).', 'audiens' => 'Semua', 'admin_id' => $admin->admin_id, 'tanggal_post' => now()]);
        Pengumuman::create(['judul' => 'Rapat guru', 'isi_pengumuman' => 'Pengumuman khusus guru; tidak tampil untuk siswa.', 'audiens' => 'Guru', 'admin_id' => $admin->admin_id, 'tanggal_post' => now()]);
    }

    private function guru(string $nip, string $nama, string $username, array $peran): Guru
    {
        $guru = Guru::create(['nip' => $nip, 'nama_guru' => $nama, 'username' => $username, 'password' => self::PASSWORD, 'email' => $username . '@contoh.test']);
        $guru->simpanPeran($peran);

        return $guru;
    }

    private function siswa(string $nisn, string $nama, string $username, string $jk, Kelas $kelas, TahunAjaran $ta): Siswa
    {
        return Siswa::create([
            'nisn' => $nisn, 'nama_siswa' => $nama, 'username' => $username, 'password' => self::PASSWORD,
            'jenis_kelamin' => $jk, 'kelas_id' => $kelas->kelas_id, 'tahun_ajaran_id' => $ta->tahun_ajaran_id,
        ]);
    }
}
