<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name');
            $table->string('role')->default('operator')->after('password'); // admin, operator, viewer
            $table->foreignId('bidang_id')->nullable()->after('role')->constrained('bidangs')->nullOnDelete();
            $table->timestamp('password_changed_at')->nullable()->after('bidang_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['bidang_id']);
            $table->dropColumn(['username', 'role', 'bidang_id', 'password_changed_at']);
        });
    }
};