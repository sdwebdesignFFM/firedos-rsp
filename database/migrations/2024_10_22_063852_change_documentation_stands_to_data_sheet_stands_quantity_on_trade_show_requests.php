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
            $table->dropColumn('documentation_stands');
            $table->integer('data_sheet_stands_quantity')->default(0)->after('giveaways');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trade_show_requests', function (Blueprint $table) {
            $table->string('documentation_stands')->after('giveaways');
            $table->dropColumn('data_sheet_stands_quantity');
        });
    }
};
