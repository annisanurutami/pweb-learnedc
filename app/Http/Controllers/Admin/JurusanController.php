<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JurusanController extends Controller
{
    use Notifikasi;

    public function store(Request $request): RedirectResponse
    {
        Jurusan::create($this->validasi($request));

        return $this->sukses('tingkat.index', 'Jurusan berhasil ditambahkan.', 'save_major');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $jurusan = Jurusan::find($id) ?? throw new GagalProses('Data jurusan tidak ditemukan.', 'save_major');
        $jurusan->update($this->validasi($request, $id));

        return $this->sukses('tingkat.index', 'Data jurusan berhasil diperbarui.', 'save_major');
    }

    public function destroy(int $id): RedirectResponse
    {
        $jurusan = Jurusan::find($id) ?? throw new GagalProses('Data jurusan tidak ditemukan.', 'delete_major');

        if (DB::table('kelas')->where('jurusan_id', $id)->exists()) {
            throw new GagalProses('Jurusan masih digunakan oleh kelas. Ubah jurusan kelas terkait sebelum menghapusnya.', 'delete_major');
        }
        if (DB::table('mapel_jurusan')->where('jurusan_id', $id)->exists()) {
            throw new GagalProses('Jurusan masih digunakan oleh mata pelajaran. Ubah pilihan jurusan di mata pelajaran terkait sebelum menghapusnya.', 'delete_major');
        }
        $jurusan->delete();

        return $this->sukses('tingkat.index', 'Jurusan berhasil dihapus.', 'delete_major');
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nama_jurusan' => ['required', 'string', 'max:50', Rule::unique('jurusan', 'nama_jurusan')->ignore($id, 'jurusan_id')],
        ], [
            'nama_jurusan.required' => 'Nama jurusan wajib diisi.',
            'nama_jurusan.max' => 'Nama jurusan maksimal 50 karakter.',
            'nama_jurusan.unique' => 'Jurusan tersebut sudah terdaftar.',
        ]);
    }
}
