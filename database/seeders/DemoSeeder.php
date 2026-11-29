<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data contoh yang diambil dari learnedc.sql proyek lama (ID dan hash password dipertahankan).
 *
 * Jalankan HANYA bila ingin data demo:  php artisan migrate:fresh --seed --seeder=DemoSeeder
 * Tanpa seeder ini, akses pertama ke aplikasi menampilkan formulir "Setup Admin Utama".
 * Password pada data ini adalah hash lama (plaintext tidak diketahui). Untuk akun uji gunakan AkunUjiSeeder.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tahun_ajaran')->insert([
            ['tahun_ajaran_id' => 15, 'tahun_ajaran' => '2026/2027', 'semester' => 'Ganjil', 'status_aktif' => 1],
            ['tahun_ajaran_id' => 16, 'tahun_ajaran' => '2025/2026', 'semester' => 'Ganjil', 'status_aktif' => 0],
            ['tahun_ajaran_id' => 17, 'tahun_ajaran' => '2024/2025', 'semester' => 'Ganjil', 'status_aktif' => 0],
        ]);

        DB::table('tingkat_kelas')->insert([
            ['tingkat_kelas_id' => 16, 'nama_tingkat' => '12', 'urutan' => 1],
        ]);

        DB::table('jurusan')->insert([
            ['jurusan_id' => 7, 'nama_jurusan' => 'Desain Komunikasi Visual'],
            ['jurusan_id' => 6, 'nama_jurusan' => 'Rekayasa Perangkat Lunak'],
            ['jurusan_id' => 8, 'nama_jurusan' => 'Teknik komputer & Jaringan'],
        ]);

        DB::table('admin')->insert([
            ['admin_id' => 2, 'nama_admin' => 'kelompok', 'username' => 'kelompok', 'password' => '$2y$12$gt9RQUOnWeJqdD0zlWbwb.abiX2tIhJ.wT8sMVfSiP33y/wg4h3Mi', 'email' => 'kelompok@gmail.com', 'foto_profil' => 'profiles/admin-2-21685b01f090.jpg'],
        ]);

        DB::table('guru')->insert([
            ['guru_id' => 37, 'nip' => '198504122010011004', 'nama_guru' => 'Gani Abilawa Cakra Buana', 'username' => 'Ganicakra', 'password' => '$2y$12$kVOKMkvW5jHAuGoAA.hun.AtRCDJpHVexV4QMFuXgZEVzJc7Cmg0K', 'email' => 'ganicakra@example.com', 'no_hp' => '0812-3456-7890'],
            ['guru_id' => 38, 'nip' => '199008232015032007', 'nama_guru' => 'Rio A.M. Gymnastiar', 'username' => 'Riogy', 'password' => '$2y$12$8b.KYUhz4GuKbEe4seKIVuZ42IaDFNJPPQfsCaVGabqwU04enAX5S', 'email' => 'riogy@example.com', 'no_hp' => '0857-9012-3456'],
            ['guru_id' => 39, 'nip' => '198811052014021002', 'nama_guru' => 'Raka Kurnia Adi Wiguna', 'username' => 'rakawigu', 'password' => '$2y$12$cxvV4H6MyuUFHn4dnxAg/O3KOx7zNJnzG/z57wi23kUcI4VAV/mQ.', 'email' => 'rakawigu@example.com', 'no_hp' => '0813-4567-8901'],
            ['guru_id' => 40, 'nip' => '199502192019032011', 'nama_guru' => 'Oki Dwi Hartanto, S.Ds', 'username' => 'okihar', 'password' => '$2y$12$xqBhKri37K6yngotuKA92ujeAtA.oYjW3AWtA2cdzBqdpU/tXl4WG', 'email' => 'okihar@example.com', 'no_hp' => '0878-1234-5678'],
            ['guru_id' => 41, 'nip' => '199207302018011005', 'nama_guru' => 'Egitia Setiawan', 'username' => 'egi', 'password' => '$2y$12$IQfvGkY9jHnQp7f4tnfs/uLfRRYopTprvJgbc6IHc6sveuMyCsgXS', 'email' => 'egi@example.com', 'no_hp' => '0821-8765-4321'],
            ['guru_id' => 42, 'nip' => '199812142022032009', 'nama_guru' => 'Purwanto', 'username' => 'pur', 'password' => '$2y$12$beonBX/999GHOojS8pIPx.yolWyZNsydvcEAFaWod91JMaFACbkge', 'email' => 'pur@example.com', 'no_hp' => '0896-5432-1098'],
        ]);

        DB::table('guru_peran')->insert([
            ['guru_id' => 37, 'peran' => 'Guru Mapel'],
            ['guru_id' => 38, 'peran' => 'Guru Mapel'],
            ['guru_id' => 39, 'peran' => 'Guru Mapel'],
            ['guru_id' => 40, 'peran' => 'Guru Mapel'],
            ['guru_id' => 41, 'peran' => 'Guru Mapel'],
            ['guru_id' => 42, 'peran' => 'Guru Mapel'],
        ]);

        DB::table('kelas')->insert([
            ['kelas_id' => 33, 'nama_kelas' => '12 rpl 1', 'tingkat_kelas_id' => 16, 'jurusan_id' => 6, 'wali_kelas_id' => 38],
            ['kelas_id' => 34, 'nama_kelas' => '12 tkj 1', 'tingkat_kelas_id' => 16, 'jurusan_id' => 8, 'wali_kelas_id' => 39],
            ['kelas_id' => 35, 'nama_kelas' => '12 rpl 2', 'tingkat_kelas_id' => 16, 'jurusan_id' => 6, 'wali_kelas_id' => 41],
            ['kelas_id' => 36, 'nama_kelas' => '12 tkj 2', 'tingkat_kelas_id' => 16, 'jurusan_id' => 8, 'wali_kelas_id' => 37],
            ['kelas_id' => 37, 'nama_kelas' => '12 dkv 1', 'tingkat_kelas_id' => 16, 'jurusan_id' => 7, 'wali_kelas_id' => 42],
            ['kelas_id' => 38, 'nama_kelas' => '12 dkv 2', 'tingkat_kelas_id' => 16, 'jurusan_id' => 7, 'wali_kelas_id' => 40],
        ]);

        DB::table('mata_pelajaran')->insert([
            ['mapel_id' => 7, 'kode_mapel' => 'MECA2C752', 'nama_mapel' => 'Sketsa dan Ilustrasi'],
            ['mapel_id' => 8, 'kode_mapel' => 'MBD101E87', 'nama_mapel' => 'Menerapkan Design Brief'],
            ['mapel_id' => 9, 'kode_mapel' => 'M0F906B06', 'nama_mapel' => 'Orientasi Dasar Pengembangan Perangkat Lunak dan Gim'],
            ['mapel_id' => 10, 'kode_mapel' => 'M51E8A099', 'nama_mapel' => 'Pemrograman Web'],
            ['mapel_id' => 11, 'kode_mapel' => 'M688F3D99', 'nama_mapel' => 'Teknologi Jaringan Kabel dan Nirkabel'],
            ['mapel_id' => 12, 'kode_mapel' => 'M496660AA', 'nama_mapel' => 'Administrasi Sistem Jaringan'],
        ]);

        DB::table('mapel_jurusan')->insert([
            ['mapel_id' => 9, 'jurusan_id' => 6],
            ['mapel_id' => 10, 'jurusan_id' => 6],
            ['mapel_id' => 7, 'jurusan_id' => 7],
            ['mapel_id' => 8, 'jurusan_id' => 7],
            ['mapel_id' => 11, 'jurusan_id' => 8],
            ['mapel_id' => 12, 'jurusan_id' => 8],
        ]);

        DB::table('mapel_tingkat_kelas')->insert([
            ['mapel_id' => 7, 'tingkat_kelas_id' => 16],
            ['mapel_id' => 8, 'tingkat_kelas_id' => 16],
            ['mapel_id' => 9, 'tingkat_kelas_id' => 16],
            ['mapel_id' => 10, 'tingkat_kelas_id' => 16],
            ['mapel_id' => 11, 'tingkat_kelas_id' => 16],
            ['mapel_id' => 12, 'tingkat_kelas_id' => 16],
        ]);

        DB::table('siswa')->insert([
            ['siswa_id' => 9, 'nisn' => '0081234567', 'nama_siswa' => 'Annisa Nur Utami', 'username' => 'runa', 'password' => '$2y$12$.lcR26aUgWz6XPbGp7ktj.F4Ry65wuIUCFg55HHg0x6zQxDvivxUO', 'jenis_kelamin' => 'P', 'kelas_id' => 33, 'tahun_ajaran_id' => 17],
            ['siswa_id' => 10, 'nisn' => '0079876543', 'nama_siswa' => 'Yodhy Pratama Rustam', 'username' => 'yota', 'password' => '$2y$12$q2OOVYqaMBWrY1KDYTtUVOSFU74jp596V4H2wZ6y/dq04Sv5Ft.QO', 'jenis_kelamin' => 'L', 'kelas_id' => 35, 'tahun_ajaran_id' => 17],
            ['siswa_id' => 11, 'nisn' => '0085544332', 'nama_siswa' => 'Felicia', 'username' => 'eli', 'password' => '$2y$12$eEbX..gxA/fk8lCUMUx2ruf4D8fUkDsCx0KmowaxTaJAjfHKNG7Ma', 'jenis_kelamin' => 'P', 'kelas_id' => 37, 'tahun_ajaran_id' => 17],
            ['siswa_id' => 12, 'nisn' => '0071122334', 'nama_siswa' => 'Christabele', 'username' => 'abel', 'password' => '$2y$12$xngEKGfs8goCfyXBjuRapOm1EkcvLKWWRFs4BemCZZdW2/lUiM9oi', 'jenis_kelamin' => 'P', 'kelas_id' => 38, 'tahun_ajaran_id' => 17],
            ['siswa_id' => 13, 'nisn' => '0089988776', 'nama_siswa' => 'tito', 'username' => 'tito', 'password' => '$2y$12$SRZgV2F/3neDnspNFpkcbuf5Pi/D633qnNxNa1JrkiWcrQo0K4ySa', 'jenis_kelamin' => 'L', 'kelas_id' => 34, 'tahun_ajaran_id' => 17],
            ['siswa_id' => 14, 'nisn' => '0073344556', 'nama_siswa' => 'steven', 'username' => 'steven', 'password' => '$2y$12$xhjXh/ligaorKU8UlSBBd.rgoNdWVN68Tczs1qwpqoquZpjD3YIde', 'jenis_kelamin' => 'L', 'kelas_id' => 36, 'tahun_ajaran_id' => 17],
            ['siswa_id' => 15, 'nisn' => '3099817497', 'nama_siswa' => 'naura', 'username' => 'nau', 'password' => '$2y$12$alU6oKqlHt5zHHmL.XXZt.K0VTWwjJzh3WeNTi.Sqw0X0PoAmcDAu', 'jenis_kelamin' => 'P', 'kelas_id' => 33, 'tahun_ajaran_id' => 17],
        ]);

        DB::table('jadwal_pelajaran')->insert([
            ['jadwal_id' => 2, 'kelas_id' => 37, 'mapel_id' => 8, 'guru_id' => 41, 'tahun_ajaran_id' => 15, 'hari' => 'Senin', 'jam_mulai' => '08:00:00', 'jam_selesai' => '09:00:00'],
            ['jadwal_id' => 3, 'kelas_id' => 37, 'mapel_id' => 7, 'guru_id' => 41, 'tahun_ajaran_id' => 15, 'hari' => 'Senin', 'jam_mulai' => '09:00:00', 'jam_selesai' => '09:30:00'],
            ['jadwal_id' => 4, 'kelas_id' => 38, 'mapel_id' => 8, 'guru_id' => 37, 'tahun_ajaran_id' => 15, 'hari' => 'Senin', 'jam_mulai' => '08:00:00', 'jam_selesai' => '09:00:00'],
            ['jadwal_id' => 5, 'kelas_id' => 38, 'mapel_id' => 7, 'guru_id' => 37, 'tahun_ajaran_id' => 15, 'hari' => 'Senin', 'jam_mulai' => '09:00:00', 'jam_selesai' => '09:30:00'],
            ['jadwal_id' => 6, 'kelas_id' => 33, 'mapel_id' => 9, 'guru_id' => 42, 'tahun_ajaran_id' => 15, 'hari' => 'Senin', 'jam_mulai' => '08:00:00', 'jam_selesai' => '09:00:00'],
            ['jadwal_id' => 7, 'kelas_id' => 33, 'mapel_id' => 10, 'guru_id' => 38, 'tahun_ajaran_id' => 15, 'hari' => 'Jumat', 'jam_mulai' => '07:00:00', 'jam_selesai' => '09:00:00'],
        ]);

        DB::table('jadwal_piket_guru')->insert([
            ['piket_guru_id' => 4, 'guru_id' => 41, 'hari' => 'Senin', 'lokasi_piket' => 'Gedung a'],
            ['piket_guru_id' => 5, 'guru_id' => 38, 'hari' => 'Selasa', 'lokasi_piket' => 'Gedung a'],
        ]);

        DB::table('jadwal_piket_murid')->insert([
            ['piket_murid_id' => 1, 'siswa_id' => 9, 'hari' => 'Senin'],
            ['piket_murid_id' => 2, 'siswa_id' => 15, 'hari' => 'Senin'],
        ]);

        DB::table('jenis_pelanggaran')->insert([
            ['jenis_pelanggaran_id' => 1, 'nama_pelanggaran' => 'terlambar', 'poin' => 2],
        ]);

        DB::table('pelanggaran_siswa')->insert([
            ['pelanggaran_id' => 1, 'siswa_id' => 9, 'guru_piket_id' => null, 'jenis_pelanggaran_id' => null, 'nama_pelanggaran' => 'pirang', 'poin' => 3, 'tanggal' => '2026-11-11'],
            ['pelanggaran_id' => 2, 'siswa_id' => 15, 'guru_piket_id' => null, 'jenis_pelanggaran_id' => null, 'nama_pelanggaran' => 'terlambat', 'poin' => 5, 'tanggal' => '2026-11-13'],
        ]);

        DB::table('pengumuman')->insert([
            ['pengumuman_id' => 3, 'judul' => 'hari guru', 'isi_pengumuman' => 'tanggal 25 november peringatan hari guru', 'audiens' => 'Semua', 'tanggal_post' => '2026-11-13 08:10:26', 'admin_id' => 2],
        ]);

        DB::table('presensi_siswa')->insert([
            ['presensi_id' => 2, 'jadwal_id' => 6, 'siswa_id' => 9, 'tanggal' => '2026-11-13', 'status' => 'Hadir'],
            ['presensi_id' => 3, 'jadwal_id' => 7, 'siswa_id' => 9, 'tanggal' => '2026-11-13', 'status' => 'Hadir'],
            ['presensi_id' => 4, 'jadwal_id' => 7, 'siswa_id' => 15, 'tanggal' => '2026-11-13', 'status' => 'Hadir'],
        ]);

        DB::table('prestasi_murid')->insert([
            ['prestasi_id' => 1, 'siswa_id' => 9, 'nama_prestasi' => 'lomba classmeet juara 1 membuat game', 'tingkat' => 'Sekolah', 'tanggal' => '2025-12-27'],
            ['prestasi_id' => 2, 'siswa_id' => 15, 'nama_prestasi' => 'lomba basket', 'tingkat' => 'Sekolah', 'tanggal' => '2026-11-13'],
        ]);

        DB::table('nilai_siswa')->insert([
            ['nilai_id' => 1, 'siswa_id' => 9, 'mapel_id' => 9, 'tahun_ajaran_id' => 15, 'nilai_tugas' => 98.0, 'nilai_uts' => 89.0, 'nilai_uas' => 88.0],
            ['nilai_id' => 2, 'siswa_id' => 9, 'mapel_id' => 10, 'tahun_ajaran_id' => 15, 'nilai_tugas' => 90.0, 'nilai_uts' => 87.0, 'nilai_uas' => 40.0],
            ['nilai_id' => 3, 'siswa_id' => 15, 'mapel_id' => 10, 'tahun_ajaran_id' => 15, 'nilai_tugas' => 90.0, 'nilai_uts' => 88.0, 'nilai_uas' => 89.0],
        ]);
    }
}
