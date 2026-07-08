<?php

namespace App\Http\Controllers;

use App\Models\AutoReplyRule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class AutoReplyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $rules = AutoReplyRule::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('SocialMedia/AutoReply', [
            'rules' => $rules,
            'isSuperAdmin' => $user->role_id == 1
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'platform' => 'required|string',
            'trigger_type' => 'required|in:keyword,sentiment,all',
            'trigger_value' => 'nullable|string',
            'reply_template' => 'required|string',
            'use_ai' => 'boolean',
        ]);

        AutoReplyRule::create([
            'user_id' => Auth::id(),
            'platform' => $request->platform,
            'trigger_type' => $request->trigger_type,
            'trigger_value' => $request->trigger_value,
            'reply_template' => $request->reply_template,
            'use_ai' => $request->use_ai ?? false,
            'is_active' => true,
        ]);

        return redirect()->back()->with('success', 'Aturan auto-reply berhasil dibuat');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $rule = AutoReplyRule::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'platform' => 'required|string',
            'trigger_type' => 'required|in:keyword,sentiment,all',
            'trigger_value' => 'nullable|string',
            'reply_template' => 'required|string',
            'use_ai' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $rule->update($request->all());

        return redirect()->back()->with('success', 'Aturan auto-reply berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $rule = AutoReplyRule::where('user_id', Auth::id())->findOrFail($id);
        $rule->delete();

        return redirect()->back()->with('success', 'Aturan auto-reply berhasil dihapus');
    }

    /**
     * Toggle active status
     */
    public function toggle($id)
    {
        $rule = AutoReplyRule::where('user_id', Auth::id())->findOrFail($id);
        $rule->update(['is_active' => !$rule->is_active]);

        return redirect()->back()->with('success', 'Status aturan berhasil diubah');
    }

    /**
     * Facebook Webhook Endpoint
     */
    public function webhook(Request $request)
    {
        Log::info('Facebook Webhook Received: ', $request->all());

        // Facebook Webhook Verification
        if ($request->has('hub_mode') && $request->hub_mode == 'subscribe') {
            Log::info('Webhook verification attempt: ', [
                'token' => $request->hub_verify_token,
                'challenge' => $request->hub_challenge
            ]);

            if ($request->hub_verify_token == 'aiwhat_verify_token') {
                Log::info('Webhook verification SUCCESS');
                return response($request->hub_challenge);
            }
            Log::warning('Webhook verification FAILED: Invalid token');
        }

        // Process Webhook Data
        $input = $request->all();
        // Log::info('Facebook Webhook Received: ', $input);

        if (isset($input['object']) && $input['object'] === 'page') {
            foreach ($input['entry'] as $entry) {
                $pageId = (string) $entry['id'];
                
                if (!isset($entry['changes'])) continue;

                foreach ($entry['changes'] as $change) {
                    if ($change['field'] === 'feed' && isset($change['value']['item']) && $change['value']['item'] === 'comment' && $change['value']['verb'] === 'add') {
                        $this->processComment($pageId, $change['value']);
                    }
                }
            }
        }

        return response()->json(['status' => 'received']);
    }

    /**
     * Internal logic to process comment and send reply
     */
    private function processComment($pageId, $commentData)
    {
        Log::info("Processing comment on Page {$pageId}: ", $commentData);
        
        $commentId = $commentData['comment_id'] ?? null;
        $postId = $commentData['post_id'] ?? null;
        $message = $commentData['message'] ?? '';
        $senderId = $commentData['from']['id'] ?? null;

        if (!$commentId || !$senderId) {
            Log::warning("Missing commentId or senderId for Page {$pageId}");
            return;
        }

        // Rate limit: Only reply once per user per post
        $cacheKey = "fb_reply_{$pageId}_{$postId}_{$senderId}";
        if (Cache::has($cacheKey)) {
            Log::info("Rate limit: Already replied to sender {$senderId} on post {$postId} for page {$pageId}");
            return;
        }

        // Ignore if comment is from the page itself
        if ($senderId === $pageId) {
            Log::info("Ignoring self-comment on Page {$pageId}");
            return;
        }

        $account = \App\Models\SocialMediaAccount::where('account_id', $pageId)
            ->where('platform', 'facebook')
            ->first();

        if (!$account) {
            Log::warning("No SocialMediaAccount found for Facebook Page ID: {$pageId}");
            return;
        }

        Log::info("Found account ID {$account->id} for user {$account->user_id}");

        // Find matching rules for this user
        $rules = AutoReplyRule::where('user_id', $account->user_id)
            ->where('platform', 'facebook')
            ->where('is_active', true)
            ->get();

        Log::info("Found " . $rules->count() . " active rules for user {$account->user_id}");

        foreach ($rules as $rule) {
            $shouldReply = false;
            
            if ($rule->trigger_type === 'all') {
                $shouldReply = true;
            } elseif ($rule->trigger_type === 'keyword' && !empty($rule->trigger_value)) {
                $keywords = explode(',', $rule->trigger_value);
                foreach ($keywords as $keyword) {
                    if (stripos($message, trim($keyword)) !== false) {
                        $shouldReply = true;
                        Log::info("Rule ID {$rule->id} matched on keyword: " . trim($keyword));
                        break;
                    }
                }
            }

            if ($shouldReply) {
                Log::info("Attempting reply using Rule ID {$rule->id}");
                $replyMessage = $rule->reply_template;
                
                if ($rule->use_ai) {
                    try {
                        $aiResponse = \App\Helpers\Gemini::generateContent(
                            $account->user_id,
                            "Anda adalah asisten AI untuk halaman Facebook. Balas komentar pelanggan ini dengan ramah dan ringkas. Gunakan konteks atau instruksi ini untuk jawaban Anda: " . $rule->reply_template,
                            $message,
                            null,
                            $commentData['from']['name'] ?? 'Pelanggan'
                        );
                        $replyMessage = $aiResponse['choices'][0]['message']['content'] ?? $replyMessage;
                    } catch (\Exception $e) {
                        Log::error('AI AutoReply failed: ' . $e->getMessage());
                    }
                }

                try {
                    $fbService = app(\App\Services\SocialMedia\FacebookService::class);
                    $fbService->replyToComment($account, $commentId, $replyMessage);
                    Log::info("AutoReply success for comment {$commentId} on page {$pageId}");
                    
                    // Store in cache to prevent duplicate replies
                    Cache::put($cacheKey, true, now()->addYears(1));
                } catch (\Exception $e) {
                    Log::error("Failed to send Facebook reply: " . $e->getMessage());
                }
                
                // Stop after first matching rule
                break;
            }
        }
    }
}
