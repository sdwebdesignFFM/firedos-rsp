<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Read only table for customers from ERP system.
     */
    public function up(): void
    {
        if (!app()->runningUnitTests()) {
            return;
        }

        if (Schema::connection('erp')->hasTable('paulyitcust011')) {
            return;
        }

        Schema::connection('erp')
            ->create('paulyitcust011', function (Blueprint $table) {
                $table->string('CUSTOMER')->primary();
                $table->string('NAME1');
                $table->string('NAME2');
                $table->string('ZIPSTREET')->nullable();
                $table->string('ADDRESSLINE1')->nullable();
                $table->string('CITY')->nullable();
                $table->string('TELNUM')->nullable();
                $table->string('TLXNUM')->nullable();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (app()->runningUnitTests()) {
            Schema::connection('erp')
                ->dropIfExists('paulyitcust011');
        };
    }
};
