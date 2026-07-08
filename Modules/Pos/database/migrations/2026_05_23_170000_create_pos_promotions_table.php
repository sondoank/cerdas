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
        Schema::create('pos_promotions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->string('type'); // 'buy_x_get_y_same', 'buy_x_get_y_other'
            
            // Tipe: buy_x_get_y_same / buy_x_get_y_other
            $table->unsignedBigInteger('product_id')->nullable();     // Produk trigger
            $table->integer('buy_qty')->default(2);                   // Jumlah beli minimum
            $table->integer('free_qty')->default(1);                  // Jumlah gratis
            
            // Tipe: buy_x_get_y_other 
            $table->unsignedBigInteger('free_product_id')->nullable(); // Produk gratis (beda)
            
            // Periode & limit
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('inventory_products')->onDelete('cascade');
            $table->foreign('free_product_id')->references('id')->on('inventory_products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_promotions');
    }
};
