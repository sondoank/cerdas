<?php

namespace App\Jobs;

use App\Models\TemporaryPlace;
use App\Models\AiTransaction;
use App\Models\User;
use App\Services\ScraperService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class EnrichPlacesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Number of places to process per batch.
     */
    protected int $batchSize = 5;

    /**
     * Classify phone number to mobile or landline.
     * HP (Mobile): diawali 08, +628, 628 (Rp 50)
     * Rumah/Kantor (Landline): diawali kode area Indonesia lainnya (Rp 25)
     */
    private function classifyPhoneNumber($phone)
    {
        if (empty($phone)) {
            return 'landline';
        }

        // Bersihkan semua karakter kecuali digit
        $clean = preg_replace('/[^0-9]/', '', $phone);

        // Standarisasi prefix 62 ke 0
        if (str_starts_with($clean, '62')) {
            $clean = '0' . substr($clean, 2);
        }

        // HP Indonesia diawali 08, diikuti [1-3, 5-9], dengan panjang total 10-13 digit
        if (preg_match('/^08[1-3,5-9]\d{7,10}$/', $clean)) {
            return 'mobile';
        }

        return 'landline';
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Auto-reset stale processing entries older than 5 minutes back to pending to prevent hangs
        TemporaryPlace::where('enrich_status', 'processing')
            ->where('updated_at', '<', now()->subMinutes(5))
            ->update(['enrich_status' => 'pending']);

        $pending = TemporaryPlace::where('enrich_status', 'pending')->get();
        if ($pending->isEmpty()) {
            Log::info('[EnrichPlacesJob] No pending places to process.');
            return;
        }

        Log::info('[EnrichPlacesJob] Starting enrichment for ' . $pending->count() . ' places.');
        $scraper = app(ScraperService::class);
        $stats = [];

        $pending->chunk($this->batchSize)->each(function ($batch) use ($scraper, &$stats) {
            // Mark batch as processing
            TemporaryPlace::whereIn('id', $batch->pluck('id'))->update(['enrich_status' => 'processing']);

            $queries = [];
            $lookupMap = [];
            foreach ($batch as $place) {
                $searchQuery = $place->name;
                $cityOrLoc = $place->city ?: '';
                if (!empty($cityOrLoc)) {
                    $searchQuery .= ' ' . $cityOrLoc;
                }
                $queries[] = $searchQuery;
                $lookupMap[$searchQuery][] = $place; // Store as an array to prevent overwriting duplicates
            }

            $gmapsResults = $scraper->scrapeGoogleMapsBulk($queries);
            $gmapsLookup = [];
            foreach ($gmapsResults as $gItem) {
                if (!empty($gItem['query_key'])) {
                    $gmapsLookup[$gItem['query_key']] = $gItem;
                }
            }

            foreach ($lookupMap as $searchQuery => $placesList) {
                if (isset($gmapsLookup[$searchQuery]) && !empty($gmapsLookup[$searchQuery]['phone'])) {
                    $gItem = $gmapsLookup[$searchQuery];
                    foreach ($placesList as $place) {
                        $phone = $gItem['phone'];
                        $user = User::find($place->user_id);
                        $isSuperAdmin = $user && $user->role_id === 1;

                        if (!isset($stats[$place->user_id])) {
                            $stats[$place->user_id] = ['success' => 0, 'failed' => 0];
                        }

                        if ($user && !$isSuperAdmin) {
                            $type = $this->classifyPhoneNumber($phone);
                            $cost = ($type === 'mobile') ? 50 : 25;
                            $typeName = ($type === 'mobile') ? 'HP' : 'Telepon Rumah/Kantor';

                            try {
                                $desc = "Pencarian Radar Scraper (Enrichment): Menemukan nomor {$typeName} ({$phone}) untuk tempat '{$place->name}'.";
                                AiTransaction::logAndDeduct($user->id, 'Data Jelajah - Radar Scraper', $cost, $desc);
                            } catch (\Exception $e) {
                                Log::warning("[EnrichPlacesJob] Saldo tidak cukup untuk user ID {$user->id} saat mencatat tempat '{$place->name}'. Menghapus data.");
                                $place->delete();
                                $stats[$place->user_id]['failed']++;
                                continue;
                            }
                        }

                        $place->phone = $phone;
                        
                        // Update name and address if Google Maps found a better match (important for dummy fallbacks)
                        if (!empty($gItem['name']) && strlen($gItem['name']) > 3) {
                            $place->name = $gItem['name'];
                        }
                        if (!empty($gItem['address'])) {
                            $place->address = $gItem['address'];
                        }
                        
                        if (!empty($gItem['email'])) {
                            $place->email = $gItem['email'];
                        }
                        if (empty($place->rating) && !empty($gItem['rating'])) {
                            $place->rating = $gItem['rating'];
                        }
                        if (!empty($gItem['website'])) {
                            $place->website = $gItem['website'];
                            $place->has_website = true;
                        }
                        $place->source = ($place->source ?? 'osm') . '+gmaps';

                        // Premium Feature: Social Media Extraction
                        if (!empty($place->website)) {
                            try {
                                $socialCrawler = app(\App\Services\SocialCrawlerService::class);
                                $socialLinks = $socialCrawler->crawl($place->website);

                                $foundSocials = [];
                                foreach (['instagram', 'facebook', 'tiktok'] as $network) {
                                    if (!empty($socialLinks[$network])) {
                                        $col = 'social_' . $network;
                                        $place->$col = $socialLinks[$network];
                                        $foundSocials[] = ucfirst($network);
                                    }
                                }

                                if (!empty($foundSocials) && $user && !$isSuperAdmin) {
                                    $socialCount = count($foundSocials);
                                    $socialCost = $socialCount * 10; // Rp 10 / found link
                                    $socialNames = implode(', ', $foundSocials);
                                    
                                    $desc = "Ekstraksi Akun Sosial Media (Radar Scraper): Berhasil mengekstrak {$socialCount} akun ({$socialNames}) untuk tempat '{$place->name}'.";
                                    AiTransaction::logAndDeduct($user->id, 'Data Jelajah - Ekstraksi Sosmed', $socialCost, $desc);
                                }
                            } catch (\Exception $e) {
                                Log::warning("[EnrichPlacesJob] Gagal crawl sosmed / potong saldo: " . $e->getMessage());
                            }
                        }

                        $place->enrich_status = 'success';
                        $place->save();
                        $stats[$place->user_id]['success']++;
                    }
                } else {
                    // No phone found – mark as 'failed' instead of deleting so user can still see the data
                    foreach ($placesList as $place) {
                        if (!isset($stats[$place->user_id])) {
                            $stats[$place->user_id] = ['success' => 0, 'failed' => 0];
                        }
                        $place->enrich_status = 'failed';
                        $place->save();
                        $stats[$place->user_id]['failed']++;
                    }
                }
            }
        });

        // Broadcast EnrichmentCompleted event for each user
        foreach ($stats as $userId => $stat) {
            try {
                event(new \App\Events\EnrichmentCompleted(
                    $userId,
                    $stat['success'],
                    $stat['failed'],
                    "Pengayaan data Anda selesai! {$stat['success']} berhasil di-enrich, {$stat['failed']} gagal (dihapus)."
                ));
                Log::info("[EnrichPlacesJob] Broadcasted EnrichmentCompleted for user {$userId}: Success={$stat['success']}, Failed={$stat['failed']}");
            } catch (\Exception $e) {
                Log::warning("[EnrichPlacesJob] Gagal broadcast event untuk user ID {$userId}: " . $e->getMessage());
            }
        }
    }
}
?>
