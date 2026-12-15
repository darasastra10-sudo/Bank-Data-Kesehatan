<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kecamatans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kecamatan', 120)->unique();
            $table->timestamps();
        });

        Schema::create('puskesmas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kecamatan_id')->constrained('kecamatans')->cascadeOnDelete();
            $table->string('nama_puskesmas', 150);
            $table->unsignedInteger('no_urut')->nullable();
            $table->timestamps();

            $table->unique(['kecamatan_id', 'nama_puskesmas']);
        });

        Schema::create('gizi_balitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kecamatan_id')->constrained('kecamatans')->cascadeOnDelete();
            $table->foreignId('puskesmas_id')->constrained('puskesmas')->cascadeOnDelete();
            $table->unsignedSmallInteger('tahun');
            $table->unsignedTinyInteger('bulan'); // 1 - 12
            $table->unsignedInteger('no')->nullable(); // Kolom A

            // Input manual (Kolom D, E, G, H, J, K, M, O, P, R, S)
            $table->unsignedInteger('balita_ditimbang')->default(0);       // Kolom D
            $table->unsignedInteger('bb_kurang_jumlah')->default(0);       // Kolom E
            $table->unsignedInteger('diukur_tb')->default(0);              // Kolom G
            $table->unsignedInteger('stunting_jumlah')->default(0);        // Kolom H
            $table->unsignedInteger('diukur_bb_tb')->default(0);           // Kolom J
            $table->unsignedInteger('gizi_kurang_jumlah')->default(0);     // Kolom K
            $table->unsignedInteger('gizi_buruk_jumlah')->default(0);      // Kolom M
            $table->unsignedInteger('balita_6_59_gizi_kurang')->default(0);// Kolom O
            $table->unsignedInteger('pmt_jumlah')->default(0);             // Kolom P
            $table->unsignedInteger('kasus_gizi_buruk')->default(0);       // Kolom R
            $table->unsignedInteger('tatalaksana_jumlah')->default(0);     // Kolom S

            // Rumus otomatis % (Kolom F, I, L, N, Q, T)
            $table->decimal('bb_kurang_persen', 6, 2)->default(0);         // Kolom F = E/D*100
            $table->decimal('stunting_persen', 6, 2)->default(0);           // Kolom I = H/G*100
            $table->decimal('gizi_kurang_persen', 6, 2)->default(0);        // Kolom L = K/J*100
            $table->decimal('gizi_buruk_persen', 6, 2)->default(0);         // Kolom N = M/J*100
            $table->decimal('pmt_persen', 6, 2)->default(0);                // Kolom Q = P/O*100
            $table->decimal('tatalaksana_persen', 6, 2)->default(0);        // Kolom T = S/R*100

            $table->timestamps();

            $table->unique(['puskesmas_id', 'tahun', 'bulan']);
            $table->index(['tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gizi_balitas');
        Schema::dropIfExists('puskesmas');
        Schema::dropIfExists('kecamatans');
    }
};