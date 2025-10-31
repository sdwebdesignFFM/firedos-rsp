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

        if (Schema::connection('erp')->hasTable('paulybast03')) {
            return;
        }

        Schema::connection('erp')
            ->create('paulybast03', function (Blueprint $table) {
                $table->string('MATERIAL')->primary();
                $table->string('PCUNIT');
                $table->text('STEXT');
                $table->text('LTEXT');
                $table->decimal('PACKPRICE');
                $table->string('MATCOND');
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! app()->runningUnitTests()) {
            Schema::connection('erp')
                ->dropIfExists('paulybast03');
        }
    }
};
