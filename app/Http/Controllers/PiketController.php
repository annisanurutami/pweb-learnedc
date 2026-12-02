<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\JadwalPiketGuru;
use App\Models\JadwalPiketMurid;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Support\Akun;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Jadwal piket. Admin Utama mengelola jadwal piket guru; Guru Mapel/Guru Piket melihat jadwal piket guru;
 * Wali Kelas melihat jadwal piket guru dan mengatur piket siswa di kelasnya.
 */
class PiketController extends Controller
{
    public function index(Request $request, Akun $akun): View
    {
        $admin = $akun->adalah(Akun::ADMIN);
        $wali = $akun->adalah(Akun::WALI);

        $data = [
            'admin' => $admin, 'wali' => $wali,
            'piketGuru' => JadwalPiketGuru::with('guru')->urutHari()->get(),
            'saya' => $akun->id(),
            'ubahGuru' => null, 'guru' => collect(),
            'piketKelas' => collect(), 'kelasSiswa' => collect(), 'siswaKelas' => collect(), 'ubahKelas' => null,
        ];

        if ($admin) {
            $data['guru'] = Guru::orderBy('nama_guru')->get();
            $data['ubahGuru'] = $request->integer('edit_teacher_duty') ? JadwalPiketGuru::find($request->integer('edit_teacher_duty')) : null;
        }

        if ($admin || $wali) {
            $id = $akun->id();
            $kelas = Kelas::with(['tingkat', 'jurusan'])->orderBy('nama_kelas');
            $piketKelas = JadwalPiketMurid::with('siswa.kelas')->urutHari();

            if (! $admin) {
                $kelas->where('wali_kelas_id', $id);
                $piketKelas->whereHas('siswa.kelas', fn ($k) => $k->where('wali_kelas_id', $id));
            }

            $data['kelasSiswa'] = $kelas->get();
            $data['siswaKelas'] = Siswa::query()->whereIn('kelas_id', $data['kelasSiswa']->pluck('kelas_id'))
                ->orderBy('nama_siswa')->get();
            $data['piketKelas'] = $piketKelas->get();
            $data['ubahKelas'] = $request->integer('edit_class_duty')
                ? $data['piketKelas']->firstWhere('piket_murid_id', $request->integer('edit_class_duty')) : null;
        }

        return view('modul.piket', $data);
    }
}
