<?php

namespace App\Http\Controllers;

use App\Exceptions\GagalProses;
use App\Support\Akun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Guru dengan beberapa peran memilih peran aktif (setelah login) atau berpindah peran tanpa membuat akun baru. */
class PeranController extends Controller
{
    public function pilih(Akun $akun): View|RedirectResponse
    {
        if (count($akun->peranTersedia()) < 2) {
            return redirect()->route('beranda');
        }

        return view('auth.pilih-peran', ['peran' => $akun->peranTersedia(), 'aktif' => session('peran_aktif')]);
    }

    public function simpan(Request $request, Akun $akun): RedirectResponse
    {
        $dipilih = (string) $request->input('active_role', '');

        if (! in_array($dipilih, $akun->peranTersedia(), true)) {
            throw new GagalProses('Peran yang dipilih tidak tersedia untuk akun ini.', 'switch_role');
        }

        session(['peran_aktif' => $dipilih]);
        $request->session()->regenerate();

        return redirect()->route('beranda')->with('notice', [
            'message' => 'Yeay! Sekarang kamu masuk ke mode ' . (Akun::LABEL_PERAN[$dipilih] ?? $dipilih) . '.',
            'type' => 'success',
            'action' => 'switch_role',
        ]);
    }
}
