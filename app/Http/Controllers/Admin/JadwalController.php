<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\TahunAjaran;
use App\Support\Akun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JadwalController extends Controller
{
    use Notifikasi;

    /** Admin Utama: kelola jadwal KBM. Guru Mapel: melihat jadwal mengajarnya sendiri. */
    public function index(Request $request, Akun $akun): View
    {
        $aktif = TahunAjaran::aktif();
        $admin = $akun->adalah(Akun::ADMIN);

        $query = JadwalPelajaran::with(['kelas.tingkat', 'mapel', 'guru'])->where('tahun_ajaran_id', $aktif->tahun_ajaran_id);
        if (! $admin) {
            $query->where('guru_id', $akun->id());
        }
        $jadwal = $query->get()->sortBy(fn ($j) => [$j->kelas->nama_kelas ?? '', array_search($j->hari, JadwalPelajaran::HARI), $j->jam_mulai]);
        $perKelas = $jadwal->groupBy('kelas_id');

        $data = ['aktif' => $aktif, 'jadwal' => $jadwal, 'perKelas' => $perKelas, 'admin' => $admin,
            'jumlahHari' => $jadwal->pluck('hari')->unique()->count(),
            'jumlahKelas' => $jadwal->pluck('kelas_id')->unique()->count(),
            'jumlahMapel' => $jadwal->pluck('mapel_id')->unique()->count(),
            'ubah' => null, 'kelas' => collect(), 'mapel' => collect(), 'guru' => collect()];

        if ($admin) {
            $data['ubah'] = $request->integer('edit_jadwal') ? JadwalPelajaran::find($request->integer('edit_jadwal')) : null;
            $data['kelas'] = Kelas::with(['tingkat', 'jurusan'])->get()->sortBy(fn ($k) => [$k->tingkat->urutan ?? 0, $k->nama_kelas]);
            $data['mapel'] = MataPelajaran::with(['tingkat', 'jurusan'])->orderBy('nama_mapel')->get();
            $data['guru'] = Guru::guruMapel()->orderBy('nama_guru')->get();
        }

        return view('modul.jadwal', $data);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        JadwalPelajaran::create($data + ['tahun_ajaran_id' => TahunAjaran::aktif()->tahun_ajaran_id]);

        return $this->sukses('jadwal.index', 'Jadwal pelajaran berhasil dibuat.', 'save_lesson');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $jadwal = JadwalPelajaran::find($id) ?? throw new GagalProses('Jadwal KBM tidak ditemukan.', 'save_lesson');
        $jadwal->update($this->validasi($request));

        return $this->sukses('jadwal.index', 'Jadwal pelajaran berhasil diperbarui.', 'save_lesson');
    }

    public function destroy(int $id): RedirectResponse
    {
        $jadwal = JadwalPelajaran::find($id) ?? throw new GagalProses('Jadwal KBM tidak ditemukan.', 'delete_lesson');

        if (DB::table('presensi_siswa')->where('jadwal_id', $id)->exists()) {
            throw new GagalProses('Jadwal ini masih memiliki data presensi. Hapus atau pindahkan presensi terlebih dahulu.', 'delete_lesson');
        }
        $jadwal->delete();

        return $this->sukses('jadwal.index', 'Jadwal pelajaran berhasil dihapus.', 'delete_lesson');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,kelas_id'],
            'mapel_id' => ['required', 'exists:mata_pelajaran,mapel_id'],
            'guru_id' => ['required', 'exists:guru,guru_id'],
            'hari' => ['required', 'in:' . implode(',', JadwalPelajaran::HARI)],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ], [
            'kelas_id.required' => 'Periksa pilihan kelas, mapel, guru, hari, dan waktu.',
            'mapel_id.required' => 'Periksa pilihan kelas, mapel, guru, hari, dan waktu.',
            'guru_id.required' => 'Periksa pilihan kelas, mapel, guru, hari, dan waktu.',
            'hari.required' => 'Periksa pilihan kelas, mapel, guru, hari, dan waktu.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        if (! DB::table('guru_peran')->where('guru_id', $data['guru_id'])->where('peran', 'Guru Mapel')->exists()) {
            throw new GagalProses('Guru pada jadwal harus memiliki peran Guru Mapel.', 'save_lesson');
        }

        $kelas = Kelas::findOrFail($data['kelas_id']);
        if (! DB::table('mapel_tingkat_kelas')->where('mapel_id', $data['mapel_id'])->where('tingkat_kelas_id', $kelas->tingkat_kelas_id)->exists()) {
            throw new GagalProses('Mata pelajaran tidak tersedia untuk tingkat kelas yang dipilih.', 'save_lesson');
        }
        if ($kelas->jurusan_id && ! DB::table('mapel_jurusan')->where('mapel_id', $data['mapel_id'])->where('jurusan_id', $kelas->jurusan_id)->exists()) {
            throw new GagalProses('Mata pelajaran tidak tersedia untuk jurusan kelas yang dipilih.', 'save_lesson');
        }

        return $data;
    }
}
