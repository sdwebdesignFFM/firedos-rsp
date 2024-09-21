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
        Schema::create('erp_ready_shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('erp_scheduled_order_id')
                ->constrained('erp_scheduled_orders');
            $table->string('customer_id');
            $table->string('item_number');
            $table->string('item_type');
            $table->string('material_code');
            $table->string('material_description');
            $table->decimal('quantity', 10, 2);
            $table->decimal('open_quantity', 10, 2);
            $table->string('quantity_unit');
            $table->date('desired_delivery_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('erp_ready_shipment_items');
    }
};
