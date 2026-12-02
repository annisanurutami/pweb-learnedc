<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use App\Support\Akun;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataGuruTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_data_has_no_manual_teaching_or_duty_role_fields(): void
    {
        $admin = Admin::create(['nama_admin' => 'Admin', 'username' => 'admin', 'password' => 'password-panjang-1']);
        $this->actingAs($admin, 'admin');

        $this->get(route('guru.index'))
            ->assertOk()
            ->assertSee('Total Guru')
            ->assertDontSee('Peran guru')
            ->assertDontSee('Guru Mapel')
            ->assertDontSee('Guru Piket');
    }

    public function test_teacher_roles_are_derived_from_lesson_and_duty_assignments(): void
    {
        $admin = Admin::create(['nama_admin' => 'Admin', 'username' => 'admin', 'password' => 'password-panjang-1']);
        $this->actingAs($admin, 'admin');

        $this->post(route('guru.store'), [
            'nip' => '1985001',
            'nama_guru' => 'Guru Baru',
            'username' => 'guru.baru',
            'password' => 'password-panjang-1',
        ])->assertRedirect(route('guru.index'));

        $guru = Guru::where('username', 'guru.baru')->firstOrFail();
        $this->assertSame([], $guru->semuaPeran());
        $this->assertDatabaseMissing('guru_peran', ['guru_id' => $guru->guru_id]);

        $this->get(route('jadwal.index'))->assertOk()->assertSee('Guru Baru');
        $this->get(route('piket.index'))->assertOk()->assertSee('Guru Baru');

        $tingkat = TingkatKelas::create(['nama_tingkat' => '10', 'urutan' => 1]);
        $kelas = Kelas::create(['nama_kelas' => '10 A', 'tingkat_kelas_id' => $tingkat->tingkat_kelas_id]);
        $mapel = MataPelajaran::create(['kode_mapel' => 'MAPEL0001', 'nama_mapel' => 'Pemrograman']);
        $mapel->tingkat()->sync([$tingkat->tingkat_kelas_id]);
        TahunAjaran::aktif();

        $this->post(route('jadwal.store'), [
            'kelas_id' => $kelas->kelas_id,
            'mapel_id' => $mapel->mapel_id,
            'guru_id' => $guru->guru_id,
            'hari' => 'Senin',
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:00',
        ])->assertRedirect(route('jadwal.index'));

        $this->assertSame([Akun::MAPEL], $guru->fresh()->semuaPeran());

        $this->post(route('piket-guru.store'), [
            'guru_id' => $guru->guru_id,
            'hari' => 'Selasa',
            'lokasi_piket' => 'Gerbang',
        ])->assertRedirect(route('piket.index'));

        $this->assertSame([Akun::MAPEL, Akun::PIKET], $guru->fresh()->semuaPeran());

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->post(route('login.proses'), [
            'username' => 'guru.baru',
            'password' => 'password-panjang-1',
        ])->assertRedirect(route('beranda'));
        $this->get(route('beranda'))->assertRedirect(route('peran.pilih'));
        $this->post(route('peran.simpan'), ['active_role' => Akun::PIKET])->assertRedirect(route('beranda'));
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Beralih ke Guru Mata Pelajaran')
            ->assertDontSee('Beralih ke Wali Kelas');
        $this->get(route('pelanggaran.index'))->assertOk();

        $this->from(route('beranda'))->post(route('peran.simpan'), ['active_role' => Akun::WALI])
            ->assertRedirect(route('beranda'));
        $this->get(route('beranda'))->assertOk()->assertSee('Guru Piket');
    }
}
