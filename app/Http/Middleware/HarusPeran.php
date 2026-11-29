<?php

namespace App\Http\Middleware;

use App\Support\Akun;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Penggunaan: ->middleware('peran:Admin Utama') atau ->middleware('peran:Guru Mapel,Wali Kelas'). */
class HarusPeran
{
    public function handle(Request $request, Closure $next, string ...$peran): Response
    {
        if (! in_array(app(Akun::class)->peranAktif(), $peran, true)) {
            abort(403, 'Anda tidak berhak mengakses halaman ini dengan peran aktif saat ini.');
        }

        return $next($request);
    }
}
