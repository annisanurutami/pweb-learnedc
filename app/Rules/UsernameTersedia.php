<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

/** Username harus unik di ketiga tabel akun (admin, guru, siswa) karena dipakai satu formulir login. */
class UsernameTersedia implements ValidationRule
{
    private const TABEL = ['admin' => 'admin_id', 'guru' => 'guru_id', 'siswa' => 'siswa_id'];

    public function __construct(private ?string $tabelSendiri = null, private ?int $idSendiri = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        foreach (self::TABEL as $tabel => $kunci) {
            $query = DB::table($tabel)->where('username', $value);
            if ($tabel === $this->tabelSendiri && $this->idSendiri) {
                $query->where($kunci, '<>', $this->idSendiri);
            }
            if ($query->exists()) {
                $fail('Username sudah digunakan oleh akun lain.');

                return;
            }
        }
    }
}
