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
        Schema::create('company_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // owner/creator
            $table->string('asset_code')->unique();
            $table->string('name');
            $table->string('category')->default('Lainnya');
            $table->string('condition')->default('Baik'); // Baik, Perlu Perawatan, Rusak, Hilang
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 15, 2)->default(0);
            $table->integer('estimated_life_months')->default(0); // Umur ekonomis dalam bulan
            $table->decimal('salvage_value', 15, 2)->default(0); // Nilai sisa/residu
            $table->string('assigned_to')->nullable(); // Siapa yang bawa/pakai
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_assets');
    }
};
