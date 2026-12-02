<?php

use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\JenisPelanggaranController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\PiketGuruController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TingkatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\Guru\NilaiController;
use App\Http\Controllers\Guru\PelanggaranController;
use App\Http\Controllers\Guru\PiketKelasController;
use App\Http\Controllers\Guru\PresensiController;
use App\Http\Controllers\Guru\PrestasiController;
use App\Http\Controllers\PeranController;
use App\Http\Controllers\PiketController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Siswa\PortalSiswaController;
use Illuminate\Support\Facades\Route;

/*
| 1-2. Halaman awal mengarahkan pengguna ke aplikasi; sesi diperiksa oleh middleware "akun".
|      Belum login -> halaman Login; sudah login -> dashboard.
*/
Route::get('/', fn () => redirect()->route('beranda'));

// 3-6. Kesiapan database, Setup Admin Utama, dan Login.
Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'masuk'])->name('login.proses');
Route::post('/setup-admin', [AuthController::class, 'setupAdmin'])->name('setup.admin');

// 10. Logout menghapus sesi dan kembali ke halaman Login.
Route::post('/logout', [AuthController::class, 'keluar'])->name('logout');

Route::middleware('akun')->group(function () {
    // 7. Guru dengan beberapa peran memilih / berpindah peran aktif.
    Route::get('/pilih-peran', [PeranController::class, 'pilih'])->name('peran.pilih');
    Route::post('/peran', [PeranController::class, 'simpan'])->name('peran.simpan');

    // 8. Dashboard dan menu sesuai peran. Semua pengguna: dashboard & profil.
    Route::get('/beranda', BerandaController::class)->name('beranda');
    Route::get('/pengaturan', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/pengaturan', [ProfilController::class, 'update'])->name('profil.update');

    // Halaman yang dipakai lebih dari satu peran (isi disesuaikan di controller).
    Route::get('/kelas', [KelasController::class, 'index'])->middleware('peran:Admin Utama,Wali Kelas')->name('kelas.index');
    Route::get('/jadwal', [JadwalController::class, 'index'])->middleware('peran:Admin Utama,Guru Mapel')->name('jadwal.index');
    Route::get('/piket', [PiketController::class, 'index'])->middleware('peran:Admin Utama,Guru Mapel,Guru Piket,Wali Kelas')->name('piket.index');

    // 9. Admin Utama: tambah / edit / hapus data master (validasi input + hak akses).
    Route::middleware('peran:Admin Utama')->group(function () {
        Route::resource('guru', GuruController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['guru' => 'id']);
        Route::resource('siswa', SiswaController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['siswa' => 'id']);
        Route::resource('kelas', KelasController::class)->only(['store', 'update', 'destroy'])->parameters(['kelas' => 'id']);
        Route::resource('mapel', MapelController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['mapel' => 'id']);
        Route::resource('jadwal', JadwalController::class)->only(['store', 'update', 'destroy'])->parameters(['jadwal' => 'id']);
        Route::resource('piket-guru', PiketGuruController::class)->only(['store', 'update', 'destroy'])->parameters(['piket-guru' => 'id']);
        Route::resource('pengumuman', PengumumanController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['pengumuman' => 'id']);
        Route::resource('jenis-pelanggaran', JenisPelanggaranController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['jenis-pelanggaran' => 'id']);
        Route::resource('tingkat', TingkatController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['tingkat' => 'id']);
        Route::resource('jurusan', JurusanController::class)->only(['store', 'update', 'destroy'])->parameters(['jurusan' => 'id']);
    });

    // Semua guru yang relevan dapat melihat daftar; hanya Piket dan Wali yang dapat mengubah.
    Route::resource('presensi', PresensiController::class)->only('index')
        ->parameters(['presensi' => 'id'])
        ->middleware('peran:Guru Mapel,Guru Piket,Wali Kelas');
    Route::resource('presensi', PresensiController::class)->only(['store', 'update', 'destroy'])
        ->parameters(['presensi' => 'id'])
        ->middleware('peran:Guru Piket,Wali Kelas');
    Route::post('presensi/{id}/setujui', [PresensiController::class, 'setujui'])->name('presensi.setujui')
        ->middleware('peran:Wali Kelas');

    Route::middleware('peran:Guru Mapel,Wali Kelas')->group(function () {
        Route::resource('nilai', NilaiController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['nilai' => 'id']);
    });

    // Guru Piket (catatan ketertiban) & Wali Kelas (catatan BK kelas).
    Route::middleware('peran:Guru Piket,Wali Kelas')->group(function () {
        Route::resource('pelanggaran', PelanggaranController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['pelanggaran' => 'id']);
    });

    // Wali Kelas: piket siswa dan prestasi.
    Route::middleware('peran:Wali Kelas')->group(function () {
        Route::resource('prestasi', PrestasiController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['prestasi' => 'id']);
    });
    Route::resource('piket-kelas', PiketKelasController::class)
        ->only(['store', 'update', 'destroy'])
        ->parameters(['piket-kelas' => 'id'])
        ->middleware('peran:Admin Utama,Wali Kelas');

    // Siswa: portal baca-saja untuk data miliknya.
    Route::middleware('peran:Siswa')->prefix('saya')->name('saya.')->controller(PortalSiswaController::class)->group(function () {
        Route::get('jadwal', 'jadwal')->name('jadwal');
        Route::get('nilai', 'nilai')->name('nilai');
        Route::get('presensi', 'presensi')->name('presensi');
        Route::get('pengumuman', 'pengumuman')->name('pengumuman');
        Route::get('piket', 'piket')->name('piket');
        Route::get('prestasi', 'prestasi')->name('prestasi');
        Route::get('bk', 'bk')->name('bk');
    });
});
