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
        Schema::table('search_histories', function (Blueprint $table) {
            $table->string('name')->nullable()->after('query');
            $table->boolean('is_saved')->default(false)->after('clicked_results');
            $table->index(['user_id', 'is_saved']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('search_histories', function (Blueprint $table) {
            $table->dropColumn(['name', 'is_saved']);
            $table->dropIndex(['user_id', 'is_saved']);
        });
    }
};
