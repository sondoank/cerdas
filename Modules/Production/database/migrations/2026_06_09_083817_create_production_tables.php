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
        Schema::create('production_boms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('product_id')->comment('Finished Good');
            $table->string('name');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('inventory_products')->onDelete('cascade');
        });

        Schema::create('production_bom_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bom_id');
            $table->unsignedBigInteger('material_product_id')->comment('Raw Material');
            $table->decimal('quantity', 10, 2);
            $table->timestamps();

            $table->foreign('bom_id')->references('id')->on('production_boms')->onDelete('cascade');
            $table->foreign('material_product_id')->references('id')->on('inventory_products')->onDelete('restrict');
        });

        Schema::create('production_batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('batch_number');
            $table->unsignedBigInteger('bom_id');
            $table->decimal('target_quantity', 10, 2);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['draft', 'in_progress', 'completed', 'failed'])->default('draft');
            $table->decimal('completed_quantity', 10, 2)->default(0);
            $table->decimal('defective_quantity', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('bom_id')->references('id')->on('production_boms')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_batches');
        Schema::dropIfExists('production_bom_items');
        Schema::dropIfExists('production_boms');
    }
};
