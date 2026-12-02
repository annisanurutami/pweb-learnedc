<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Rules\UsernameTersedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuruController extends Controller
{
    use Notifikasi;

    public function index(Request $request): View
    {
        $daftar = Guru::orderBy('nama_guru')->get();
        $ubah = $request->integer('edit_guru') ? Guru::find($request->integer('edit_guru')) : null;

        return view('modul.guru', compact('daftar', 'ubah'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        Guru::create([
            'nip' => $data['nip'], 'nama_guru' => $data['nama_guru'], 'username' => $data['username'],
            'password' => $data['password'], 'email' => $data['email'] ?? null, 'no_hp' => $data['no_hp'] ?? null,
        ]);

        return $this->sukses('guru.index', 'Akun guru berhasil dibuat.', 'save_teacher');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $guru = Guru::find($id) ?? throw new GagalProses('Data guru tidak ditemukan.', 'save_teacher');
        $data = $this->validasi($request, $guru);

        DB::transaction(function () use ($guru, $data) {
            $guru->fill([
                'nip' => $data['nip'], 'nama_guru' => $data['nama_guru'], 'username' => $data['username'],
                'email' => $data['email'] ?? null, 'no_hp' => $data['no_hp'] ?? null,
            ]);
            if (! empty($data['password'])) {
                $guru->password = $data['password'];
            }
            $guru->save();
        });

        return $this->sukses('guru.index', 'Data guru berhasil diperbarui.', 'save_teacher');
    }

    public function destroy(int $id): RedirectResponse
    {
        $guru = Guru::find($id) ?? throw new GagalProses('Data guru tidak ditemukan.', 'delete_teacher');

        foreach (['kelas' => 'wali_kelas_id', 'jadwal_pelajaran' => 'guru_id', 'jadwal_piket_guru' => 'guru_id', 'pelanggaran_siswa' => 'guru_piket_id'] as $tabel => $kolom) {
            if (DB::table($tabel)->where($kolom, $id)->exists()) {
                throw new GagalProses('Guru masih terhubung ke data '.str_replace('_', ' ', $tabel).'. Ubah relasi tersebut sebelum menghapus guru.', 'delete_teacher');
            }
        }
        $guru->delete();

        return $this->sukses('guru.index', 'Data guru berhasil dihapus.', 'delete_teacher');
    }

    private function validasi(Request $request, ?Guru $guru = null): array
    {
        $id = $guru?->getKey();

        return $request->validate([
            'nip' => ['required', 'string', 'max:20', Rule::unique('guru', 'nip')->ignore($id, 'guru_id')],
            'nama_guru' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', new UsernameTersedia('guru', $id)],
            'password' => $guru ? ['nullable', 'string', 'min:10'] : ['required', 'string', 'min:10'],
            'email' => ['nullable', 'email', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah digunakan oleh guru lain.',
            'nama_guru.required' => 'Nama guru wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password akun minimal 10 karakter.',
            'password.min' => 'Password minimal 10 karakter.',
        ]);
    }
}
