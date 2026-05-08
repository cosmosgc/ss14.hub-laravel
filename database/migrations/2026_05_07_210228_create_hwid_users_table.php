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
        Schema::create('hwid_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hwid_id')->constrained('hwids')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('first_used')->nullable();
            $table->timestamp('last_used')->nullable();
            $table->timestamps();

            $table->unique(['hwid_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hwid_users');
    }
};
