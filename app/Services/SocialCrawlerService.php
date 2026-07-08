<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SocialCrawlerService
{
    /**
     * Crawl a business website to extract Instagram, Facebook, and TikTok links.
     *
     * @param string $website
     * @return array
     */
    public function crawl(string $website): array
    {
        $results = [
            'instagram' => null,
            'facebook' => null,
            'tiktok' => null,
        ];

        if (empty($website)) {
            return $results;
        }

        // Standardize protocol
        if (!preg_match('/^https?:\/\//i', $website)) {
            $website = 'http://' . $website;
        }

        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/100.0.0.0 Safari/537.36'
                ])
                ->get($website);

            if ($response->successful()) {
                $html = $response->body();

                // 1. Extract from JSON-LD
                if (preg_match_all('/<script\b[^>]*type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is', $html, $jsonLdMatches)) {
                    foreach ($jsonLdMatches[1] as $jsonContent) {
                        $data = json_decode($jsonContent, true);
                        if (is_array($data)) {
                            $this->extractSocialsFromArray($data, $results);
                        }
                    }
                }

                // 2. Extract from Meta tags (Open Graph, Twitter, dll)
                if (preg_match_all('/<(?:meta)\b[^>]*(?:property|name)=["\'](og:description|og:title|description|og:url|twitter:creator|twitter:site)["\'][^>]*content=["\']([^"\']+)["\']/is', $html, $metaMatches, PREG_SET_ORDER)) {
                    foreach ($metaMatches as $match) {
                        $content = $match[2];
                        $lowerContent = strtolower($content);
                        if (preg_match('/^https?:\/\//i', $content)) {
                            if (strpos($lowerContent, 'instagram.com') !== false && !$results['instagram']) {
                                if (!preg_match('/instagram\.com\/(?:developer|about|directory|explore|press|legal|terms|privacy)\b/i', $lowerContent)) {
                                    $results['instagram'] = $content;
                                }
                            }
                            if ((strpos($lowerContent, 'facebook.com') !== false || strpos($lowerContent, 'fb.com') !== false) && !$results['facebook']) {
                                if (!preg_match('/facebook\.com\/(?:sharer|pages|groups|policies|about|privacy|business|legal)\b/i', $lowerContent)) {
                                    $results['facebook'] = $content;
                                }
                            }
                            if (strpos($lowerContent, 'tiktok.com') !== false && !$results['tiktok']) {
                                if (!preg_match('/tiktok\.com\/(?:about|legal|privacy|terms)\b/i', $lowerContent)) {
                                    $results['tiktok'] = $content;
                                }
                            }
                        }
                    }
                }

                // 3. Find all absolute/relative href links
                if (preg_match_all('/href=["\']((?:https?:)?\/\/[^"\']+)["\']/i', $html, $matches)) {
                    foreach ($matches[1] as $url) {
                        if (str_starts_with($url, '//')) {
                            $url = 'https:' . $url;
                        }
                        $lowerUrl = strtolower($url);

                        // Filter and extract Instagram
                        if (strpos($lowerUrl, 'instagram.com') !== false && !$results['instagram']) {
                            if (!preg_match('/instagram\.com\/(?:developer|about|directory|explore|press|legal|terms|privacy)\b/i', $lowerUrl)) {
                                $results['instagram'] = $url;
                            }
                        }

                        // Filter and extract Facebook
                        if ((strpos($lowerUrl, 'facebook.com') !== false || strpos($lowerUrl, 'fb.com') !== false) && !$results['facebook']) {
                            if (!preg_match('/facebook\.com\/(?:sharer|pages|groups|policies|about|privacy|business|legal)\b/i', $lowerUrl)) {
                                $results['facebook'] = $url;
                            }
                        }

                        // Filter and extract TikTok
                        if (strpos($lowerUrl, 'tiktok.com') !== false && !$results['tiktok']) {
                            if (!preg_match('/tiktok\.com\/(?:about|legal|privacy|terms)\b/i', $lowerUrl)) {
                                $results['tiktok'] = $url;
                            }
                        }
                    }
                }
            }

            // Fallback to Puppeteer if all results are null
            if ($results['instagram'] === null && $results['facebook'] === null && $results['tiktok'] === null) {
                Log::info("[SocialCrawlerService] HTML parse returned empty socials, running Puppeteer fallback for: {$website}");
                $fallbackResults = $this->runPuppeteerFallback($website);
                foreach (['instagram', 'facebook', 'tiktok'] as $key) {
                    if (!empty($fallbackResults[$key])) {
                        $results[$key] = $fallbackResults[$key];
                    }
                }
            }

            // Clean up paths (remove query params like ?igsh=..., trailing slashes)
            foreach (['instagram', 'facebook', 'tiktok'] as $key) {
                if ($results[$key]) {
                    $results[$key] = preg_replace('/\?.*/', '', $results[$key]);
                    $results[$key] = rtrim($results[$key], '/');
                }
            }

        } catch (\Exception $e) {
            Log::warning("[SocialCrawlerService] Failed to crawl {$website}: " . $e->getMessage());
        }

        return $results;
    }

    /**
     * Helper to recursively extract socials from structured JSON arrays.
     */
    private function extractSocialsFromArray(array $data, array &$results): void
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $this->extractSocialsFromArray($value, $results);
            } elseif (is_string($value)) {
                $lowerUrl = strtolower($value);
                if (preg_match('/^https?:\/\//i', $value)) {
                    if (strpos($lowerUrl, 'instagram.com') !== false && !$results['instagram']) {
                        if (!preg_match('/instagram\.com\/(?:developer|about|directory|explore|press|legal|terms|privacy)\b/i', $lowerUrl)) {
                            $results['instagram'] = $value;
                        }
                    }
                    if ((strpos($lowerUrl, 'facebook.com') !== false || strpos($lowerUrl, 'fb.com') !== false) && !$results['facebook']) {
                        if (!preg_match('/facebook\.com\/(?:sharer|pages|groups|policies|about|privacy|business|legal)\b/i', $lowerUrl)) {
                            $results['facebook'] = $value;
                        }
                    }
                    if (strpos($lowerUrl, 'tiktok.com') !== false && !$results['tiktok']) {
                        if (!preg_match('/tiktok\.com\/(?:about|legal|privacy|terms)\b/i', $lowerUrl)) {
                            $results['tiktok'] = $value;
                        }
                    }
                }
            }
        }
    }

    /**
     * Run the Puppeteer fallback script.
     */
    private function runPuppeteerFallback(string $website): array
    {
        $scriptPath = base_path('scripts/social-scraper.js');
        if (!file_exists($scriptPath)) {
            Log::warning('[SocialCrawlerService] Fallback script not found: ' . $scriptPath);
            return [];
        }

        $safeUrl = \escapeshellarg($website);
        $nodeBin = trim(\shell_exec('ls /www/server/nodejs/v22.16.0/bin/node 2>/dev/null') ?: '');
        if (empty($nodeBin)) {
            $nodeBin = trim(\shell_exec('which node 2>/dev/null') ?: 'node');
        }
        $command = "$nodeBin $scriptPath $safeUrl 2>/dev/null";

        Log::info('[SocialCrawlerService] Running fallback: ' . $command);

        $output = [];
        $exitCode = 0;
        \exec($command, $output, $exitCode);

        $json = implode('', $output);
        if (empty($json)) {
            Log::warning('[SocialCrawlerService] No output from fallback script.');
            return [];
        }

        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }
}
