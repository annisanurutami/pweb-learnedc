<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PDOException;

/**
 * Konteks akun yang sedang login. Sistem memiliki tiga tabel akun (admin, guru, siswa)
 * yang masing-masing memakai guard sesi sendiri. Kelas ini didaftarkan sebagai "scoped"
 * sehingga hanya hidup selama satu request.
 */
class Akun
{
    public const ADMIN = 'Admin Utama';
    public const MAPEL = 'Guru Mapel';
    public const PIKET = 'Guru Piket';
    public const WALI = 'Wali Kelas';
    public const SISWA = 'Siswa';

    public const GUARDS = ['admin', 'guru', 'siswa'];

    public const LABEL_PERAN = [
        self::ADMIN => 'Admin Utama',
        self::MAPEL => 'Guru Mata Pelajaran',
        self::PIKET => 'Guru Piket',
        self::WALI => 'Wali Kelas',
        self::SISWA => 'Siswa',
    ];

    private bool $tipeDimuat = false;
    private ?string $tipe = null;
    private ?array $peran = null;

    /** Kosongkan memo (dipakai setelah login/logout dalam request yang sama). */
    public function reset(): void
    {
        $this->tipeDimuat = false;
        $this->tipe = null;
        $this->peran = null;
    }

    /** 'admin' | 'guru' | 'siswa' | null bila belum login (atau database tidak dapat dihubungi). */
    public function tipe(): ?string
    {
        if ($this->tipeDimuat) {
            return $this->tipe;
        }
        $this->tipeDimuat = true;

        try {
            foreach (self::GUARDS as $guard) {
                if (Auth::guard($guard)->check()) {
                    return $this->tipe = $guard;
                }
            }
        } catch (QueryException|PDOException) {
            // Database tidak tersedia: perlakukan sebagai belum login.
        }

        return $this->tipe = null;
    }

    public function user()
    {
        $tipe = $this->tipe();

        return $tipe ? Auth::guard($tipe)->user() : null;
    }

    public function id(): int
    {
        return (int) $this->user()?->getKey();
    }

    public function nama(): string
    {
        return (string) ($this->user()?->nama ?? 'Pengguna');
    }

    public function fotoUrl(): ?string
    {
        $foto = $this->user()?->foto_profil;

        return $foto ? Storage::disk('public')->url($foto) : null;
    }

    /** Seluruh peran yang dimiliki akun ini. */
    public function peranTersedia(): array
    {
        if ($this->peran !== null) {
            return $this->peran;
        }

        return $this->peran = match ($this->tipe()) {
            'admin' => [self::ADMIN],
            'siswa' => [self::SISWA],
            'guru' => $this->user()->semuaPeran(),
            default => [],
        };
    }

    /** Peran aktif: pilihan di sesi bila valid; selain itu peran pertama. */
    public function peranAktif(): string
    {
        $tersedia = $this->peranTersedia();
        $dipilih = session('peran_aktif');

        if ($dipilih && in_array($dipilih, $tersedia, true)) {
            return $dipilih;
        }

        return $tersedia[0] ?? '';
    }

    public function adalah(string $peran): bool
    {
        return $this->peranAktif() === $peran;
    }

    public function labelPeranAktif(): string
    {
        return self::LABEL_PERAN[$this->peranAktif()] ?? $this->peranAktif();
    }

    public function keluarSemua(): void
    {
        foreach (self::GUARDS as $guard) {
            try {
                Auth::guard($guard)->logout();
            } catch (QueryException|PDOException) {
                // sesi tetap dihapus oleh invalidate() pada pemanggil
            }
        }
        $this->reset();
    }
}
