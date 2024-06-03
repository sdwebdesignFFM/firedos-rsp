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
        Schema::create('trade_show_requests', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('trade_show_name');
            $table->string('location');
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->string('exhibits_details');
            $table->string('tools_needed')->nullable();
            $table->string('shipping_method');
            $table->json('banners');
            $table->json('rollups');
            $table->string('brochures');
            $table->string('flyers');
            $table->string('giveaways');
            $table->string('documentation_stands');
            $table->boolean('brochure_stand_needed')->default(false);
            $table->integer('table_cloth_quantity')->default(0);
            $table->string('additional_equipment')->nullable();
            $table->json('exhibitor_pass_names');
            $table->integer('parking_tickets_quantity')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trade_show_requests');
    }
};
