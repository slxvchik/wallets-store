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
        Schema::create('leather', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->string('name', 64)->unique();
            $table->enum('tanning', ['chrome', 'vegetable', 'mixed']);
            $table->foreignUuid('manufacturer_id')->nullable()->constrained('manufacturers')->cascadeOnDelete();
            $table->index('tanning');
            $table->index('manufacturer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leather');
    }
};
