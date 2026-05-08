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
            $table->timestamp('created_time')->nullable();
            $table->timestamp('last_username_change')->nullable();
            $table->boolean('admin_locked')->default(false);
            $table->text('admin_notes')->nullable();
            $table->string('patreon_id')->nullable();
            $table->string('current_tier')->nullable();
            $table->string('role')->default('user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['created_time', 'last_username_change', 'admin_locked', 'admin_notes', 'patreon_id', 'current_tier', 'role']);
        });
    }
};
