<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\GagalProses;
use App\Http\Controllers\Concerns\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Rules\UsernameTersedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    use Notifikasi;

    public function index(Request $request): View
    {
        $aktif = TahunAjaran::aktif();
        $siswa = Siswa::with(['kelas.tingkat', 'kelas.jurusan', 'tahunAjaran'])->orderBy('nama_siswa')->get();
        $grup = $siswa->groupBy(fn ($s) => $s->tahunAjaran->tahun_ajaran ?? 'Belum ditentukan')
            ->map(fn ($g) => $g->groupBy(fn ($s) => $s->kelas?->jurusan?->nama_jurusan ?? 'Tanpa jurusan'));

        $kelas = Kelas::with(['tingkat', 'jurusan'])->get()->sortBy(fn ($k) => [$k->tingkat->urutan ?? 0, $k->nama_kelas]);
        $ubah = $request->integer('edit_siswa') ? Siswa::with('tahunAjaran')->find($request->integer('edit_siswa')) : null;

        $pilihanTahun = TahunAjaran::pilihan($aktif->tahun_ajaran);
        if ($ubah?->tahunAjaran && ! in_array($ubah->tahunAjaran->tahun_ajaran, $pilihanTahun, true)) {
            $pilihanTahun[] = $ubah->tahunAjaran->tahun_ajaran;
        }

        return view('modul.siswa', [
            'siswa' => $siswa, 'grup' => $grup, 'kelas' => $kelas, 'ubah' => $ubah, 'aktif' => $aktif,
            'pilihanTahun' => $pilihanTahun,
            'jumlahL' => $siswa->where('jenis_kelamin', 'L')->count(),
            'jumlahP' => $siswa->where('jenis_kelamin', 'P')->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $ta = $this->tahunAjaran($data, null);

        Siswa::create([
            'nisn' => $data['nisn'], 'nama_siswa' => $data['nama_siswa'], 'username' => $data['username'],
            'password' => $data['password'], 'jenis_kelamin' => $data['jenis_kelamin'],
            'kelas_id' => $data['kelas_id'], 'tahun_ajaran_id' => $ta->tahun_ajaran_id,
        ]);

        return $this->sukses('siswa.index', 'Data siswa berhasil ditambahkan.', 'save_student');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $siswa = Siswa::with('tahunAjaran')->find($id) ?? throw new GagalProses('Data siswa tidak ditemukan.', 'save_student');
        $data = $this->validasi($request, $siswa);
        $ta = $this->tahunAjaran($data, $siswa);

        $siswa->fill([
            'nisn' => $data['nisn'], 'nama_siswa' => $data['nama_siswa'], 'username' => $data['username'],
            'jenis_kelamin' => $data['jenis_kelamin'], 'kelas_id' => $data['kelas_id'], 'tahun_ajaran_id' => $ta->tahun_ajaran_id,
        ]);
        if (! empty($data['password'])) {
            $siswa->password = $data['password'];
        }
        $siswa->save();

        return $this->sukses('siswa.index', 'Data siswa berhasil diperbarui.', 'save_student');
    }

    public function destroy(int $id): RedirectResponse
    {
        $siswa = Siswa::find($id) ?? throw new GagalProses('Data siswa tidak ditemukan.', 'delete_student');
        $siswa->delete(); // presensi, nilai, piket, pelanggaran, prestasi ikut terhapus (cascade)

        return $this->sukses('siswa.index', 'Data siswa berhasil dihapus beserta data akademik terkait.', 'delete_student');
    }

    private function validasi(Request $request, ?Siswa $siswa = null): array
    {
        $id = $siswa?->getKey();

        return $request->validate([
            'nisn' => ['required', 'regex:/^\d{1,10}$/', Rule::unique('siswa', 'nisn')->ignore($id, 'siswa_id')],
            'nama_siswa' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', new UsernameTersedia('siswa', $id)],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'kelas_id' => ['required', 'exists:kelas,kelas_id'],
            'tahun_ajaran' => ['required', 'string', 'max:10'],
            'semester' => ['required', 'in:Ganjil,Genap'],
            'password' => $siswa ? ['nullable', 'string', 'min:10'] : ['required', 'string', 'min:10'],
        ], [
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.regex' => 'NISN hanya boleh berisi angka (maksimal 10 digit).',
            'nisn.unique' => 'NISN sudah digunakan oleh siswa lain.',
            'nama_siswa.required' => 'Nama siswa wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
            'kelas_id.required' => 'Pilih kelas dari data kelas yang tersedia.',
            'kelas_id.exists' => 'Pilih kelas dari data kelas yang tersedia.',
            'semester.in' => 'Pilih semester yang valid.',
            'password.required' => 'Password akun minimal 10 karakter.',
            'password.min' => 'Password minimal 10 karakter.',
        ]);
    }

    /** Tahun ajaran harus salah satu dari tiga pilihan terakhir (atau yang sudah dimiliki siswa). */
    private function tahunAjaran(array $data, ?Siswa $siswa): TahunAjaran
    {
        $pilihan = TahunAjaran::pilihan(TahunAjaran::aktif()->tahun_ajaran);
        $sendiri = $siswa?->tahunAjaran?->tahun_ajaran;

        if (! in_array($data['tahun_ajaran'], $pilihan, true) && $data['tahun_ajaran'] !== $sendiri) {
            throw new GagalProses('Pilih tahun ajaran dari tiga pilihan yang tersedia.', 'save_student');
        }

        return TahunAjaran::firstOrCreate(
            ['tahun_ajaran' => $data['tahun_ajaran'], 'semester' => $data['semester']],
            ['status_aktif' => false]
        );
    }
}
