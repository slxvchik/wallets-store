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
        Schema::create('manufacturers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->boolean('active');
            $table->string('name', 128);
            $table->string('description')->nullable();
            $table->string('icon_code')->nullable();
        });

        Schema::create('manufacturer_leathers', function (Blueprint $table) {
            $table->foreignUuid('manufacturer_id')->constrained('manufacturers')->cascadeOnDelete();
            $table->foreignUuid('leather_id')->constrained('leathers')->cascadeOnDelete();
            $table->primary(['manufacturer_id', 'leather_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturer_leathers');
        Schema::dropIfExists('manufacturers');
    }
};
