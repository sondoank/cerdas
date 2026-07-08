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
        Schema::create('ai_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('feature', 100)->comment('Nama fitur AI yang digunakan');
            $table->decimal('cost', 10, 2)->comment('Biaya yang dipotong');
            $table->decimal('balance_before', 10, 2)->comment('Saldo sebelum transaksi');
            $table->decimal('balance_after', 10, 2)->comment('Saldo setelah transaksi');
            $table->text('description')->nullable()->comment('Deskripsi tambahan');
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_transactions');
    }
};
