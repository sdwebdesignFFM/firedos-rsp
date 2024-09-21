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
        Schema::create('erp_open_quotations', function (Blueprint $table) {
            $table->id();
            $table->string('document_number');
            $table->string('customer_id');
            $table->string('customer_name');
            $table->integer('gross_amount');
            $table->integer('total_discount_amount');
            $table->integer('grand_total');
            $table->string('sales_department');
            $table->string('currency');
            $table->date('valid_from');
            $table->date('valid_until');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('erp_open_quotations');
    }
};
