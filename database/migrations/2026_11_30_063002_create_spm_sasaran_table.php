<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spm_sasaran', function (Blueprint $table) {
            $table->id();
            $table->year('tahun')->default(now()->year);
            $table->string('wilayah', 100)->default('KOTA PONTIANAK');
            $table->unsignedBigInteger('jumlah_penduduk')->default(689581);
            $table->string('indikator', 150);
            $table->string('formula', 255)->nullable();
            $table->unsignedBigInteger('laki_laki')->nullable();
            $table->unsignedBigInteger('perempuan')->nullable();
            $table->unsignedBigInteger('jumlah')->nullable();
            $table->decimal('persen_penduduk', 6, 2)->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['tahun', 'wilayah', 'indikator']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spm_sasaran');
    }
};