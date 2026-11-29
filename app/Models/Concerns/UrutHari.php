<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/** Mengurutkan menurut hari sekolah (Senin-Jumat); memakai CASE agar portabel di semua database. */
trait UrutHari
{
    public function scopeUrutHari(Builder $query): Builder
    {
        return $query->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 ELSE 6 END");
    }
}
