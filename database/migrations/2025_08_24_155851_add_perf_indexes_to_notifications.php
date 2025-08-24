<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('app_notifications', function (Blueprint $table) {
            // For active() + forUser() combined scans
            $table->index(['destination_type', 'destination_user_id', 'expires_at'], 'an_dest_exp_idx');

            // Admin list by creator (optional but cheap)
            $table->index('created_by', 'an_created_by_idx');
        });
    }

    public function down(): void
    {
        Schema::table('app_notifications', function (Blueprint $table) {
            $table->dropIndex('an_dest_exp_idx');
            $table->dropIndex('an_created_by_idx');
        });
    }
};
