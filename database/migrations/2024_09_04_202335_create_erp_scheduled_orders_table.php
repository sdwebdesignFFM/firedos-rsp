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
        Schema::create('erp_scheduled_orders', function (Blueprint $table) {
            $table->id();
            $table->string('document_number');
            $table->string('document_type');
            $table->date('valid_from');
            $table->string('customer_id');
            $table->decimal('total_amount', 10, 2);
            $table->string('country');
            $table->string('sales_department');
            $table->string('department_name')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('email')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('erp_scheduled_orders');
    }
};
