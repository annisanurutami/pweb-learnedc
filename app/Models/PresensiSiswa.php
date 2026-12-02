<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresensiSiswa extends Model
{
    public const STATUS = ['Hadir', 'Izin', 'Sakit', 'Alpha'];

    public const STATUS_KETIDAKHADIRAN = ['Izin', 'Sakit', 'Alpha'];

    public const STATUS_PERSETUJUAN = ['Menunggu', 'Disetujui'];

    protected $table = 'presensi_siswa';

    protected $primaryKey = 'presensi_id';

    protected $guarded = [];

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalPelajaran::class, 'jadwal_id', 'jadwal_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'kelas_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'siswa_id');
    }

    public function guruPiket(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_piket_id', 'guru_id');
    }
}
