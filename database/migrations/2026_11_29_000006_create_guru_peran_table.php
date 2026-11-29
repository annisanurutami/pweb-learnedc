<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Peran tersimpan: Guru Mapel dan Guru Piket. Peran Wali Kelas tidak disimpan di sini
        // karena diturunkan dari penugasan pada kelas.wali_kelas_id.
        Schema::create('guru_peran', function (Blueprint $table) {
            $table->foreignId('guru_id')->constrained('guru', 'guru_id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('peran', ['Guru Mapel', 'Guru Piket']);

            $table->primary(['guru_id', 'peran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guru_peran');
    }
};
