<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Pelanggaran aturan bisnis (hak akses, relasi data, validasi khusus).
 * Dirender di bootstrap/app.php menjadi redirect kembali + notifikasi galat.
 */
class GagalProses extends RuntimeException
{
    public function __construct(string $message, public readonly string $aksi = '')
    {
        parent::__construct($message);
    }
}
