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
        Schema::create('hpp_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hpp_project_id')->constrained('hpp_projects')->onDelete('cascade');
            $table->enum('cost_type', ['variable', 'fixed']);
            $table->string('name');
            $table->string('unit')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->decimal('usage_per_product', 10, 4)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hpp_costs');
    }
};
