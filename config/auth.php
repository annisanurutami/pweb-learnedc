<?php

use App\Models\Admin;
use App\Models\Guru;
use App\Models\Siswa;

/*
| Tiga tabel akun (admin, guru, siswa) dengan tiga guard sesi terpisah.
| Login dilakukan lewat satu formulir (username/NIP/NISN) pada AuthController.
*/

return [

    'defaults' => [
        'guard' => 'admin',
    ],

    'guards' => [
        'admin' => ['driver' => 'session', 'provider' => 'admin'],
        'guru' => ['driver' => 'session', 'provider' => 'guru'],
        'siswa' => ['driver' => 'session', 'provider' => 'siswa'],
    ],

    'providers' => [
        'admin' => ['driver' => 'eloquent', 'model' => Admin::class],
        'guru' => ['driver' => 'eloquent', 'model' => Guru::class],
        'siswa' => ['driver' => 'eloquent', 'model' => Siswa::class],
    ],

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
