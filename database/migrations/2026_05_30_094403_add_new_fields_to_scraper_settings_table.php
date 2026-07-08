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
        Schema::table('scraper_settings', function (Blueprint $table) {
            $table->integer('max_radius')->default(5)->after('cache_ttl_hours');
            $table->integer('max_results')->default(100)->after('max_radius');
            $table->integer('auto_clean_days')->default(3)->after('max_results');
            $table->string('country_code', 5)->default('ID')->after('auto_clean_days');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scraper_settings', function (Blueprint $table) {
            $table->dropColumn(['max_radius', 'max_results', 'auto_clean_days', 'country_code']);
        });
    }
};
