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
            $table->string('blogger_post_id')->nullable()->after('medium_canonical_url');
            $table->string('blogger_url')->nullable()->after('blogger_post_id');
            $table->string('blogger_blog_id')->nullable()->after('blogger_url');
            $table->enum('blogger_status', ['draft', 'live'])->default('live')->after('blogger_blog_id');
            $table->text('blogger_labels')->nullable()->after('blogger_status'); // JSON array
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seo_publications', function (Blueprint $table) {
            $table->dropColumn([
                'blogger_post_id',
                'blogger_url',
                'blogger_blog_id',
                'blogger_status',
                'blogger_labels'
            ]);
        });
    }
};
