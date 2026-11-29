@extends('layouts.app')
@section('judul', 'Pengaturan')
@section('modul', 'pengaturan')
@section('ikon', 'fa-gear')
@section('isi')
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">AKUN SAYA</span><h2>Pengaturan Profil</h2></div></div>
        <x-form-simpan :url="route('profil.update')" aksi="save_profile" :ubah="true" :berkas="true" kelas="form-grid one-column profile-settings-form">
            <div class="profile-settings-photo">
                <div class="profile-settings-avatar" id="profilePhotoPreview">@if($akun->fotoUrl())<img src="{{ $akun->fotoUrl() }}" alt="Foto profil saat ini">@else{{ mb_strtoupper(mb_substr($akun->nama(), 0, 1)) }}@endif</div>
                <div><strong>Foto profil</strong><small>JPG, PNG, atau WebP · Maksimal 5 MB</small></div>
            </div>
            <label class="field"><span>Ganti foto profil</span><input id="profilePhotoInput" name="foto_profil" type="file" accept="image/jpeg,image/png,image/webp"></label>
            <x-isian label="Nama tampilan" name="nama_pengguna" :nilai="$user->nama" maxlength="100" />
            <x-isian label="Username" name="username_pengguna" :nilai="$user->username" maxlength="50" autocomplete="username" />
            <x-isian label="Password baru (opsional)" name="password_baru" type="password" :wajib="false" minlength="10" autocomplete="new-password" placeholder="Kosongkan jika tidak ingin mengganti password" />
            <p class="form-note">Username harus unik. Password baru minimal 10 karakter. Foto lama akan dihapus setelah foto baru berhasil disimpan.</p>
            <button class="button primary" type="submit">Simpan perubahan profil</button>
        </x-form-simpan>
    </section>
@endsection
