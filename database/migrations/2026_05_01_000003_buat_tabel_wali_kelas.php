<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wali_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_tenaga_pendidik')->constrained('tenaga_pendidik')->cascadeOnDelete();
            $table->foreignId('id_kelas')->constrained('kelas')->cascadeOnDelete();
            $table->string('tahun_ajaran')->default('2025/2026');
            $table->string('semester')->default('Ganjil');
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();

            $table->index(['id_kelas', 'tahun_ajaran', 'semester', 'status_aktif'], 'wali_kelas_periode_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wali_kelas');
    }
};
