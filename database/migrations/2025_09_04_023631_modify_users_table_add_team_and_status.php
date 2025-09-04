<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('team')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('password_changed')->default(false);
            $table->string('role')->default('collaborateur'); // 'admin' ou 'collaborateur'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['team', 'is_active', 'password_changed', 'role']);
        });
    }
};
