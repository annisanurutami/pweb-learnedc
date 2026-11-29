<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;

class Guru extends Authenticatable
{
    public const KOLOM_NAMA = 'nama_guru';
    public const PERAN_TERSIMPAN = ['Guru Mapel', 'Guru Piket'];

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

    /** Guru yang memiliki setidaknya satu peran (Guru Mapel, Guru Piket, atau Wali Kelas). */
    public function scopeBerperan(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereIn('guru_id', DB::table('guru_peran')->select('guru_id'))
                ->orWhereIn('guru_id', Kelas::whereNotNull('wali_kelas_id')->select('wali_kelas_id'));
        });
    }

    /** Guru yang berperan Guru Mapel (boleh dijadwalkan mengajar). */
    public function scopeGuruMapel(Builder $query): Builder
    {
        return $query->whereIn('guru_id', DB::table('guru_peran')->where('peran', 'Guru Mapel')->select('guru_id'));
    }

    public function kelasWali(): HasOne
    {
        return $this->hasOne(Kelas::class, 'wali_kelas_id', 'guru_id');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'guru_id', 'guru_id');
    }

    /** Peran yang tersimpan di tabel guru_peran (Guru Mapel / Guru Piket). */
    public function peranTersimpan(): array
    {
        return DB::table('guru_peran')->where('guru_id', $this->getKey())->pluck('peran')->all();
    }

    /** Ganti seluruh peran tersimpan. */
    public function simpanPeran(array $peran): void
    {
        $peran = array_values(array_intersect(self::PERAN_TERSIMPAN, $peran));
        DB::table('guru_peran')->where('guru_id', $this->getKey())->delete();
        foreach ($peran as $nama) {
            DB::table('guru_peran')->insert(['guru_id' => $this->getKey(), 'peran' => $nama]);
        }
    }

    /** Semua peran yang berlaku: peran tersimpan + Wali Kelas bila ditugaskan pada sebuah kelas. */
    public function semuaPeran(): array
    {
        $peran = $this->peranTersimpan();
        if (Kelas::where('wali_kelas_id', $this->getKey())->exists()) {
            $peran[] = 'Wali Kelas';
        }

        return array_values(array_intersect(['Guru Mapel', 'Guru Piket', 'Wali Kelas'], array_unique($peran)));
    }
}
