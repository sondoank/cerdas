<?php

namespace App\Console\Commands;

use App\Models\SocialMediaPost;
use App\Jobs\PostToSocialMediaJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ProcessScheduledPosts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'social-media:process-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process and dispatch scheduled social media posts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $posts = SocialMediaPost::where('status', 'scheduled')
            ->where('scheduled_at', '<=', now())
            ->get();

        if ($posts->isEmpty()) {
            return;
        }

        $this->info("Processing {$posts->count()} scheduled posts...");

        foreach ($posts as $post) {
            try {
                $this->info("Dispatching post ID: {$post->id}");
                
                // We use dispatchSync here to ensure it's processed by the cron execution
                // to avoid waiting for queue workers that might not be running.
                PostToSocialMediaJob::dispatchSync($post);
                
                $this->info("Successfully processed post ID: {$post->id}");
            } catch (\Exception $e) {
                $this->error("Failed to process post ID: {$post->id}: " . $e->getMessage());
                Log::error("Scheduled post failed", [
                    'post_id' => $post->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $this->info('Done!');
    }
}
