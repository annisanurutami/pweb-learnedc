<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\JenisPelanggaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JenisPelanggaranController extends Controller
{
    use Notifikasi;

    public function index(Request $request): View
    {
        return view('modul.jenis-pelanggaran', [
            'daftar' => JenisPelanggaran::orderBy('nama_pelanggaran')->get(),
            'ubah' => $request->integer('edit_jenis_pelanggaran') ? JenisPelanggaran::find($request->integer('edit_jenis_pelanggaran')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        JenisPelanggaran::create($this->validasi($request));

        return $this->sukses('jenis-pelanggaran.index', 'Jenis pelanggaran berhasil ditambahkan.', 'save_violation_type');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $j = JenisPelanggaran::find($id) ?? throw new GagalProses('Jenis pelanggaran tidak ditemukan.', 'save_violation_type');
        $j->update($this->validasi($request, $id));

        return $this->sukses('jenis-pelanggaran.index', 'Jenis pelanggaran berhasil diperbarui.', 'save_violation_type');
    }

    public function destroy(int $id): RedirectResponse
    {
        $j = JenisPelanggaran::find($id) ?? throw new GagalProses('Jenis pelanggaran tidak ditemukan.', 'delete_violation_type');
        $j->delete(); // catatan lama tetap tersimpan (jenis_pelanggaran_id menjadi NULL)

        return $this->sukses('jenis-pelanggaran.index', 'Jenis pelanggaran berhasil dihapus. Catatan lama tetap tersimpan.', 'delete_violation_type');
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nama_pelanggaran' => ['required', 'string', 'max:150', Rule::unique('jenis_pelanggaran', 'nama_pelanggaran')->ignore($id, 'jenis_pelanggaran_id')],
            'poin' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ], [
            'nama_pelanggaran.required' => 'Nama pelanggaran wajib diisi.',
            'nama_pelanggaran.unique' => 'Nama pelanggaran tersebut sudah terdaftar.',
            'poin.required' => 'Poin BK wajib diisi.',
            'poin.integer' => 'Poin BK harus berupa angka bulat.',
            'poin.min' => 'Poin BK tidak boleh negatif.',
        ]);
    }
}
