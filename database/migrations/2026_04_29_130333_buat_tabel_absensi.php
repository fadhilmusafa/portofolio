<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
     Schema::create('absensi', function (Blueprint $table) {
    $table->id();

    $table->foreignId('id_siswa_kelas')
        ->constrained('siswa_kelas')
        ->cascadeOnDelete();

    $table->date('tanggal');

    $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha']);

    $table->text('keterangan')->nullable();

    $table->timestamps();

    $table->unique(['id_siswa_kelas', 'tanggal']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
