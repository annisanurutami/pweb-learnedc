<?php

namespace App\Models;

use App\Models\Concerns\UrutHari;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPiketMurid extends Model
{
    use UrutHari;

    protected $table = 'jadwal_piket_murid';
    protected $primaryKey = 'piket_murid_id';
    protected $guarded = [];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }
}
