<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';
    protected $primaryKey = 'pengumuman_id';
    protected $guarded = [];
    protected $casts = ['tanggal_post' => 'datetime'];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    /** Admin melihat semua; siswa hanya audiens "Semua"; guru melihat "Semua" dan "Guru". */
    public function scopeUntukPeran(Builder $query, string $peran): Builder
    {
        return match ($peran) {
            'Admin Utama' => $query,
            'Siswa' => $query->where('audiens', 'Semua'),
            default => $query->whereIn('audiens', ['Semua', 'Guru']),
        };
    }
}
