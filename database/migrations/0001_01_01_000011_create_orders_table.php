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
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->foreignUuid('user_id')->constrained('users')->noActionOnDelete();
            $table->integer('sum_in_kopecks');
        });

        Schema::create('order_lines', function (Blueprint $table) {
            $table->foreignUuid('order_id')->constrained('orders')->noActionOnDelete();
            $table->foreignUuid('offer_id')->constrained('offers')->noActionOnDelete();
            $table->foreignUuid('offer_unit_id')->constrained('offer_units')->noActionOnDelete();
            $table->integer('item_price_in_kopecks');
            $table->integer('sum_price_in_kopecks');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_lines');
        Schema::dropIfExists('orders');
    }
};
