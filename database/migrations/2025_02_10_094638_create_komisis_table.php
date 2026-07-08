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
        Schema::create('komisis', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('nama_undangan')->nullable();
            $table->string('email_undangan')->nullable();
            $table->string('no_undangan')->nullable();
            $table->string('kode_referral')->nullable();
            $table->integer('nominal')->nullable();
            $table->string('status')->default('pending');
            $table->integer('produk_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komisis');
    }
};
