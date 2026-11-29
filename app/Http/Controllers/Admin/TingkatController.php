<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\TingkatKelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Halaman "Tingkat Kelas" memuat dua master data: tingkat kelas (di sini) dan jurusan (JurusanController). */
class TingkatController extends Controller
{
    use Notifikasi;

    public function index(Request $request): View
    {
        return view('modul.tingkat', [
            'tingkat' => TingkatKelas::orderBy('urutan')->orderBy('nama_tingkat')->get(),
            'jurusan' => Jurusan::orderBy('nama_jurusan')->get(),
            'ubahTingkat' => $request->integer('edit_tingkat') ? TingkatKelas::find($request->integer('edit_tingkat')) : null,
            'ubahJurusan' => $request->integer('edit_jurusan') ? Jurusan::find($request->integer('edit_jurusan')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        TingkatKelas::create($data + ['urutan' => (int) TingkatKelas::max('urutan') + 1]);

        return $this->sukses('tingkat.index', 'Tingkat kelas berhasil ditambahkan.', 'save_grade_level');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $tingkat = TingkatKelas::find($id) ?? throw new GagalProses('Tingkat kelas tidak ditemukan.', 'save_grade_level');
        $tingkat->update($this->validasi($request, $id));

        return $this->sukses('tingkat.index', 'Data tingkat kelas berhasil diperbarui.', 'save_grade_level');
    }

    public function destroy(int $id): RedirectResponse
    {
        $tingkat = TingkatKelas::find($id) ?? throw new GagalProses('Tingkat kelas tidak valid.', 'delete_grade_level');

        if (DB::table('kelas')->where('tingkat_kelas_id', $id)->exists() || DB::table('mapel_tingkat_kelas')->where('tingkat_kelas_id', $id)->exists()) {
            throw new GagalProses('Tingkat kelas masih dipakai oleh kelas atau mata pelajaran.', 'delete_grade_level');
        }
        $tingkat->delete();

        return $this->sukses('tingkat.index', 'Tingkat kelas berhasil dihapus.', 'delete_grade_level');
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nama_tingkat' => ['required', 'string', 'max:30', Rule::unique('tingkat_kelas', 'nama_tingkat')->ignore($id, 'tingkat_kelas_id')],
        ], [
            'nama_tingkat.required' => 'Tingkat kelas wajib diisi.',
            'nama_tingkat.max' => 'Nama tingkat kelas maksimal 30 karakter.',
            'nama_tingkat.unique' => 'Tingkat kelas tersebut sudah terdaftar.',
        ]);
    }
}
