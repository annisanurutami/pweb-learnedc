<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Guru;
use App\Models\JadwalPiketMurid;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TingkatKelas;
use App\Support\Akun;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PiketKelasTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_edit_student_duty_using_class_and_student(): void
    {
        $admin = Admin::create(['nama_admin' => 'Admin', 'username' => 'admin', 'password' => 'password-panjang-1']);
        $this->actingAs($admin, 'admin');
        ['kelas' => $kelasA, 'siswa' => $siswaA] = $this->buatKelasSiswa('A');
        ['kelas' => $kelasB, 'siswa' => $siswaB] = $this->buatKelasSiswa('B');

        $this->get(route('piket.index'))
            ->assertOk()
            ->assertSee('Nama siswa')
            ->assertSee('Pilih kelas')
            ->assertSee('data-kelas-id="'.$kelasA->kelas_id.'"', false)
            ->assertSee('data-kelas-id="'.$kelasB->kelas_id.'"', false)
            ->assertDontSee('Pilih jadwal');

        $this->post(route('piket-kelas.store'), [
            'kelas_id' => $kelasA->kelas_id,
            'siswa_id' => $siswaA->siswa_id,
            'hari' => 'Senin',
        ])->assertRedirect(route('piket.index'));

        $jadwal = JadwalPiketMurid::firstOrFail();
        $this->assertSame($siswaA->siswa_id, $jadwal->siswa_id);

        $this->put(route('piket-kelas.update', $jadwal->piket_murid_id), [
            'kelas_id' => $kelasB->kelas_id,
            'siswa_id' => $siswaB->siswa_id,
            'hari' => 'Selasa',
        ])->assertRedirect(route('piket.index'));

        $this->assertDatabaseHas('jadwal_piket_murid', [
            'piket_murid_id' => $jadwal->piket_murid_id,
            'siswa_id' => $siswaB->siswa_id,
            'hari' => 'Selasa',
        ]);

        $this->get(route('piket.index'))
            ->assertOk()
            ->assertSee('10 B')
            ->assertSee('Murid B');
    }

    public function test_rejects_student_outside_selected_class_and_duplicate_day(): void
    {
        $admin = Admin::create(['nama_admin' => 'Admin', 'username' => 'admin', 'password' => 'password-panjang-1']);
        $this->actingAs($admin, 'admin');
        ['kelas' => $kelasA, 'siswa' => $siswaA] = $this->buatKelasSiswa('A');
        ['kelas' => $kelasB, 'siswa' => $siswaB] = $this->buatKelasSiswa('B');

        $this->from(route('piket.index'))->post(route('piket-kelas.store'), [
            'kelas_id' => $kelasA->kelas_id,
            'siswa_id' => $siswaB->siswa_id,
            'hari' => 'Senin',
        ])->assertSessionHas('notice.message', 'Siswa bukan anggota kelas yang dipilih.');

        $this->post(route('piket-kelas.store'), [
            'kelas_id' => $kelasA->kelas_id,
            'siswa_id' => $siswaA->siswa_id,
            'hari' => 'Senin',
        ])->assertRedirect(route('piket.index'));

        $this->from(route('piket.index'))->post(route('piket-kelas.store'), [
            'kelas_id' => $kelasA->kelas_id,
            'siswa_id' => $siswaA->siswa_id,
            'hari' => 'Senin',
        ])->assertSessionHas('notice.message', 'Siswa sudah memiliki jadwal piket pada hari tersebut.');

        $this->assertDatabaseCount('jadwal_piket_murid', 1);
    }

    public function test_wali_can_manage_only_students_in_own_class(): void
    {
        $wali = Guru::create([
            'nip' => '1985001',
            'nama_guru' => 'Wali A',
            'username' => 'wali.a',
            'password' => 'password-panjang-1',
        ]);
        ['kelas' => $kelasA, 'siswa' => $siswaA] = $this->buatKelasSiswa('A', $wali);
        ['kelas' => $kelasB, 'siswa' => $siswaB] = $this->buatKelasSiswa('B');
        $this->actingAs($wali, 'guru')->withSession(['peran_aktif' => Akun::WALI]);

        $this->post(route('piket-kelas.store'), [
            'kelas_id' => $kelasA->kelas_id,
            'siswa_id' => $siswaA->siswa_id,
            'hari' => 'Rabu',
        ])->assertRedirect(route('piket.index'));

        $this->from(route('piket.index'))->post(route('piket-kelas.store'), [
            'kelas_id' => $kelasB->kelas_id,
            'siswa_id' => $siswaB->siswa_id,
            'hari' => 'Kamis',
        ])->assertSessionHas('notice.message', 'Kelas bukan data yang dapat Anda kelola.');

        $this->assertDatabaseCount('jadwal_piket_murid', 1);
    }

    /**
     * @return array{kelas: Kelas, siswa: Siswa}
     */
    private function buatKelasSiswa(string $suffix, ?Guru $wali = null): array
    {
        $tingkat = TingkatKelas::create(['nama_tingkat' => '10 '.$suffix, 'urutan' => 1]);
        $kelas = Kelas::create([
            'nama_kelas' => '10 '.$suffix,
            'tingkat_kelas_id' => $tingkat->tingkat_kelas_id,
            'wali_kelas_id' => $wali?->guru_id,
        ]);
        $siswa = Siswa::create([
            'nisn' => '000000000'.(ord($suffix) - ord('A') + 1),
            'nama_siswa' => 'Murid '.$suffix,
            'username' => 'murid.'.$suffix,
            'password' => 'password-panjang-1',
            'jenis_kelamin' => 'L',
            'kelas_id' => $kelas->kelas_id,
        ]);

        return ['kelas' => $kelas, 'siswa' => $siswa];
    }
}
