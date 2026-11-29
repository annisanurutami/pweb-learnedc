<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisPelanggaran extends Model
{
    protected $table = 'jenis_pelanggaran';
    protected $primaryKey = 'jenis_pelanggaran_id';
    protected $guarded = [];

    public function getLabelAttribute(): string
    {
        return $this->nama_pelanggaran . ' — ' . $this->poin . ' poin';
    }
}
