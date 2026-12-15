<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penduduk_tahuns', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun')->unique();
            $table->unsignedBigInteger('jumlah_penduduk');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penduduk_tahuns');
    }
};