<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\JadwalPiketGuru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PresensiSiswa;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\TingkatKelas;
use App\Support\Akun;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresensiPiketTest extends TestCase
{
    use RefreshDatabase;

    public function test_wali_can_view_absence_without_schedule_for_approval(): void
    {
        ['wali' => $wali, 'kelas' => $kelas, 'siswa' => $siswa] = $this->buatKelasWali('A');
        $piket = $this->buatGuruPiket();
        PresensiSiswa::create([
            'kelas_id' => $kelas->kelas_id,
            'jadwal_id' => null,
            'siswa_id' => $siswa->siswa_id,
            'guru_piket_id' => $piket->guru_id,
            'tanggal' => '2026-12-01',
            'status' => 'Alpha',
            'status_persetujuan' => 'Menunggu',
        ]);
        $this->actingAs($wali, 'guru')->withSession(['peran_aktif' => Akun::WALI]);

        $this->get(route('presensi.index'))
            ->assertOk()
            ->assertSee('Keterangan')
            ->assertSee('—')
            ->assertSee('Murid A')
            ->assertSee('Menunggu')
            ->assertSee('Setujui')
            ->assertSee('Input Absensi Siswa Tidak Hadir');
    }

    public function test_wali_can_submit_absence_and_it_is_immediately_approved(): void
    {
        ['wali' => $wali, 'kelas' => $kelas, 'siswa' => $siswa] = $this->buatKelasWali('A');
        $guruMapel = $this->buatGuru('guru.mapel');
        $this->buatJadwalMapel($guruMapel, $kelas, 'Selasa', TahunAjaran::aktif()->tahun_ajaran_id);
        $this->actingAs($wali, 'guru')->withSession(['peran_aktif' => Akun::WALI]);

        $this->get(route('presensi.index'))
            ->assertOk()
            ->assertSee('Nama Siswa')
            ->assertSee('Alasan ketidakhadiran')
            ->assertDontSee('name="kelas_id"', false);

        $this->post(route('presensi.store'), [
            'siswa_id' => $siswa->siswa_id,
            'tanggal' => '2026-12-01',
            'status' => 'Alpha',
        ])->assertRedirect(route('presensi.index'));

        $this->assertDatabaseHas('presensi_siswa', [
            'kelas_id' => $kelas->kelas_id,
            'jadwal_id' => null,
            'siswa_id' => $siswa->siswa_id,
            'tanggal' => '2026-12-01',
            'status' => 'Alpha',
            'status_persetujuan' => 'Disetujui',
            'guru_piket_id' => null,
        ]);

        $this->actingAs($guruMapel, 'guru')->withSession(['peran_aktif' => Akun::MAPEL]);
        app(Akun::class)->reset();
        $this->get(route('presensi.index'))->assertOk()->assertSee('Murid A');
    }

    public function test_wali_cannot_submit_absence_for_student_outside_assigned_class(): void
    {
        ['wali' => $wali] = $this->buatKelasWali('A');
        ['siswa' => $siswaKelasLain] = $this->buatKelasWali('B');
        $this->actingAs($wali, 'guru')->withSession(['peran_aktif' => Akun::WALI]);

        $this->post(route('presensi.store'), [
            'siswa_id' => $siswaKelasLain->siswa_id,
            'tanggal' => '2026-12-01',
            'status' => 'Alpha',
        ])->assertSessionHas('notice.message', 'Siswa bukan data yang dapat Anda kelola.');

        $this->assertDatabaseMissing('presensi_siswa', [
            'siswa_id' => $siswaKelasLain->siswa_id,
            'tanggal' => '2026-12-01',
        ]);
    }

    public function test_piket_absence_waits_for_wali_approval_without_class_schedule(): void
    {
        ['wali' => $wali, 'kelas' => $kelas, 'siswa' => $siswa] = $this->buatKelasWali('A');
        $piket = $this->buatGuruPiket();
        $this->actingAs($piket, 'guru')->withSession(['peran_aktif' => Akun::PIKET]);

        $this->get(route('presensi.index'))
            ->assertOk()
            ->assertSee('Kelas')
            ->assertSee('Murid A');

        $this->post(route('presensi.store'), [
            'kelas_id' => $kelas->kelas_id,
            'siswa_id' => $siswa->siswa_id,
            'tanggal' => '2026-12-01',
            'status' => 'Alpha',
        ])->assertRedirect(route('presensi.index'));

        $this->assertDatabaseHas('presensi_siswa', [
            'kelas_id' => $kelas->kelas_id,
            'jadwal_id' => null,
            'siswa_id' => $siswa->siswa_id,
            'guru_piket_id' => $piket->guru_id,
            'tanggal' => '2026-12-01',
            'status' => 'Alpha',
            'status_persetujuan' => 'Menunggu',
        ]);

        $this->actingAs($wali, 'guru')->withSession(['peran_aktif' => Akun::WALI]);
        app(Akun::class)->reset();
        $this->get(route('presensi.index'))
            ->assertOk()
            ->assertSee('Menunggu')
            ->assertSee('Setujui')
            ->assertSee('Murid A');

        $presensi = PresensiSiswa::firstOrFail();
        $this->post(route('presensi.setujui', $presensi->presensi_id))
            ->assertRedirect(route('presensi.index'));

        $this->assertDatabaseHas('presensi_siswa', [
            'presensi_id' => $presensi->presensi_id,
            'status_persetujuan' => 'Disetujui',
        ]);

    }

    public function test_piket_absence_is_hidden_from_mapel_until_wali_approves_it(): void
    {
        ['wali' => $wali, 'kelas' => $kelas, 'siswa' => $siswa] = $this->buatKelasWali('A');
        $guruMapel = $this->buatGuru('guru.mapel');
        $tahunAjaran = TahunAjaran::aktif();
        $this->buatJadwalMapel($guruMapel, $kelas, 'Selasa', $tahunAjaran->tahun_ajaran_id);
        $piket = $this->buatGuruPiket();
        $this->actingAs($piket, 'guru')->withSession(['peran_aktif' => Akun::PIKET]);

        $this->post(route('presensi.store'), [
            'kelas_id' => $kelas->kelas_id,
            'siswa_id' => $siswa->siswa_id,
            'tanggal' => '2026-12-01',
            'status' => 'Alpha',
        ])->assertRedirect(route('presensi.index'));

        $this->actingAs($guruMapel, 'guru')->withSession(['peran_aktif' => Akun::MAPEL]);
        app(Akun::class)->reset();
        $this->get(route('presensi.index'))
            ->assertOk()
            ->assertDontSee('Murid A')
            ->assertDontSee('Input Absensi Siswa Tidak Hadir')
            ->assertDontSee('Setujui');

        $this->actingAs($wali, 'guru')->withSession(['peran_aktif' => Akun::WALI]);
        app(Akun::class)->reset();
        $presensi = PresensiSiswa::firstOrFail();
        $this->post(route('presensi.setujui', $presensi->presensi_id))
            ->assertRedirect(route('presensi.index'));

        $this->actingAs($guruMapel, 'guru')->withSession(['peran_aktif' => Akun::MAPEL]);
        app(Akun::class)->reset();
        $this->get(route('presensi.index'))
            ->assertOk()
            ->assertSee('Murid A')
            ->assertDontSee('Setujui');
    }

    public function test_mapel_sees_only_approved_absences_for_its_active_year_class_and_day(): void
    {
        ['kelas' => $kelas, 'siswa' => $siswa] = $this->buatKelasWali('A');
        $guruSelasa = $this->buatGuru('guru.selasa');
        $guruRabu = $this->buatGuru('guru.rabu');
        $guruTahunLalu = $this->buatGuru('guru.tahun.lalu');
        $tahunAktif = TahunAjaran::aktif();
        $tahunLalu = TahunAjaran::create([
            'tahun_ajaran' => '2025/2026',
            'semester' => 'Ganjil',
            'status_aktif' => false,
        ]);
        $this->buatJadwalMapel($guruSelasa, $kelas, 'Selasa', $tahunAktif->tahun_ajaran_id);
        $this->buatJadwalMapel($guruRabu, $kelas, 'Rabu', $tahunAktif->tahun_ajaran_id);
        $this->buatJadwalMapel($guruTahunLalu, $kelas, 'Selasa', $tahunLalu->tahun_ajaran_id);
        PresensiSiswa::create([
            'kelas_id' => $kelas->kelas_id,
            'siswa_id' => $siswa->siswa_id,
            'tanggal' => '2026-12-01',
            'status' => 'Alpha',
            'status_persetujuan' => 'Disetujui',
        ]);
        $siswaMenunggu = Siswa::create([
            'nisn' => '0000000002',
            'nama_siswa' => 'Murid Menunggu',
            'username' => 'murid.menunggu',
            'password' => 'password-panjang-1',
            'jenis_kelamin' => 'P',
            'kelas_id' => $kelas->kelas_id,
        ]);
        PresensiSiswa::create([
            'kelas_id' => $kelas->kelas_id,
            'siswa_id' => $siswaMenunggu->siswa_id,
            'tanggal' => '2026-12-01',
            'status' => 'Izin',
            'status_persetujuan' => 'Menunggu',
        ]);

        $this->actingAs($guruSelasa, 'guru')->withSession(['peran_aktif' => Akun::MAPEL]);
        $this->get(route('presensi.index'))
            ->assertOk()
            ->assertSee('Murid A')
            ->assertDontSee('Murid Menunggu');

        $this->actingAs($guruRabu, 'guru')->withSession(['peran_aktif' => Akun::MAPEL]);
        app(Akun::class)->reset();
        $this->get(route('presensi.index'))
            ->assertOk()
            ->assertDontSee('Murid A');

        $this->actingAs($guruTahunLalu, 'guru')->withSession(['peran_aktif' => Akun::MAPEL]);
        app(Akun::class)->reset();
        $this->get(route('presensi.index'))
            ->assertOk()
            ->assertDontSee('Murid A');
    }

    public function test_mapel_cannot_submit_or_approve_absences(): void
    {
        ['wali' => $wali, 'kelas' => $kelas, 'siswa' => $siswa] = $this->buatKelasWali('A');
        $guruMapel = $this->buatGuru('guru.mapel');
        $this->buatJadwalMapel($guruMapel, $kelas, 'Selasa', TahunAjaran::aktif()->tahun_ajaran_id);
        $piket = $this->buatGuruPiket();
        $presensi = PresensiSiswa::create([
            'kelas_id' => $kelas->kelas_id,
            'siswa_id' => $siswa->siswa_id,
            'guru_piket_id' => $piket->guru_id,
            'tanggal' => '2026-12-01',
            'status' => 'Alpha',
            'status_persetujuan' => 'Menunggu',
        ]);
        $this->actingAs($guruMapel, 'guru')->withSession(['peran_aktif' => Akun::MAPEL]);

        $this->get(route('presensi.index'))
            ->assertOk()
            ->assertDontSee('Input Absensi Siswa Tidak Hadir')
            ->assertDontSee('Setujui');
        $this->post(route('presensi.store'), [
            'kelas_id' => $kelas->kelas_id,
            'siswa_id' => $siswa->siswa_id,
            'tanggal' => '2026-12-02',
            'status' => 'Alpha',
        ])->assertForbidden();
        $this->post(route('presensi.setujui', $presensi->presensi_id))->assertForbidden();

        $this->assertDatabaseHas('presensi_siswa', [
            'presensi_id' => $presensi->presensi_id,
            'status_persetujuan' => 'Menunggu',
        ]);
    }

    public function test_piket_cannot_submit_duplicate_absences_for_the_same_student_and_date(): void
    {
        ['kelas' => $kelas, 'siswa' => $siswa] = $this->buatKelasWali('A');
        $piket = $this->buatGuruPiket();
        $this->actingAs($piket, 'guru')->withSession(['peran_aktif' => Akun::PIKET]);

        $payload = [
            'kelas_id' => $kelas->kelas_id,
            'siswa_id' => $siswa->siswa_id,
            'tanggal' => '2026-12-01',
            'status' => 'Izin',
        ];
        $this->post(route('presensi.store'), $payload)->assertRedirect(route('presensi.index'));

        $this->from(route('presensi.index'))->post(route('presensi.store'), $payload)
            ->assertSessionHas('notice.message', 'Pengajuan ketidakhadiran untuk siswa dan tanggal tersebut sudah tercatat.');

        $this->assertDatabaseCount('presensi_siswa', 1);
    }

    public function test_rejects_present_status_for_absence_request(): void
    {
        ['kelas' => $kelas, 'siswa' => $siswa] = $this->buatKelasWali('A');
        $piket = $this->buatGuruPiket();
        $this->actingAs($piket, 'guru')->withSession(['peran_aktif' => Akun::PIKET]);

        $this->post(route('presensi.store'), [
            'kelas_id' => $kelas->kelas_id,
            'siswa_id' => $siswa->siswa_id,
            'tanggal' => '2026-12-01',
            'status' => 'Hadir',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseMissing('presensi_siswa', [
            'siswa_id' => $siswa->siswa_id,
            'tanggal' => '2026-12-01',
        ]);
    }

    public function test_rejects_student_who_does_not_belong_to_selected_class(): void
    {
        ['kelas' => $kelas] = $this->buatKelasWali('A');
        ['siswa' => $siswaLain] = $this->buatKelasWali('B');
        $piket = $this->buatGuruPiket();
        $this->actingAs($piket, 'guru')->withSession(['peran_aktif' => Akun::PIKET]);

        $this->post(route('presensi.store'), [
            'kelas_id' => $kelas->kelas_id,
            'siswa_id' => $siswaLain->siswa_id,
            'tanggal' => '2026-12-01',
            'status' => 'Sakit',
        ])->assertSessionHas('notice.message', 'Siswa tidak berada di kelas yang dipilih.');

        $this->assertDatabaseMissing('presensi_siswa', [
            'siswa_id' => $siswaLain->siswa_id,
            'tanggal' => '2026-12-01',
        ]);
    }

    public function test_student_history_shows_class_based_absence_under_keterangan(): void
    {
        ['kelas' => $kelas, 'siswa' => $siswa] = $this->buatKelasWali('A');
        PresensiSiswa::create([
            'kelas_id' => $kelas->kelas_id,
            'siswa_id' => $siswa->siswa_id,
            'tanggal' => '2026-12-01',
            'status' => 'Alpha',
            'status_persetujuan' => 'Menunggu',
        ]);
        $this->actingAs($siswa, 'siswa')->withSession(['peran_aktif' => Akun::SISWA]);

        $this->get(route('saya.presensi'))
            ->assertOk()
            ->assertSee('Keterangan')
            ->assertSee('Alpha')
            ->assertSee('Menunggu')
            ->assertSee('—')
            ->assertDontSee('Piket harian');
    }

    public function test_wali_data_kelas_keeps_student_table_without_summary_cards(): void
    {
        ['wali' => $wali, 'siswa' => $siswa] = $this->buatKelasWali('A');
        $this->actingAs($wali, 'guru')->withSession(['peran_aktif' => Akun::WALI]);

        $this->get(route('kelas.index'))
            ->assertOk()
            ->assertSee('Murid A')
            ->assertDontSee('Presensi tercatat')
            ->assertDontSee('Rata-rata nilai');
    }

    /**
     * @return array{wali: Guru, kelas: Kelas, siswa: Siswa}
     */
    private function buatKelasWali(string $suffix): array
    {
        $wali = Guru::create([
            'nip' => '1985'.$suffix,
            'nama_guru' => 'Wali '.$suffix,
            'username' => 'wali'.$suffix,
            'password' => 'password-panjang-1',
        ]);
        $tingkat = TingkatKelas::create(['nama_tingkat' => '10 '.$suffix, 'urutan' => 1]);
        $kelas = Kelas::create([
            'nama_kelas' => '10 '.$suffix,
            'tingkat_kelas_id' => $tingkat->tingkat_kelas_id,
            'wali_kelas_id' => $wali->guru_id,
        ]);
        $siswa = Siswa::create([
            'nisn' => '000000000'.(ord($suffix) - ord('A') + 1),
            'nama_siswa' => 'Murid '.$suffix,
            'username' => 'murid'.$suffix,
            'password' => 'password-panjang-1',
            'jenis_kelamin' => 'L',
            'kelas_id' => $kelas->kelas_id,
        ]);

        return ['wali' => $wali, 'kelas' => $kelas, 'siswa' => $siswa];
    }

    private function buatGuruPiket(): Guru
    {
        $guru = $this->buatGuru('guru.piket');
        JadwalPiketGuru::create(['guru_id' => $guru->guru_id, 'hari' => 'Senin']);

        return $guru;
    }

    private function buatGuru(string $username): Guru
    {
        return Guru::create([
            'nip' => '1999'.str_pad((string) (Guru::count() + 1), 6, '0', STR_PAD_LEFT),
            'nama_guru' => $username,
            'username' => $username,
            'password' => 'password-panjang-1',
        ]);
    }

    private function buatJadwalMapel(Guru $guru, Kelas $kelas, string $hari, int $tahunAjaranId): void
    {
        $mapel = MataPelajaran::create([
            'kode_mapel' => 'MAP'.str_pad((string) (MataPelajaran::count() + 1), 7, '0', STR_PAD_LEFT),
            'nama_mapel' => 'Mapel Uji',
        ]);
        JadwalPelajaran::create([
            'kelas_id' => $kelas->kelas_id,
            'mapel_id' => $mapel->mapel_id,
            'guru_id' => $guru->guru_id,
            'tahun_ajaran_id' => $tahunAjaranId,
            'hari' => $hari,
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:00',
        ]);
    }
}
