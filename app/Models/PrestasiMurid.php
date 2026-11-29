<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrestasiMurid extends Model
{
    public const TINGKAT = ['Sekolah', 'Kota', 'Provinsi', 'Nasional'];

    protected $table = 'prestasi_murid';
    protected $primaryKey = 'prestasi_id';
    protected $guarded = [];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }
}
