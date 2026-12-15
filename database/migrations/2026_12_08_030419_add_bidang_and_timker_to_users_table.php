<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'bidang')) {
                $table->string('bidang', 100)->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'timker')) {
                $table->string('timker', 150)->nullable()->after('bidang');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bidang', 'timker']);
        });
    }
};