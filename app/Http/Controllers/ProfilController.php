<?php

namespace App\Http\Controllers;

use App\Rules\UsernameTersedia;
use App\Support\Akun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** Semua pengguna: mengatur profil (nama, username, password, foto). */
class ProfilController extends Controller
{
    public function edit(Akun $akun): View
    {
        return view('profil.edit', ['user' => $akun->user()]);
    }

    public function update(Request $request, Akun $akun): RedirectResponse
    {
        $user = $akun->user();

        $data = $request->validate([
            'nama_pengguna' => ['required', 'string', 'max:100'],
            'username_pengguna' => ['required', 'string', 'max:50', new UsernameTersedia($akun->tipe(), $akun->id())],
            'password_baru' => ['nullable', 'string', 'min:10'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'nama_pengguna.required' => 'Nama wajib diisi.',
            'nama_pengguna.max' => 'Nama maksimal 100 karakter.',
            'username_pengguna.required' => 'Username wajib diisi.',
            'username_pengguna.max' => 'Username maksimal 50 karakter.',
            'password_baru.min' => 'Password baru minimal 10 karakter.',
            'foto_profil.image' => 'File foto tidak valid.',
            'foto_profil.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'foto_profil.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $user->{$user::KOLOM_NAMA} = $data['nama_pengguna'];
        $user->username = $data['username_pengguna'];
        if (! empty($data['password_baru'])) {
            $user->password = $data['password_baru'];
        }

        $fotoLama = $user->foto_profil;
        if ($request->hasFile('foto_profil')) {
            $user->foto_profil = $request->file('foto_profil')->store('profiles', 'public');
        }
        $user->save();

        if ($request->hasFile('foto_profil') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()->route('profil.edit')->with('notice', [
            'message' => 'Profil berhasil diperbarui.',
            'type' => 'success',
            'action' => 'save_profile',
        ]);
    }
}
