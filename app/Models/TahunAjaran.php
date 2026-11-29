<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';
    protected $primaryKey = 'tahun_ajaran_id';
    protected $guarded = [];

    /**
     * Tahun ajaran & semester aktif ditentukan dari tanggal hari ini
     * (Juli-Desember = Ganjil, Januari-Juni = Genap), dibuat bila belum ada,
     * lalu dijadikan satu-satunya yang berstatus aktif.
     */
    public static function aktif(): self
    {
        $sekarang = CarbonImmutable::now('Asia/Jakarta');
        $bulan = (int) $sekarang->format('n');
        $tahunMulai = (int) $sekarang->format('Y') - ($bulan < 7 ? 1 : 0);
        $label = $tahunMulai . '/' . ($tahunMulai + 1);
        $semester = $bulan < 7 ? 'Genap' : 'Ganjil';

        $aktif = static::firstOrCreate(
            ['tahun_ajaran' => $label, 'semester' => $semester],
            ['status_aktif' => true]
        );

        static::where('tahun_ajaran_id', '<>', $aktif->getKey())->where('status_aktif', true)->update(['status_aktif' => false]);
        if (! $aktif->status_aktif) {
            $aktif->update(['status_aktif' => true]);
        }

        return $aktif;
    }

    /** Tiga tahun ajaran terakhir (termasuk yang aktif) sebagai pilihan formulir siswa. */
    public static function pilihan(string $aktif, int $jumlah = 3): array
    {
        [$mulai] = array_map('intval', explode('/', $aktif));

        return array_map(fn ($i) => ($mulai - $i) . '/' . ($mulai - $i + 1), range(0, $jumlah - 1));
    }

    public function getLabelAttribute(): string
    {
        return $this->tahun_ajaran . ' · ' . $this->semester;
    }
}
