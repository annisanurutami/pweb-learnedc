<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\RedirectResponse;

trait Notifikasi
{
    /** Redirect ke rute (halaman daftar) disertai toast sukses. */
    protected function sukses(string $rute, string $pesan, string $aksi, array $parameter = []): RedirectResponse
    {
        return redirect()->route($rute, $parameter)->with('notice', [
            'message' => $pesan,
            'type' => 'success',
            'action' => $aksi,
        ]);
    }
}
