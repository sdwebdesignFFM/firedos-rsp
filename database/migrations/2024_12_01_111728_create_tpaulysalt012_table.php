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
            Schema::create('tpaulysalt012', function (Blueprint $table) {
                $table->id();
                $table->string('DOCCON', 30);
                $table->string('DOCTYPE', 4);
                $table->string('DOCNUM', 30);
                $table->integer('ITEMNUM');
                $table->string('ITEMTYPE', 1)->nullable();
                $table->string('MATERIAL', 50)->nullable();
                $table->string('MTEXT', 120)->nullable();
                $table->decimal('QUANTITY', 21, 8)->nullable();
                $table->decimal('AVAILQTY', 21, 8)->nullable();
                $table->string('QUNIT', 3)->nullable();
                $table->decimal('GROSS', 21, 2)->nullable();
                $table->date('DESDLVDATE')->nullable();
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
            Schema::dropIfExists('tpaulysalt012');
        }
    }
};
