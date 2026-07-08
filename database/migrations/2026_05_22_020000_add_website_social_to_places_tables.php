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
        // Tambah kolom website & sosial media ke master_places
        Schema::table('master_places', function (Blueprint $table) {
            $table->string('website')->nullable()->after('email');
            $table->boolean('has_website')->nullable()->after('website')
                  ->comment('null=belum dicek, true=ada website, false=tidak ada');
            $table->string('social_instagram')->nullable()->after('has_website');
            $table->string('social_facebook')->nullable()->after('social_instagram');
            $table->string('social_tiktok')->nullable()->after('social_facebook');
        });

        // Tambah kolom website & sosial media ke temporary_places
        Schema::table('temporary_places', function (Blueprint $table) {
            $table->string('website')->nullable()->after('email');
            $table->boolean('has_website')->nullable()->after('website')
                  ->comment('null=belum dicek, true=ada website, false=tidak ada');
            $table->string('social_instagram')->nullable()->after('has_website');
            $table->string('social_facebook')->nullable()->after('social_instagram');
            $table->string('social_tiktok')->nullable()->after('social_facebook');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_places', function (Blueprint $table) {
            $table->dropColumn(['website', 'has_website', 'social_instagram', 'social_facebook', 'social_tiktok']);
        });

        Schema::table('temporary_places', function (Blueprint $table) {
            $table->dropColumn(['website', 'has_website', 'social_instagram', 'social_facebook', 'social_tiktok']);
        });
    }
};
