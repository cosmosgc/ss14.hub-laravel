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
        Schema::table('advertised_servers', function (Blueprint $table) {
            $table->string('server_name')->nullable()->after('inferred_tags');
            $table->jsonb('server_player_list')->nullable();
            $table->jsonb('server_tags')->nullable();
            $table->string('list_names_admin')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('advertised_servers', function (Blueprint $table) {
            $table->dropColumn(['server_name', 'server_player_list', 'server_tags', 'list_names_admin']);
        });
    }
};
