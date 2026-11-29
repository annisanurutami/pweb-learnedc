<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'kelas';
    protected $primaryKey = 'kelas_id';
    protected $guarded = [];

    public function tingkat(): BelongsTo
    {
        return $this->belongsTo(TingkatKelas::class, 'tingkat_kelas_id', 'tingkat_kelas_id');
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id', 'jurusan_id');
    }

    public function wali(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id', 'guru_id');
    }

    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class, 'kelas_id', 'kelas_id');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'kelas_id', 'kelas_id');
    }

    /** "12 rpl 1 · Kelas 12 · Rekayasa Perangkat Lunak" */
    public function getLabelAttribute(): string
    {
        $label = $this->nama_kelas . ' · Kelas ' . ($this->tingkat->nama_tingkat ?? '-');
        if ($this->jurusan) {
            $label .= ' · ' . $this->jurusan->nama_jurusan;
        }

        return $label;
    }

    /** "12 rpl 1 · Kelas 12" */
    public function getNamaLengkapAttribute(): string
    {
        return $this->nama_kelas . ' · Kelas ' . ($this->tingkat->nama_tingkat ?? '-');
    }
}
