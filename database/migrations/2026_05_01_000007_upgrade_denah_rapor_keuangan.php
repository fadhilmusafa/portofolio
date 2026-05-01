<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('denah_kelas_items', function (Blueprint $table) {
            if (!Schema::hasColumn('denah_kelas_items', 'id_siswa_2')) {
                $table->foreignId('id_siswa_2')->nullable()->after('id_siswa')->constrained('siswa')->nullOnDelete();
            }
        });

        Schema::table('rapor', function (Blueprint $table) {
            if (!Schema::hasColumn('rapor', 'wali_signature_name')) {
                $table->string('wali_signature_name')->nullable()->after('finalized_at');
                $table->longText('wali_signature_data')->nullable()->after('wali_signature_name');
                $table->timestamp('wali_signed_at')->nullable()->after('wali_signature_data');
            }
        });

        Schema::table('tagihan', function (Blueprint $table) {
            if (!Schema::hasColumn('tagihan', 'periode_bulan')) {
                $table->date('periode_bulan')->nullable()->after('id_jenis_tagihan');
                $table->index(['id_siswa', 'periode_bulan'], 'tagihan_siswa_periode_index');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tagihan', function (Blueprint $table) {
            if (Schema::hasColumn('tagihan', 'periode_bulan')) {
                $table->dropIndex('tagihan_siswa_periode_index');
                $table->dropColumn('periode_bulan');
            }
        });

        Schema::table('rapor', function (Blueprint $table) {
            if (Schema::hasColumn('rapor', 'wali_signature_name')) {
                $table->dropColumn(['wali_signature_name', 'wali_signature_data', 'wali_signed_at']);
            }
        });

        Schema::table('denah_kelas_items', function (Blueprint $table) {
            if (Schema::hasColumn('denah_kelas_items', 'id_siswa_2')) {
                $table->dropConstrainedForeignId('id_siswa_2');
            }
        });
    }
};
