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
        Schema::table('seo_publications', function (Blueprint $table) {
            $table->string('medium_post_id')->nullable()->after('issuu_url');
            $table->string('medium_url')->nullable()->after('medium_post_id');
            $table->enum('medium_status', ['draft', 'public', 'unlisted'])->default('public')->after('medium_url');
            $table->text('medium_tags')->nullable()->after('medium_status');
            $table->string('medium_canonical_url')->nullable()->after('medium_tags');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seo_publications', function (Blueprint $table) {
            $table->dropColumn([
                'medium_post_id',
                'medium_url',
                'medium_status',
                'medium_tags',
                'medium_canonical_url'
            ]);
        });
    }
};
