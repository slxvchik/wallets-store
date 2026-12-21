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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->string('name', 255);
            $table->string('alias', 128)->unique();
            $table->text('description')->nullable();
            $table->index('alias');
        });

        Schema::create('offers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('alias');
            $table->text('description')->nullable();
            $table->foreignUuid('leather_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignUuid('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->index('alias');
            $table->unique(['product_id', 'alias']);
        });

        Schema::create('offers_files', function (Blueprint $table) {
            $table->foreignUuid('offer_id')->constrained('offers')->cascadeOnDelete();
            $table->foreignUuid('file_id')->constrained('files')->cascadeOnDelete();
            $table->integer('sort');
            $table->primary(['offer_id', 'file_id']);
        });

        Schema::create('offers_reviews', function (Blueprint $table) {
            $table->foreignUuid('offer_id')->constrained('offers')->cascadeOnDelete();
            $table->foreignUuid('review_id')->constrained('reviews')->cascadeOnDelete();
            $table->primary(['offer_id', 'review_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers_reviews');
        Schema::dropIfExists('offers_files');
        Schema::dropIfExists('offers');
        Schema::dropIfExists('products');
    }
};
