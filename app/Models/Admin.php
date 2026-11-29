<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    public const KOLOM_NAMA = 'nama_admin';

    protected $table = 'admin';
    protected $primaryKey = 'admin_id';
    protected $guarded = [];
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function getNamaAttribute(): string
    {
        return (string) $this->nama_admin;
    }
}
