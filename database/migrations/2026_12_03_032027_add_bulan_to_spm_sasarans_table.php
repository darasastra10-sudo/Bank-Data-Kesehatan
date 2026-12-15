<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spm_sasaran', function (Blueprint $table) {
            $table->unsignedTinyInteger('bulan')->default(1)->after('tahun');
            $table->index(['tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::table('spm_sasaran', function (Blueprint $table) {
            $table->dropIndex(['tahun', 'bulan']);
            $table->dropColumn('bulan');
        });
    }
};