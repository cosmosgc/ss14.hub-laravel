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
        Schema::create('advertised_servers', function (Blueprint $table) {
            $table->id();
            $table->string('address');
            $table->timestamp('expires');
            $table->jsonb('status_data')->nullable();
            $table->jsonb('info_data')->nullable();
            $table->string('advertiser_address')->nullable();
            $table->text('inferred_tags')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertised_servers');
    }
};
