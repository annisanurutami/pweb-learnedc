<?php

namespace App\Http\Middleware;

use App\Support\Akun;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Alur: web memeriksa sesi login. Belum login -> halaman Login.
 * Guru dengan beberapa peran wajib memilih peran aktif sebelum membuka dashboard.
 */
class WajibLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $akun = app(Akun::class);

        if ($akun->tipe() === null) {
            return redirect()->route('login');
        }

        $peran = $akun->peranTersedia();
        if ($peran === []) {
            $akun->keluarSemua();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['login' => 'Peran akun belum dikonfigurasi dengan benar. Hubungi Admin Utama.']);
        }

        if (count($peran) > 1
            && ! in_array(session('peran_aktif'), $peran, true)
            && ! $request->routeIs('peran.*', 'logout')) {
            return redirect()->route('peran.pilih');
        }

        View::share('akun', $akun);

        return $next($request);
    }
}
