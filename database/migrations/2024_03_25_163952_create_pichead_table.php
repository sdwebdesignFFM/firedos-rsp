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
        if (! app()->runningUnitTests()) {
            return;
        }

        if (Schema::connection('erp')->hasTable('pichead')) {
            return;
        }

        Schema::connection('erp')
            ->create('pichead', function (Blueprint $table) {
                $table->string('ORDERNUM')->primary();
                $table->string('CUSTOMER');
                $table->string('NAME1');
                $table->string('ADDRESS');
                $table->string('LANGU');
                $table->string('COUNTRY');
                $table->timestamp('ORDERDATE');
                $table->text('COMMENT')->nullable();
                $table->string('STATUS');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! app()->runningUnitTests()) {
            return;
        }

        Schema::connection('erp')
            ->dropIfExists('pichead');
    }
};
