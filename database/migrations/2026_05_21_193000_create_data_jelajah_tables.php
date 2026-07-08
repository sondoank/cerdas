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
        Schema::create('master_places', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable()->unique(); // Unique to prevent global duplicates
            $table->string('email')->nullable();
            $table->decimal('rating', 3, 2)->nullable();
            $table->string('source'); // 'osm' or 'google'
            $table->text('address')->nullable();
            $table->string('province')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('subdistrict')->nullable();
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->string('place_id')->nullable();
            $table->timestamps();
        });

        Schema::create('temporary_places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->decimal('rating', 3, 2)->nullable();
            $table->string('source');
            $table->text('address')->nullable();
            $table->string('province')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('subdistrict')->nullable();
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->string('place_id')->nullable();
            $table->timestamps();
        });

        Schema::create('user_places', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('master_place_id')->constrained('master_places')->onDelete('cascade');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'master_place_id']);
        });

        Schema::create('scraper_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_google_enabled')->default(false);
            $table->text('google_api_key')->nullable();
            $table->integer('cache_ttl_hours')->default(24);
            $table->timestamps();
        });

        Schema::create('scraper_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('search_mode'); // 'keyword' or 'radius'
            $table->string('keyword')->nullable();
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->double('radius_km')->nullable();
            $table->string('source_used');
            $table->integer('results_found');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scraper_logs');
        Schema::dropIfExists('scraper_settings');
        Schema::dropIfExists('user_places');
        Schema::dropIfExists('temporary_places');
        Schema::dropIfExists('master_places');
    }
};
