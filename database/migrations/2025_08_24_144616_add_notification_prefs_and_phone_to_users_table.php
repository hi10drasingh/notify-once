<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Safe for existing rows: default true
            $table->boolean('notifications_enabled')->default(true)->after('remember_token');

            // Raw phone input from user (nullable)
            $table->string('phone')->nullable()->after('notifications_enabled');

            // Normalized E.164 (nullable) + index for lookups
            $table->string('phone_e164')->nullable()->after('phone');
            $table->index('phone_e164');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['phone_e164']);
            $table->dropColumn(['notifications_enabled', 'phone', 'phone_e164']);
        });
    }
};
