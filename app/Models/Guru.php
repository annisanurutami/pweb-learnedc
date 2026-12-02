<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Guru extends Authenticatable
{
    public const KOLOM_NAMA = 'nama_guru';

    protected $table = 'guru';

    protected $primaryKey = 'guru_id';

    protected $guarded = [];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function getNamaAttribute(): string
    {
        return (string) $this->nama_guru;
    }

    /** Guru yang sudah mendapat tugas pelajaran, piket, atau wali kelas. */
    public function scopeBerperan(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereHas('jadwal')->orWhereHas('jadwalPiket')->orWhereHas('kelasWali');
        });
    }

    /** Guru yang sudah memiliki jadwal pelajaran. */
    public function scopeGuruMapel(Builder $query): Builder
    {
        return $query->whereHas('jadwal');
    }

    public function kelasWali(): HasOne
    {
        return $this->hasOne(Kelas::class, 'wali_kelas_id', 'guru_id');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'guru_id', 'guru_id');
    }

    public function jadwalPiket(): HasMany
    {
        return $this->hasMany(JadwalPiketGuru::class, 'guru_id', 'guru_id');
    }

    public function semuaPeran(): array
    {
        $peran = [];
        if ($this->jadwal()->exists()) {
            $peran[] = 'Guru Mapel';
        }
        if ($this->jadwalPiket()->exists()) {
            $peran[] = 'Guru Piket';
        }
        if (Kelas::where('wali_kelas_id', $this->getKey())->exists()) {
            $peran[] = 'Wali Kelas';
        }

        return $peran;
    }
}
