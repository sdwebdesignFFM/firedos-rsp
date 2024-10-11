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
        Schema::table('trade_show_requests', function (Blueprint $table) {
            $table->dropColumn('tools_needed');
            $table->json('tools')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trade_show_requests', function (Blueprint $table) {
            $table->dropColumn('tools');
            $table->string('tools_needed')->nullable();
        });
    }
};
