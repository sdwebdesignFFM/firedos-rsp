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
        if (Schema::connection('erp')->hasTable('bckcustomer')) {
            return;
        }

        if (app()->environment() === 'testing') {
            Schema::connection('erp')
                ->create('bckcustomer', function (Blueprint $table) {
                    $table->string('CUSTOMER')->primary();
                    $table->string('NAME1');
                    $table->string('NAME2');
                    $table->string('ZIPSTREET');
                    $table->string('CITY');
                    $table->string('COUNTRY');
                    $table->string('CURRENCY');
                });
        };
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (app()->environment() === 'testing') {
            Schema::connection('erp')
                ->dropIfExists('bckcustomer');
        };
    }
};
