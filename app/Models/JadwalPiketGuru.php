<?php

namespace App\Models;

use App\Models\Concerns\UrutHari;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalPiketGuru extends Model
{
    use UrutHari;

    protected $table = 'jadwal_piket_guru';
    protected $primaryKey = 'piket_guru_id';
    protected $guarded = [];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id', 'guru_id');
    }
}
