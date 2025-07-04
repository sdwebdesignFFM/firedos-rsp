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
        if (app()->runningUnitTests()) {
            if (Schema::connection('erp')->hasTable('tpaulysalesdept')) {
                return;
            }

            Schema::connection('erp')
                ->create('tpaulysalesdept', function (Blueprint $table) {
                    $table->string('SALDEPT');
                    $table->string('DEPTNAME');
                });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (app()->runningUnitTests()) {
            Schema::connection('erp')
                ->dropIfExists('tpaulysalesdept');
        }
    }
};
