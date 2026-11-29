<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\NilaiSiswa;
use App\Models\PelanggaranSiswa;
use App\Models\PresensiSiswa;
use App\Models\PrestasiMurid;
use App\Models\TingkatKelas;
use App\Support\Akun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KelasController extends Controller
{
    use Notifikasi;

    /** Admin Utama: kelola kelas. Wali Kelas: lihat data kelas yang ditugaskan. */
    public function index(Request $request, Akun $akun): View
    {
        if ($akun->adalah(Akun::WALI)) {
            $kelas = Kelas::with(['tingkat', 'jurusan'])->where('wali_kelas_id', $akun->id())->first();
            $siswa = $kelas ? $kelas->siswa()->orderBy('nama_siswa')->get() : collect();
            $ids = $siswa->pluck('siswa_id');

            $rata = NilaiSiswa::whereIn('siswa_id', $ids)
                ->selectRaw('COUNT(*) as jumlah, AVG((nilai_tugas + nilai_uts + nilai_uas) / 3) as rata')->first();

            return view('modul.kelas-wali', [
                'kelas' => $kelas, 'siswa' => $siswa,
                'presensi' => PresensiSiswa::whereIn('siswa_id', $ids)->count(),
                'nilaiJumlah' => (int) ($rata->jumlah ?? 0),
                'nilaiRata' => $rata && $rata->rata !== null ? round((float) $rata->rata, 2) : 0,
                'poin' => (int) PelanggaranSiswa::whereIn('siswa_id', $ids)->sum('poin'),
                'prestasi' => PrestasiMurid::whereIn('siswa_id', $ids)->count(),
            ]);
        }

        $daftar = Kelas::with(['tingkat', 'jurusan', 'wali'])->get()
            ->sortBy(fn ($k) => [$k->tingkat->urutan ?? 0, $k->nama_kelas]);
        $ubah = $request->integer('edit_kelas') ? Kelas::find($request->integer('edit_kelas')) : null;

        return view('modul.kelas-admin', [
            'daftar' => $daftar, 'ubah' => $ubah,
            'tingkat' => TingkatKelas::orderBy('urutan')->orderBy('nama_tingkat')->get(),
            'jurusan' => Jurusan::orderBy('nama_jurusan')->get(),
            'guru' => Guru::orderBy('nama_guru')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Kelas::create($this->validasi($request));

        return $this->sukses('kelas.index', 'Data kelas berhasil ditambahkan.', 'save_class');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $kelas = Kelas::find($id) ?? throw new GagalProses('Data kelas tidak ditemukan.', 'save_class');
        $kelas->update($this->validasi($request, $id));

        return $this->sukses('kelas.index', 'Data kelas berhasil diperbarui.', 'save_class');
    }

    public function destroy(int $id): RedirectResponse
    {
        $kelas = Kelas::find($id) ?? throw new GagalProses('Data kelas tidak valid.', 'delete_class');

        if (DB::table('siswa')->where('kelas_id', $id)->exists() || DB::table('jadwal_pelajaran')->where('kelas_id', $id)->exists()) {
            throw new GagalProses('Kelas masih memiliki siswa atau jadwal. Pindahkan data terkait sebelum menghapus kelas.', 'delete_class');
        }
        $kelas->delete();

        return $this->sukses('kelas.index', 'Data kelas berhasil dihapus.', 'delete_class');
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nama_kelas' => ['required', 'string', 'max:50'],
            'tingkat_kelas_id' => ['required', 'exists:tingkat_kelas,tingkat_kelas_id'],
            'jurusan_id' => ['nullable', 'exists:jurusan,jurusan_id'],
            'wali_kelas_id' => ['nullable', 'exists:guru,guru_id', Rule::unique('kelas', 'wali_kelas_id')->ignore($id, 'kelas_id')],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'tingkat_kelas_id.required' => 'Pilih tingkat kelas dari data yang tersedia.',
            'tingkat_kelas_id.exists' => 'Pilih tingkat kelas dari data yang tersedia.',
            'jurusan_id.exists' => 'Jurusan harus dipilih dari data jurusan yang tersedia.',
            'wali_kelas_id.exists' => 'Wali kelas harus dipilih dari data guru yang tersedia.',
            'wali_kelas_id.unique' => 'Guru tersebut sudah menjadi wali kelas di kelas lain.',
        ]);
    }
}
