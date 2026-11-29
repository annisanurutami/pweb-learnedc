<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id('pengumuman_id');
            $table->string('judul', 150);
            $table->text('isi_pengumuman');
            $table->enum('audiens', ['Semua', 'Guru'])->default('Semua');
            $table->timestamp('tanggal_post')->useCurrent();
            $table->foreignId('admin_id')->nullable()->constrained('admin', 'admin_id')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};
