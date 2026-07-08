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
        Schema::create('seo_publications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('platform_id'); // e.g., 'issuu', 'medium', 'blogger'
            $table->string('publication_url')->nullable();
            $table->string('platform_status')->default('pending'); // pending, published, failed
            $table->json('response_data')->nullable(); // Store API responses or errors
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('seo_products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_publications');
    }
};
