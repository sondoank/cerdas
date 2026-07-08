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
        Schema::create('industry_subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('industry_category_id')->constrained('industry_categories')->onDelete('cascade');
            $table->string('name');
            $table->string('icon')->nullable();
            $table->json('features')->nullable(); // JSON to store enabled features (pos, booking, etc)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('industry_subcategories');
    }
};
