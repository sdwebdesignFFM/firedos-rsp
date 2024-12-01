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
            Schema::create('tpaulysalt01offerhead', function (Blueprint $table) {
                $table->id();
                $table->string('DOCCON', 30);
                $table->string('COMPANY', 3);
                $table->string('DOCTYPE', 4);
                $table->string('DOCNUM', 30);
                $table->string('CUSTOMER', 30)->nullable();
                $table->string('NAME1', 80)->nullable();
                $table->decimal('GROSS', 21, 2)->nullable();
                $table->decimal('TOTDISCAMNT', 21, 2)->nullable();
                $table->decimal('GRANDTOTAL', 21, 2)->nullable();
                $table->string('SALDEPT', 3)->nullable();
                $table->string('CURRENCY', 3)->nullable();
                $table->date('VALIDFROM')->nullable();
                $table->date('VALIDUNTIL')->nullable();
                $table->integer('PROJECTNUMBER')->nullable();
                $table->string('TITEL', 100)->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (app()->runningUnitTests()) {
            Schema::dropIfExists('tpaulysalt01offerhead');
        }
    }
};
