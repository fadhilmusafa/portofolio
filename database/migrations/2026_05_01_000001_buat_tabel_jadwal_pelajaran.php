<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->string('hari', 20);
            $table->unsignedInteger('jam_ke');
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            $table->foreignId('id_kelas')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('id_mata_pelajaran')->constrained('mata_pelajaran')->cascadeOnDelete();
            $table->foreignId('id_tenaga_pendidik')->nullable()->constrained('tenaga_pendidik')->nullOnDelete();
            $table->string('tahun_ajaran')->default('2025/2026');
            $table->string('semester')->default('Ganjil');
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();

            $table->unique(['hari', 'jam_ke', 'id_kelas', 'tahun_ajaran', 'semester'], 'jadwal_kelas_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pelajaran');
    }
};
