<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Guru;
use App\Models\Siswa;
use App\Rules\UsernameTersedia;
use App\Support\Akun;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    /**
     * Langkah 2-4 alur: sesi aktif -> dashboard; selain itu cek kesiapan database;
     * bila belum ada akun sama sekali tampilkan formulir Setup Admin Utama, bila sudah ada tampilkan Login.
     */
    public function tampilLogin(): View|RedirectResponse
    {
        $status = $this->statusDatabase();

        if ($status['siap'] && app(Akun::class)->tipe() !== null) {
            return redirect()->route('beranda');
        }

        return view('auth.login', $status);
    }

    /** Langkah 5-7 alur: cari akun, periksa password, buat sesi, tentukan peran. */
    public function masuk(Request $request): RedirectResponse
    {
        $status = $this->statusDatabase();
        if (! $status['siap']) {
            return back()->withErrors(['login' => $status['pesan']]);
        }

        $pesanWajib = 'Username, NIP, atau NISN dan password wajib diisi.';
        $data = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => $pesanWajib,
            'password.required' => $pesanWajib,
        ]);

        $kunci = Str::lower($data['username']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            $detik = RateLimiter::availableIn($kunci);

            return back()->withInput($request->only('username'))
                ->withErrors(['login' => "Terlalu banyak percobaan login. Coba lagi dalam {$detik} detik."]);
        }

        $ditemukan = $this->cariAkun($data['username']);

        if ($ditemukan === null || ! $this->passwordCocok($data['password'], (string) $ditemukan[1]->password)) {
            RateLimiter::hit($kunci, 60);

            return back()->withInput($request->only('username'))
                ->withErrors(['login' => 'Username/NIP/NISN atau password salah.']);
        }

        [$guard, $user] = $ditemukan;
        $akun = app(Akun::class);

        $akun->keluarSemua();
        Auth::guard($guard)->login($user);
        $request->session()->regenerate();
        $request->session()->forget('peran_aktif');
        $akun->reset();

        $peran = $akun->peranTersedia();
        if ($peran === []) {
            $akun->keluarSemua();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['login' => 'Peran akun belum dikonfigurasi dengan benar. Hubungi Admin Utama.']);
        }

        RateLimiter::clear($kunci);

        // Satu peran: langsung aktif. Beberapa peran: pengguna memilih di halaman Pilih Peran.
        if (count($peran) === 1) {
            session(['peran_aktif' => $peran[0]]);
        }

        return redirect()->route('beranda');
    }

    /** Langkah 4 alur: pengguna mengisi nama, username, password (min. 10 karakter) -> akun Admin Utama + sesi login. */
    public function setupAdmin(Request $request): RedirectResponse
    {
        $status = $this->statusDatabase();
        if (! $status['siap']) {
            return back()->withErrors(['login' => $status['pesan']]);
        }
        if (! $status['perluSetup']) {
            return redirect()->route('login')->withErrors([
                'login' => 'Setup awal sudah dikunci karena akun sekolah telah tersedia. Silakan masuk dengan akun yang ada.',
            ]);
        }

        $data = $request->validate([
            'nama_admin' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', new UsernameTersedia()],
            'email' => ['nullable', 'email', 'max:100'],
            'password' => ['required', 'string', 'min:10'],
        ], [
            'nama_admin.required' => 'Nama Admin Utama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 10 karakter.',
            'email.email' => 'Format email tidak valid.',
        ]);

        try {
            $admin = Admin::create([
                'nama_admin' => $data['nama_admin'],
                'username' => $data['username'],
                'email' => $data['email'] ?? null,
                'password' => $data['password'],
            ]);
        } catch (QueryException $e) {
            report($e);

            return back()->withInput($request->except('password'))
                ->withErrors(['login' => 'Akun admin gagal dibuat. Pastikan username belum digunakan.']);
        }

        $akun = app(Akun::class);
        $akun->keluarSemua();
        Auth::guard('admin')->login($admin);
        $request->session()->regenerate();
        session(['peran_aktif' => Akun::ADMIN]);
        $akun->reset();

        return redirect()->route('beranda');
    }

    public function keluar(Request $request): RedirectResponse
    {
        app(Akun::class)->keluarSemua();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /** Langkah 3-4 alur: kesiapan database (koneksi + skema) dan ketersediaan akun sekolah. */
    private function statusDatabase(): array
    {
        try {
            DB::connection()->getPdo();
        } catch (Throwable $e) {
            report($e);

            return ['siap' => false, 'perluSetup' => false,
                'pesan' => 'Database tidak dapat dihubungi. Periksa koneksi pada berkas .env (DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD).'];
        }

        try {
            foreach (['admin', 'guru', 'siswa'] as $tabel) {
                if (! Schema::hasTable($tabel)) {
                    return ['siap' => false, 'perluSetup' => false,
                        'pesan' => 'Skema database belum lengkap. Jalankan "php artisan migrate" lalu muat ulang halaman ini.'];
                }
            }
            $total = Admin::count() + Guru::count() + Siswa::count();
        } catch (Throwable $e) {
            report($e);

            return ['siap' => false, 'perluSetup' => false,
                'pesan' => 'Skema database tidak dapat dibaca. Pastikan migrasi sudah dijalankan.'];
        }

        return ['siap' => true, 'perluSetup' => $total === 0, 'pesan' => null];
    }

    /** Admin: username. Guru: username atau NIP. Siswa: username atau NISN. */
    private function cariAkun(string $identitas): ?array
    {
        $pencari = [
            'admin' => fn () => Admin::where('username', $identitas)->first(),
            'guru' => fn () => Guru::where('username', $identitas)->orWhere('nip', $identitas)->first(),
            'siswa' => fn () => Siswa::where('username', $identitas)->orWhere('nisn', $identitas)->first(),
        ];

        foreach ($pencari as $guard => $cari) {
            if ($user = $cari()) {
                return [$guard, $user];
            }
        }

        return null;
    }

    private function passwordCocok(string $polos, string $hash): bool
    {
        try {
            return Hash::check($polos, $hash);
        } catch (\RuntimeException) {
            return false; // hash bukan bcrypt/argon yang dikenali
        }
    }
}
