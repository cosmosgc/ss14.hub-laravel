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
        Schema::create('tracked_community_info_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_id')->constrained('tracked_communities')->onDelete('cascade');
            $table->string('path');
            $table->string('field');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracked_community_info_matches');
    }
};
