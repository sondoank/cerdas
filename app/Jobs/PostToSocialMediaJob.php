<?php

namespace App\Jobs;

use App\Models\SocialMediaAccount;
use App\Models\SocialMediaPost;
use App\Services\SocialMedia\FacebookService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PostToSocialMediaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $post;
    public $tries = 3;
    public $timeout = 600; // Increased to 10 minutes for large media uploads

    public function __construct(SocialMediaPost $post)
    {
        $this->post = $post;
    }

    public function handle()
    {
        $this->post->update(['status' => 'posting']);

        $platformPostIds = [];
        $platformUrls = [];
        $errors = [];
        $successCount = 0;

        foreach ($this->post->platforms as $platform) {
            try {
                // Get active accounts for this platform
                $accounts = SocialMediaAccount::where('user_id', $this->post->user_id)
                    ->where('platform', $platform)
                    ->where('is_active', true)
                    ->get();

                if ($accounts->isEmpty()) {
                    $errors[$platform] = 'No active account found';
                    continue;
                }

                    // Post to each account
                    foreach ($accounts as $account) {
                        /** @var SocialMediaAccount $account */
                        // Skip if specific accounts selected and this isn't one
                        if (!empty($this->post->selected_accounts[$platform]) && 
                            !in_array($account->id, $this->post->selected_accounts[$platform])) {
                            continue;
                        }

                        if ($platform === 'facebook') {
                            $result = $this->postToFacebook($account);
                            $platformPostIds[$platform][] = $result['id'];
                            $platformUrls[$platform][] = "https://facebook.com/{$result['id']}";
                            $successCount++;
                        } elseif ($platform === 'telegram') {
                            $result = $this->postToTelegram($account);
                            $platformPostIds[$platform][] = $result['platform_post_id'];
                            $platformUrls[$platform][] = $result['platform_url'];
                            $successCount++;
                        } elseif ($platform === 'linkedin') {
                            $result = $this->postToLinkedIn($account);
                            // LinkedIn UGC posts return specific IDs
                            $platformPostIds[$platform][] = $result['id'];
                            // Generic URL for now or improve if possible
                            $platformUrls[$platform][] = "https://www.linkedin.com/feed/update/{$result['id']}/";
                            $successCount++;
                        }
                        // Add other platforms here
                    }

            } catch (\Exception $e) {
                Log::error("Failed to post to {$platform}", [
                    'post_id' => $this->post->id,
                    'error' => $e->getMessage(),
                ]);
                $errors[$platform] = $e->getMessage();
            }
        }

        // Update post status
        if ($successCount === 0) {
            $this->post->update([
                'status' => 'failed',
                'error_log' => $errors,
            ]);
        } elseif ($successCount < count($this->post->platforms)) {
            $this->post->update([
                'status' => 'partial',
                'posted_at' => now(),
                'platform_post_ids' => $platformPostIds,
                'platform_urls' => $platformUrls,
                'error_log' => $errors,
            ]);
        } else {
            $this->post->update([
                'status' => 'posted',
                'posted_at' => now(),
                'platform_post_ids' => $platformPostIds,
                'platform_urls' => $platformUrls,
            ]);
        }
    }

    protected function postToFacebook(SocialMediaAccount $account): array
    {
        $service = new FacebookService();
        return $service->postToPage($account, $this->post);
    }

    protected function postToTelegram(SocialMediaAccount $account): array
    {
        $service = new \App\Services\SocialMedia\TelegramService();
        return $service->postToChannel($account, $this->post);
    }

    protected function postToLinkedIn(SocialMediaAccount $account): array
    {
        $service = new \App\Services\SocialMedia\LinkedInService();
        return $service->postToFeed($account, $this->post);
    }

    public function failed(\Throwable $exception)
    {
        $this->post->update([
            'status' => 'failed',
            'error_log' => ['job_failed' => $exception->getMessage()],
        ]);
    }
}
