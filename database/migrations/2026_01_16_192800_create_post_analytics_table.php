<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained('social_media_posts')->onDelete('cascade');
            $table->string('platform'); // facebook, instagram, etc
            $table->integer('likes')->default(0);
            $table->integer('comments')->default(0);
            $table->integer('shares')->default(0);
            $table->integer('views')->default(0);
            $table->decimal('engagement_rate', 5, 2)->default(0); // percentage
            $table->timestamp('fetched_at')->nullable();
            $table->timestamps();
            
            $table->index(['post_id', 'platform']);
            $table->index('fetched_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_analytics');
    }
};
