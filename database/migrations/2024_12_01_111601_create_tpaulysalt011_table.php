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
            Schema::create('tpaulysalt011', function (Blueprint $table) {
                $table->id();
                $table->string('DOCCON', 30);
                $table->string('DOCTYPE', 4);
                $table->string('DOCNUM', 30);
                $table->date('VALIDFROM')->nullable();
                $table->string('CUSTOMER', 30)->nullable();
                $table->integer('ORDSTAT')->nullable();
                $table->decimal('GRANDTOTAL', 21, 2)->nullable();
                $table->string('COUNTRY', 3)->nullable();
                $table->string('SALDEPT', 10)->nullable();
                $table->string('DEPTNAME', 101)->nullable();
                $table->string('CONTACTNUM', 30)->nullable();
                $table->string('EMAIL', 80)->nullable();
                $table->timestamps();
            });

            Schema::create('tpaulysalt011r', function (Blueprint $table) {
                $table->id();
                $table->string('DOCCON', 30);
                $table->string('DOCTYPE', 4);
                $table->string('DOCNUM', 30);
                $table->date('VALIDFROM')->nullable();
                $table->string('CUSTOMER', 30)->nullable();
                $table->integer('ORDSTAT')->nullable();
                $table->decimal('GRANDTOTAL', 21, 2)->nullable();
                $table->string('COUNTRY', 3)->nullable();
                $table->string('SALDEPT', 10)->nullable();
                $table->string('DEPTNAME', 101)->nullable();
                $table->string('CONTACTNUM', 30)->nullable();
                $table->string('EMAIL', 80)->nullable();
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
            Schema::dropIfExists('tpaulysalt011');
            Schema::dropIfExists('tpaulysalt011r');
        }
    }
};
