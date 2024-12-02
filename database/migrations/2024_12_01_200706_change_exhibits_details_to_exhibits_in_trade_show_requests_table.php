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
            $table->renameColumn('exhibits_details', 'exhibits');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trade_show_requests', function (Blueprint $table) {
            $table->renameColumn('exhibits', 'exhibits_details');
        });
    }
};
