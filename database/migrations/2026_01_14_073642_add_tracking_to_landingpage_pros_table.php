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
        Schema::table('landingpage_pros', function (Blueprint $table) {
            $table->string('fb_pixel')->nullable()->after('meta_image');
            $table->string('google_analytics')->nullable()->after('fb_pixel');
            $table->boolean('floating_wa')->default(false)->after('google_analytics');
            $table->string('floating_wa_number')->nullable()->after('floating_wa');
            $table->string('floating_wa_text')->nullable()->after('floating_wa_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('landingpage_pros', function (Blueprint $table) {
            $table->dropColumn(['fb_pixel', 'google_analytics', 'floating_wa', 'floating_wa_number', 'floating_wa_text']);
        });
    }
};
