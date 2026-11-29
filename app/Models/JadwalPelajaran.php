<?php

namespace App\Models;

use App\Models\Concerns\UrutHari;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPelajaran extends Model
{
    use UrutHari;

    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    protected $table = 'jadwal_pelajaran';
    protected $primaryKey = 'jadwal_id';
    protected $guarded = [];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'kelas_id');
    }

    public function mapel(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id', 'mapel_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id', 'guru_id');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id', 'tahun_ajaran_id');
    }

    public function getMulaiAttribute(): string
    {
        return substr((string) $this->jam_mulai, 0, 5);
    }

    public function getSelesaiAttribute(): string
    {
        return substr((string) $this->jam_selesai, 0, 5);
    }

    /** Label pilihan formulir: "12 rpl 1 · Kelas 12 · Pemrograman Web · Jumat 07:00" */
    public function getLabelAttribute(): string
    {
        return ($this->kelas->nama_lengkap ?? '-') . ' · ' . ($this->mapel->nama_mapel ?? '-') . ' · ' . $this->hari . ' ' . $this->mulai;
    }
}
