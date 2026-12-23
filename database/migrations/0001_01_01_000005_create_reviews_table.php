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
        Schema::create('reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->noActionOnDelete();
            $table->boolean('active');
            $table->smallInteger('rating');
            $table->string('text', 2048);
        });

        Schema::create('review_files', function (Blueprint $table) {
            $table->foreignUuid('review_id')->constrained('reviews')->cascadeOnDelete();
            $table->foreignUuid('file_id')->constrained('files')->cascadeOnDelete();
            $table->smallInteger('sort')->default(0);
            $table->primary(['review_id', 'file_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('review_files');
        Schema::dropIfExists('reviews');
    }
};
