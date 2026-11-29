<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PelanggaranSiswa extends Model
{
    protected $table = 'pelanggaran_siswa';
    protected $primaryKey = 'pelanggaran_id';
    protected $guarded = [];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }

    public function guruPiket(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_piket_id', 'guru_id');
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisPelanggaran::class, 'jenis_pelanggaran_id', 'jenis_pelanggaran_id');
    }
}
