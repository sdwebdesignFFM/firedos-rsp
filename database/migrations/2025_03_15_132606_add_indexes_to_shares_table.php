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
        Schema::table('shares', function (Blueprint $table) {
            $table->index('shareable_id');
            $table->index('shareable_type');
            $table->index('shared_with_id');
            $table->index('group_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shares', function (Blueprint $table) {
            $table->dropIndex('shares_shareable_id_index');
            $table->dropIndex('shares_shareable_type_index');
            $table->dropIndex('shares_shared_with_id_index');
            $table->dropIndex('shares_group_id_index');
        });
    }
};
