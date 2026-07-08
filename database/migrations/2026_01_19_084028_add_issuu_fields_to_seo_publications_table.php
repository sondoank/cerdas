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
            $table->string('issuu_draft_slug')->nullable()->after('publication_url');
            $table->string('issuu_publication_id')->nullable()->after('issuu_draft_slug');
            $table->text('issuu_url')->nullable()->after('issuu_publication_id');
            $table->enum('upload_status', ['pending', 'uploading', 'processing', 'published', 'failed'])
                  ->default('pending')
                  ->after('issuu_url');
            $table->text('error_message')->nullable()->after('upload_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seo_publications', function (Blueprint $table) {
            $table->dropColumn([
                'issuu_draft_slug',
                'issuu_publication_id',
                'issuu_url',
                'upload_status',
                'error_message'
            ]);
        });
    }
};
