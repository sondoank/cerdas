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
        Schema::table('landingpage_pros', function (Blueprint $blueprint) {
            $blueprint->string('redirect_url')->nullable()->after('url');
            $blueprint->text('header_scripts')->nullable()->after('google_analytics');
            $blueprint->text('footer_scripts')->nullable()->after('header_scripts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landingpage_pros', function (Blueprint $table) {
            $table->dropColumn(['redirect_url', 'header_scripts', 'footer_scripts']);
        });
    }
};
