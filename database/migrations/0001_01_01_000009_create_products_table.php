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
            $table->string('alias', 128)->unique()->index();
            $table->text('description')->nullable();
            $table->boolean('active');
            $table->foreignUuid('category_id')->nullable()->constrained('categories')->nullOnDelete();
        });

        Schema::create('offers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->boolean('active');
            $table->string('alias')->index();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->foreignUuid('leather_id')->nullable()->constrained('products')->nullOnDelete();
            $table->bigInteger('price_in_kopecks');

            $table->unique(['product_id', 'alias']);
        });

        //DB::statement('ALTER TABLE OFFERS ADD CONSTRAINT offers_price_in_kopecks_gt_zero CHECK (price_in_kopecks > 0)');

        Schema::create('offer_reviews', function (Blueprint $table) {
            $table->foreignUuid('offer_id')->constrained('offers')->cascadeOnDelete();
            $table->foreignUuid('review_id')->constrained('reviews')->cascadeOnDelete();
            $table->primary(['offer_id', 'review_id']);
        });

        Schema::create('offer_units', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('offer_id')->constrained('offers')->cascadeOnDelete();
            $table->timestamps();
            $table->boolean('active');
            $table->text('description')->nullable();
        });

        Schema::create('offer_unit_files', function (Blueprint $table) {
            $table->foreignUuid('offer_id')->constrained('offers')->cascadeOnDelete();
            $table->foreignUuid('file_id')->constrained('files')->cascadeOnDelete();
            $table->integer('sort');
            $table->primary(['offer_id', 'file_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offer_unit_files');
        Schema::dropIfExists('offer_units');
        Schema::dropIfExists('offer_reviews');
        //DB::statement('ALTER TABLE OFFERS DROP CONSTRAINT IF EXISTS offers_price_in_kopecks_gt_zero');
        Schema::dropIfExists('offers');
        Schema::dropIfExists('products');
    }
};
