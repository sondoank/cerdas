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
        Schema::create('place_search_caches', function (Blueprint $table) {
            $table->id();
            $table->string('search_key')->unique(); // kombinasi md5/string keyword + lokasi + radius
            $table->string('source'); // 'osm', 'google', 'gmaps'
            $table->longText('results'); // JSON-encoded results
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('place_search_caches');
    }
};
