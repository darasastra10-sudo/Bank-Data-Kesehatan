<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_kesehatan_summaries', function (Blueprint $table) {
            $table->id();
            $table->string('tahun', 4)->default('2024');
            $table->string('kategori'); // contoh: Identitas & Geografi
            $table->string('slug')->unique();
            $table->json('poin_ringkasan'); // daftar poin utama
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_kesehatan_summaries');
    }
};