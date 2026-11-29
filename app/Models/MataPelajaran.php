<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';
    protected $primaryKey = 'mapel_id';
    protected $guarded = [];

    public function tingkat(): BelongsToMany
    {
        return $this->belongsToMany(TingkatKelas::class, 'mapel_tingkat_kelas', 'mapel_id', 'tingkat_kelas_id');
    }

    public function jurusan(): BelongsToMany
    {
        return $this->belongsToMany(Jurusan::class, 'mapel_jurusan', 'mapel_id', 'jurusan_id');
    }

    public static function buatKode(): string
    {
        for ($i = 0; $i < 10; $i++) {
            $kode = 'M' . strtoupper(bin2hex(random_bytes(4)));
            if (! static::where('kode_mapel', $kode)->exists()) {
                return $kode;
            }
        }

        throw new \App\Exceptions\GagalProses('Kode mata pelajaran otomatis gagal dibuat. Silakan coba kembali.', 'save_mapel');
    }
}
