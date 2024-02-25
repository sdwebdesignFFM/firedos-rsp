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
        if (app()->environment() !== 'testing') {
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
                $table->string('ZIPSTREET');
                $table->string('ADDRESSLINE1');
                $table->string('CITY');
                $table->string('TELNUM');
                $table->string('TLXNUM');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (app()->environment() === 'testing') {
            Schema::connection('erp')
                ->dropIfExists('paulyitcust011');
        };
    }
};
