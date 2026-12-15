<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spm_sasaran', function (Blueprint $table) {
            // Hapus index unique lama yang masih memakai wilayah
            $table->dropUnique('spm_sasaran_tahun_wilayah_indikator_unique');

            // Buat index unique baru sesuai kebutuhan bulanan tanpa wilayah
            $table->unique(['tahun', 'bulan', 'indikator'], 'spm_sasaran_tahun_bulan_indikator_unique');
        });
    }

    public function down(): void
    {
        Schema::table('spm_sasaran', function (Blueprint $table) {
            $table->dropUnique('spm_sasaran_tahun_bulan_indikator_unique');
            $table->unique(['tahun', 'wilayah', 'indikator'], 'spm_sasaran_tahun_wilayah_indikator_unique');
        });
    }
};