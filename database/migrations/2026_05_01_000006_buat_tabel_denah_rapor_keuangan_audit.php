<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('denah_kelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kelas')->constrained('kelas')->cascadeOnDelete();
            $table->foreignId('id_tenaga_pendidik')->nullable()->constrained('tenaga_pendidik')->nullOnDelete();
            $table->string('nama_denah')->default('Denah Reguler');
            $table->string('tahun_ajaran')->default('2025/2026');
            $table->string('semester')->default('Ganjil');
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('denah_kelas_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_denah')->constrained('denah_kelas')->cascadeOnDelete();
            $table->string('tipe_item')->default('meja');
            $table->integer('posisi_x')->default(20);
            $table->integer('posisi_y')->default(20);
            $table->integer('lebar')->default(120);
            $table->integer('tinggi')->default(64);
            $table->integer('rotasi')->default(0);
            $table->foreignId('id_siswa')->nullable()->constrained('siswa')->nullOnDelete();
            $table->string('label')->nullable();
            $table->timestamps();
        });

        Schema::create('rapor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_siswa')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('id_kelas')->constrained('kelas')->cascadeOnDelete();
            $table->string('tahun_ajaran')->default('2025/2026');
            $table->string('semester')->default('Ganjil');
            $table->string('status')->default('draft');
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('finalized_at')->nullable();
            $table->timestamps();
            $table->unique(['id_siswa', 'id_kelas', 'tahun_ajaran', 'semester']);
        });

        Schema::create('catatan_rapor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_rapor')->constrained('rapor')->cascadeOnDelete();
            $table->foreignId('id_tenaga_pendidik')->nullable()->constrained('tenaga_pendidik')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('jenis_tagihan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tagihan');
            $table->decimal('nominal_default', 14, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_siswa')->constrained('siswa')->cascadeOnDelete();
            $table->foreignId('id_kelas')->nullable()->constrained('kelas')->nullOnDelete();
            $table->foreignId('id_jenis_tagihan')->constrained('jenis_tagihan')->cascadeOnDelete();
            $table->decimal('nominal', 14, 2);
            $table->decimal('total_bayar', 14, 2)->default(0);
            $table->date('tanggal_tagihan')->nullable();
            $table->date('jatuh_tempo')->nullable();
            $table->string('status')->default('belum_bayar');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_tagihan')->constrained('tagihan')->cascadeOnDelete();
            $table->foreignId('id_pengguna')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->date('tanggal_bayar');
            $table->decimal('nominal_bayar', 14, 2);
            $table->string('metode')->default('Tunai');
            $table->string('nomor_kwitansi')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengguna')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->string('nama_user')->nullable();
            $table->string('role')->nullable();
            $table->string('aksi');
            $table->string('modul');
            $table->string('data_id')->nullable();
            $table->json('nilai_sebelum')->nullable();
            $table->json('nilai_sesudah')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('tagihan');
        Schema::dropIfExists('jenis_tagihan');
        Schema::dropIfExists('catatan_rapor');
        Schema::dropIfExists('rapor');
        Schema::dropIfExists('denah_kelas_items');
        Schema::dropIfExists('denah_kelas');
    }
};
