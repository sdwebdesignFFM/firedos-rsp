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
        if (!app()->runningUnitTests()) {
            return;
        }

        if (Schema::connection('erp')->hasTable('picitem')) {
            return;
        }

        Schema::connection('erp')
            ->create('picitem', function (Blueprint $table) {
                $table->string('ORDERNUM')->primary();
                $table->string('MATERIAL');
                $table->integer('QUANTITY');
                $table->decimal('PRICE');
                $table->text('COMMENT')->nullable();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!app()->runningUnitTests()) {
            return;
        }
        Schema::connection('erp')
            ->dropIfExists('picitem');
    }
};
