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
        Schema::table('blog_articles', function (Blueprint $table) {
            $table->string('title_en')->nullable()->after('title');
            $table->longText('content_id')->nullable()->after('slug');
            $table->longText('content_en')->nullable()->after('content_id');
            $table->text('meta_description_id')->nullable()->after('content_en');
            $table->text('meta_description_en')->nullable()->after('meta_description_id');
            $table->text('meta_keywords_id')->nullable()->after('meta_description_en');
            $table->text('meta_keywords_en')->nullable()->after('meta_keywords_id');
            $table->string('thumbnail')->nullable()->after('meta_keywords_en');
            $table->string('category')->nullable()->after('thumbnail');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blog_articles', function (Blueprint $table) {
            $table->dropColumn([
                'title_en',
                'content_id',
                'content_en',
                'meta_description_id',
                'meta_description_en',
                'meta_keywords_id',
                'meta_keywords_en',
                'thumbnail',
                'category'
            ]);
        });
    }
};
