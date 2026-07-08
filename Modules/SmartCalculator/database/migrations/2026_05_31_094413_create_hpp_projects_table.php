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
        Schema::create('hpp_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('industry_category_id')->nullable()->constrained('industry_categories')->nullOnDelete();
            $table->string('name');
            $table->text('ai_prompt')->nullable();
            $table->integer('target_production')->default(1);
            $table->decimal('target_margin_percent', 5, 2)->default(0);
            $table->decimal('competitor_price', 15, 2)->nullable();
            $table->decimal('result_total_variable', 15, 2)->default(0);
            $table->decimal('result_total_fixed', 15, 2)->default(0);
            $table->decimal('result_hpp', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hpp_projects');
    }
};
