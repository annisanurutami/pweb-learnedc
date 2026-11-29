<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\JadwalPelajaran;
use App\Models\Jurusan;
use App\Models\MataPelajaran;
use App\Models\TingkatKelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MapelController extends Controller
{
    use Notifikasi;

    public function index(Request $request): View
    {
        $daftar = MataPelajaran::with(['tingkat', 'jurusan'])->orderBy('nama_mapel')->get();
        $ubah = $request->integer('edit_mapel') ? MataPelajaran::with(['tingkat', 'jurusan'])->find($request->integer('edit_mapel')) : null;

        return view('modul.mapel', [
            'daftar' => $daftar, 'ubah' => $ubah,
            'jurusan' => Jurusan::orderBy('nama_jurusan')->get(),
            'tingkat' => TingkatKelas::orderBy('urutan')->get(),
            'jurusanDipilih' => $ubah ? $ubah->jurusan->pluck('jurusan_id')->all() : [],
            'tingkatDipilih' => $ubah ? $ubah->tingkat->pluck('tingkat_kelas_id')->all() : [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $mapel = MataPelajaran::create(['kode_mapel' => MataPelajaran::buatKode(), 'nama_mapel' => $data['nama_mapel']]);
            $mapel->tingkat()->sync($data['tingkat_kelas_ids']);
            $mapel->jurusan()->sync($data['jurusan_ids']);
        });

        return $this->sukses('mapel.index', 'Mata pelajaran berhasil ditambahkan.', 'save_mapel');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $mapel = MataPelajaran::find($id) ?? throw new GagalProses('Data mata pelajaran tidak ditemukan.', 'save_mapel');
        $data = $this->validasi($request);

        // Tingkat/jurusan tidak boleh dilepas selama masih dipakai jadwal KBM.
        foreach (JadwalPelajaran::with('kelas')->where('mapel_id', $id)->get() as $jadwal) {
            if (! in_array($jadwal->kelas->tingkat_kelas_id, array_map('intval', $data['tingkat_kelas_ids']), true)) {
                throw new GagalProses('Tingkat mata pelajaran tidak dapat dihapus selama masih dipakai jadwal KBM.', 'save_mapel');
            }
            if ($jadwal->kelas->jurusan_id && ! in_array($jadwal->kelas->jurusan_id, array_map('intval', $data['jurusan_ids']), true)) {
                throw new GagalProses('Jurusan mata pelajaran tidak dapat dihapus selama masih dipakai jadwal KBM.', 'save_mapel');
            }
        }

        DB::transaction(function () use ($mapel, $data) {
            $mapel->update(['nama_mapel' => $data['nama_mapel']]);
            $mapel->tingkat()->sync($data['tingkat_kelas_ids']);
            $mapel->jurusan()->sync($data['jurusan_ids']);
        });

        return $this->sukses('mapel.index', 'Data mata pelajaran berhasil diperbarui.', 'save_mapel');
    }

    public function destroy(int $id): RedirectResponse
    {
        $mapel = MataPelajaran::find($id) ?? throw new GagalProses('Data mata pelajaran tidak valid.', 'delete_mapel');

        if (DB::table('jadwal_pelajaran')->where('mapel_id', $id)->exists()) {
            throw new GagalProses('Mata pelajaran masih digunakan pada jadwal KBM.', 'delete_mapel');
        }
        $mapel->delete();

        return $this->sukses('mapel.index', 'Mata pelajaran berhasil dihapus.', 'delete_mapel');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_mapel' => ['required', 'string', 'max:100'],
            'tingkat_kelas_ids' => ['required', 'array', 'size:1'],
            'tingkat_kelas_ids.*' => ['exists:tingkat_kelas,tingkat_kelas_id'],
            'jurusan_ids' => ['required', 'array', 'min:1'],
            'jurusan_ids.*' => ['exists:jurusan,jurusan_id'],
        ], [
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'tingkat_kelas_ids.required' => 'Pilih tepat satu tingkat kelas yang valid untuk mata pelajaran.',
            'tingkat_kelas_ids.size' => 'Pilih tepat satu tingkat kelas yang valid untuk mata pelajaran.',
            'tingkat_kelas_ids.*.exists' => 'Pilihan tingkat kelas tidak valid.',
            'jurusan_ids.required' => 'Pilih sedikitnya satu jurusan untuk mata pelajaran.',
            'jurusan_ids.min' => 'Pilih sedikitnya satu jurusan untuk mata pelajaran.',
            'jurusan_ids.*.exists' => 'Pilihan jurusan tidak valid.',
        ]);
    }
}
