<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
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
        $peranTersimpan = DB::table('guru_peran')->get()->groupBy('guru_id')->map(fn ($r) => $r->pluck('peran')->all());
        $wali = Kelas::whereNotNull('wali_kelas_id')->pluck('wali_kelas_id')->all();

        $peranGuru = $daftar->mapWithKeys(fn ($g) => [$g->guru_id => array_values(array_filter(array_merge(
            $peranTersimpan->get($g->guru_id, []),
            in_array($g->guru_id, $wali) ? ['Wali Kelas'] : []
        )))]);

        $ubah = $request->integer('edit_guru') ? Guru::find($request->integer('edit_guru')) : null;
        $peranUbah = $ubah ? $peranTersimpan->get($ubah->guru_id, []) : ['Guru Mapel'];

        $ringkas = [
            'Guru Mapel' => $peranGuru->filter(fn ($p) => in_array('Guru Mapel', $p))->count(),
            'Guru Piket' => $peranGuru->filter(fn ($p) => in_array('Guru Piket', $p))->count(),
            'Wali Kelas' => $peranGuru->filter(fn ($p) => in_array('Wali Kelas', $p))->count(),
        ];

        return view('modul.guru', compact('daftar', 'peranGuru', 'ubah', 'peranUbah', 'ringkas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $peran = $data['peran'] ?: ['Guru Mapel'];

        DB::transaction(function () use ($data, $peran) {
            $guru = Guru::create([
                'nip' => $data['nip'], 'nama_guru' => $data['nama_guru'], 'username' => $data['username'],
                'password' => $data['password'], 'email' => $data['email'] ?? null, 'no_hp' => $data['no_hp'] ?? null,
            ]);
            $guru->simpanPeran($peran);
        });

        return $this->sukses('guru.index', 'Akun guru berhasil dibuat.', 'save_teacher');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $guru = Guru::find($id) ?? throw new GagalProses('Data guru tidak ditemukan.', 'save_teacher');
        $data = $this->validasi($request, $guru);

        $lama = $guru->peranTersimpan();
        $baru = $data['peran'];
        $wali = Kelas::where('wali_kelas_id', $id)->exists();

        if (! $baru && ! $wali) {
            throw new GagalProses('Pilih minimal satu peran (Guru Mapel atau Guru Piket), atau tugaskan guru sebagai wali kelas.', 'save_teacher');
        }
        if (in_array('Guru Mapel', $lama) && ! in_array('Guru Mapel', $baru)
            && DB::table('jadwal_pelajaran')->where('guru_id', $id)->exists()) {
            throw new GagalProses('Peran Guru Mapel tidak dapat dihapus karena masih dipakai jadwal KBM.', 'save_teacher');
        }
        if (in_array('Guru Piket', $lama) && ! in_array('Guru Piket', $baru)
            && (DB::table('jadwal_piket_guru')->where('guru_id', $id)->exists()
                || DB::table('pelanggaran_siswa')->where('guru_piket_id', $id)->exists())) {
            throw new GagalProses('Peran Guru Piket tidak dapat dihapus karena masih dipakai jadwal piket atau catatan pelanggaran.', 'save_teacher');
        }

        DB::transaction(function () use ($guru, $data, $baru) {
            $guru->fill([
                'nip' => $data['nip'], 'nama_guru' => $data['nama_guru'], 'username' => $data['username'],
                'email' => $data['email'] ?? null, 'no_hp' => $data['no_hp'] ?? null,
            ]);
            if (! empty($data['password'])) {
                $guru->password = $data['password'];
            }
            $guru->save();
            $guru->simpanPeran($baru);
        });

        return $this->sukses('guru.index', 'Data guru berhasil diperbarui.', 'save_teacher');
    }

    public function destroy(int $id): RedirectResponse
    {
        $guru = Guru::find($id) ?? throw new GagalProses('Data guru tidak ditemukan.', 'delete_teacher');

        foreach (['kelas' => 'wali_kelas_id', 'jadwal_pelajaran' => 'guru_id', 'jadwal_piket_guru' => 'guru_id', 'pelanggaran_siswa' => 'guru_piket_id'] as $tabel => $kolom) {
            if (DB::table($tabel)->where($kolom, $id)->exists()) {
                throw new GagalProses('Guru masih terhubung ke data ' . str_replace('_', ' ', $tabel) . '. Ubah relasi tersebut sebelum menghapus guru.', 'delete_teacher');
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
            'peran' => ['nullable', 'array'],
            'peran.*' => ['in:Guru Mapel,Guru Piket'],
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah digunakan oleh guru lain.',
            'nama_guru.required' => 'Nama guru wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password akun minimal 10 karakter.',
            'password.min' => 'Password minimal 10 karakter.',
        ]) + ['peran' => []];
    }
}
