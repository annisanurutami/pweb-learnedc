<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\JadwalPelajaran;
use App\Models\JadwalPiketGuru;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PiketGuruController extends Controller
{
    use Notifikasi;

    public function store(Request $request): RedirectResponse
    {
        JadwalPiketGuru::create($this->validasi($request));

        return $this->sukses('piket.index', 'Jadwal piket guru berhasil ditambahkan.', 'save_teacher_duty');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $piket = JadwalPiketGuru::find($id) ?? throw new GagalProses('Jadwal piket guru tidak ditemukan.', 'save_teacher_duty');
        $piket->update($this->validasi($request));

        return $this->sukses('piket.index', 'Jadwal piket guru berhasil diperbarui.', 'save_teacher_duty');
    }

    public function destroy(int $id): RedirectResponse
    {
        $piket = JadwalPiketGuru::find($id) ?? throw new GagalProses('Jadwal piket guru tidak ditemukan.', 'delete_teacher_duty');
        $piket->delete();

        return $this->sukses('piket.index', 'Jadwal piket guru berhasil dihapus.', 'delete_teacher_duty');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'guru_id' => ['required', 'exists:guru,guru_id'],
            'hari' => ['required', 'in:' . implode(',', JadwalPelajaran::HARI)],
            'lokasi_piket' => ['nullable', 'string', 'max:50'],
        ], [
            'guru_id.required' => 'Guru atau hari piket tidak valid.',
            'guru_id.exists' => 'Guru atau hari piket tidak valid.',
            'hari.required' => 'Guru atau hari piket tidak valid.',
            'hari.in' => 'Guru atau hari piket tidak valid.',
        ]);

        if (! Guru::berperan()->whereKey($data['guru_id'])->exists()) {
            throw new GagalProses('Pilih guru yang terdaftar sebagai guru atau wali kelas.', 'save_teacher_duty');
        }

        return $data;
    }
}
