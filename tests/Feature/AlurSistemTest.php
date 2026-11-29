<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TingkatKelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Menguji cabang penting pada flowchart: akun awal ada/tidak, login valid/tidak, hak akses per peran. */
class AlurSistemTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Admin
    {
        return Admin::create(['nama_admin' => 'Admin', 'username' => 'admin', 'password' => 'password-panjang-1']);
    }

    public function test_tanpa_akun_login_menampilkan_setup_admin_utama(): void
    {
        $this->get('/login')->assertOk()->assertSee('Buat Akun Admin Utama');
    }

    public function test_setup_admin_membuat_akun_dan_langsung_login(): void
    {
        $this->post('/setup-admin', ['nama_admin' => 'Kepala', 'username' => 'kepala', 'password' => 'rahasia-sekali'])
            ->assertRedirect(route('beranda'));

        $this->assertDatabaseHas('admin', ['username' => 'kepala']);
        $this->get('/beranda')->assertOk();
    }

    public function test_setup_admin_menolak_password_kurang_dari_10_karakter(): void
    {
        $this->post('/setup-admin', ['nama_admin' => 'Kepala', 'username' => 'kepala', 'password' => 'pendek'])
            ->assertSessionHasErrors('password');
        $this->assertDatabaseCount('admin', 0);
    }

    public function test_setup_terkunci_bila_akun_sudah_ada(): void
    {
        $this->admin();

        $this->post('/setup-admin', ['nama_admin' => 'X', 'username' => 'x', 'password' => 'rahasia-sekali'])
            ->assertRedirect(route('login'));
        $this->assertDatabaseMissing('admin', ['username' => 'x']);
    }

    public function test_pengguna_belum_login_diarahkan_ke_login(): void
    {
        $this->get('/beranda')->assertRedirect(route('login'));
        $this->get('/guru')->assertRedirect(route('login'));
    }

    public function test_login_gagal_dan_berhasil(): void
    {
        $this->admin();

        $this->from('/login')->post('/login', ['username' => 'admin', 'password' => 'salah'])
            ->assertRedirect('/login')->assertSessionHasErrors('login');

        $this->post('/login', ['username' => 'admin', 'password' => 'password-panjang-1'])
            ->assertRedirect(route('beranda'));
        $this->get('/beranda')->assertOk();
    }

    public function test_guru_login_dengan_nip_dan_memilih_peran_bila_lebih_dari_satu(): void
    {
        $tingkat = TingkatKelas::create(['nama_tingkat' => '12', 'urutan' => 1]);
        $guru = Guru::create(['nip' => '1985', 'nama_guru' => 'Bu Guru', 'username' => 'buguru', 'password' => 'password-panjang-1']);
        $guru->simpanPeran(['Guru Mapel']);
        Kelas::create(['nama_kelas' => '12 A', 'tingkat_kelas_id' => $tingkat->tingkat_kelas_id, 'wali_kelas_id' => $guru->guru_id]);

        $this->post('/login', ['username' => '1985', 'password' => 'password-panjang-1'])->assertRedirect(route('beranda'));
        $this->get('/beranda')->assertRedirect(route('peran.pilih'));

        $this->post('/peran', ['active_role' => 'Wali Kelas'])->assertRedirect(route('beranda'));
        $this->get('/beranda')->assertOk();
        $this->get('/prestasi')->assertOk();       // Wali Kelas boleh
        $this->get('/guru')->assertForbidden();    // bukan Admin Utama
    }

    public function test_siswa_login_dengan_nisn_dan_tidak_boleh_membuka_menu_lain(): void
    {
        Siswa::create(['nisn' => '0012345678', 'nama_siswa' => 'Murid', 'username' => 'murid', 'password' => 'password-panjang-1', 'jenis_kelamin' => 'L']);

        $this->post('/login', ['username' => '0012345678', 'password' => 'password-panjang-1'])->assertRedirect(route('beranda'));
        $this->get('/saya/nilai')->assertOk();
        $this->get('/presensi')->assertForbidden();
        $this->post('/guru', [])->assertForbidden();
    }

    public function test_admin_menambah_guru_dan_logout_menghapus_sesi(): void
    {
        $this->post('/login', ['username' => $this->admin()->username, 'password' => 'password-panjang-1']);

        $this->post('/guru', ['nip' => '777', 'nama_guru' => 'Pak Baru', 'username' => 'pakbaru', 'password' => 'password-panjang-1'])
            ->assertRedirect(route('guru.index'));
        $this->assertDatabaseHas('guru', ['nip' => '777']);
        $this->assertDatabaseHas('guru_peran', ['peran' => 'Guru Mapel']);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->get('/guru')->assertRedirect(route('login'));
    }

    public function test_jurusan_dan_kelas_admin_dapat_dikelola(): void
    {
        $this->post('/login', ['username' => $this->admin()->username, 'password' => 'password-panjang-1']);
        TingkatKelas::create(['nama_tingkat' => '10', 'urutan' => 1]);

        $this->post('/jurusan', ['nama_jurusan' => 'RPL'])->assertRedirect(route('tingkat.index'));
        $this->post('/kelas', [
            'nama_kelas' => '10 RPL 1',
            'tingkat_kelas_id' => TingkatKelas::first()->tingkat_kelas_id,
            'jurusan_id' => Jurusan::first()->jurusan_id,
        ])->assertRedirect(route('kelas.index'));
        $this->assertDatabaseHas('kelas', ['nama_kelas' => '10 RPL 1']);
        $this->get('/kelas')->assertOk()->assertSee('10 RPL 1');
    }
}
