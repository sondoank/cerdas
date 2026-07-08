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
        Schema::create('responses', function (Blueprint $table) {
            $table->id();
            $table->integer('token')->nullable();
            $table->string('phone')->nullable();
            $table->string('name')->nullable();
            $table->longText('message')->nullable();
            $table->string('from_me')->nullable();
            $table->longText('json')->nullable();

            $table->timestamps();
            
            $table->index(['token', 'phone']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responses');
    }
};
