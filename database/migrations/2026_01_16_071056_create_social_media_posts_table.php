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
        Schema::create('social_media_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title')->nullable();
            $table->text('content'); // Post text/caption
            $table->string('media_type')->default('text'); // text, image, video, carousel, reel, story
            $table->json('media_urls')->nullable(); // Array of media file paths/URLs
            $table->json('platforms'); // ['facebook', 'instagram', 'twitter']
            $table->json('selected_accounts')->nullable(); // Specific account IDs per platform
            $table->timestamp('scheduled_at')->nullable(); // NULL = post immediately
            $table->string('status')->default('draft'); // draft, scheduled, posting, posted, failed, partial
            $table->timestamp('posted_at')->nullable();
            $table->json('platform_post_ids')->nullable(); // {facebook: '123', instagram: '456'}
            $table->json('platform_urls')->nullable(); // {facebook: 'https://...', instagram: 'https://...'}
            $table->json('analytics')->nullable(); // {facebook: {likes: 10, comments: 5}, ...}
            $table->json('error_log')->nullable(); // Array of error messages per platform
            $table->integer('retry_count')->default(0);
            $table->timestamp('last_retry_at')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Allow soft delete for post history
            
            // Indexes
            $table->index(['user_id', 'status']);
            $table->index('scheduled_at');
            $table->index('posted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_media_posts');
    }
};
