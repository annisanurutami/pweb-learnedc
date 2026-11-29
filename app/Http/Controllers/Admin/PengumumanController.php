<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Support\Akun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    use Notifikasi;

    public function index(Request $request): View
    {
        return view('modul.pengumuman', [
            'daftar' => Pengumuman::orderByDesc('tanggal_post')->get(),
            'ubah' => $request->integer('edit_pengumuman') ? Pengumuman::find($request->integer('edit_pengumuman')) : null,
        ]);
    }

    public function store(Request $request, Akun $akun): RedirectResponse
    {
        Pengumuman::create($this->validasi($request) + ['admin_id' => $akun->id(), 'tanggal_post' => now()]);

        return $this->sukses('pengumuman.index', 'Pengumuman berhasil dipublikasikan.', 'save_announcement');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $p = Pengumuman::find($id) ?? throw new GagalProses('Pengumuman tidak ditemukan.', 'save_announcement');
        $p->update($this->validasi($request));

        return $this->sukses('pengumuman.index', 'Pengumuman berhasil diperbarui.', 'save_announcement');
    }

    public function destroy(int $id): RedirectResponse
    {
        $p = Pengumuman::find($id) ?? throw new GagalProses('Pengumuman tidak ditemukan.', 'delete_announcement');
        $p->delete();

        return $this->sukses('pengumuman.index', 'Pengumuman berhasil dihapus.', 'delete_announcement');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'isi_pengumuman' => ['required', 'string'],
            'audiens' => ['required', 'in:Semua,Guru'],
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'isi_pengumuman.required' => 'Isi pengumuman wajib diisi.',
            'audiens.required' => 'Pilih audiens pengumuman yang valid.',
            'audiens.in' => 'Pilih audiens pengumuman yang valid.',
        ]);
    }
}
