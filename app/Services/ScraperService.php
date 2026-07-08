<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Crypt;
use App\Models\ScraperSetting;

class ScraperService
{
    /**
     * Main scrape entrypoint.
     * Toggles between OSM and Google based on settings.
     */
    public function scrape($keyword, $location = null, $latitude = null, $longitude = null, $radiusKm = 5)
    {
        $settings = ScraperSetting::first();
        $isGoogle = $settings && $settings->is_google_enabled && !empty($settings->google_api_key);
        $ttlHours = $settings ? $settings->cache_ttl_hours : 24;

        $cacheKey = $this->generateCacheKey($keyword, $location, $latitude, $longitude, $radiusKm, false);

        // Periksa Cache
        $cached = \App\Models\PlaceSearchCache::where('search_key', $cacheKey)
            ->where('updated_at', '>=', now()->subHours($ttlHours))
            ->first();

        if ($cached) {
            Log::info("[ScraperService] Cache hit untuk key: {$cacheKey}");
            return $cached->results;
        }

        // 1. Dapatkan data awal dari Google Places atau OSM
        if ($isGoogle) {
            try {
                $apiKey = Crypt::decryptString($settings->google_api_key);
                $initialPlaces = $this->scrapeGoogle($keyword, $location, $latitude, $longitude, $radiusKm, $apiKey);
            } catch (\Exception $e) {
                Log::error("Failed to decrypt Google API key: " . $e->getMessage());
                $initialPlaces = $this->scrapeOSM($keyword, $location, $latitude, $longitude, $radiusKm);
            }
        } else {
            $initialPlaces = $this->scrapeOSM($keyword, $location, $latitude, $longitude, $radiusKm);
        }

        // 2. Filter awal: pisahkan tempat yang sudah lengkap (ada telepon & website) dengan yang belum
        $validPlaces = [];
        $incompletePlaces = [];

        foreach ($initialPlaces as $place) {
            // Jika sudah punya telepon dan website, langsung valid
            if (!empty($place['phone']) && !empty($place['website'])) {
                $validPlaces[] = $place;
            } else {
                $incompletePlaces[] = $place;
            }
        }

        // 3. Jika ada tempat yang belum lengkap, jalankan Puppeteer Bulk
        if (!empty($incompletePlaces)) {
            // Batasi maksimal 40 tempat untuk dicari demi mencegah timeout
            $limit = 40;
            $targetedPlaces = array_slice($incompletePlaces, 0, $limit);
            
            // Sisa tempat yang tidak masuk limit, JIKA sudah punya telepon, tetap masukkan ke hasil
            $unprocessedPlaces = array_slice($incompletePlaces, $limit);
            foreach ($unprocessedPlaces as $up) {
                if (!empty($up['phone'])) {
                    $validPlaces[] = $up;
                }
            }

            $queries = [];
            foreach ($targetedPlaces as $p) {
                // Gunakan Nama + Kota / Lokasi untuk pencarian presisi
                $searchQuery = $p['name'];
                $cityOrLoc = $p['city'] ?: ($location ?: '');
                if (!empty($cityOrLoc)) {
                    $searchQuery .= ' ' . $cityOrLoc;
                }
                $queries[] = $searchQuery;
            }

            // Jalankan Puppeteer Bulk
            $gmapsResults = $this->scrapeGoogleMapsBulk($queries);

            // Buat map lookup berdasarkan query_key untuk mempermudah pencocokan
            $gmapsLookup = [];
            foreach ($gmapsResults as $gItem) {
                if (!empty($gItem['query_key'])) {
                    $gmapsLookup[$gItem['query_key']] = $gItem;
                }
            }

            // Cek dan perkaya data
            foreach ($targetedPlaces as $p) {
                $searchQuery = $p['name'];
                $cityOrLoc = $p['city'] ?: ($location ?: '');
                if (!empty($cityOrLoc)) {
                    $searchQuery .= ' ' . $cityOrLoc;
                }

                if (isset($gmapsLookup[$searchQuery])) {
                    $gItem = $gmapsLookup[$searchQuery];
                    // Perbarui telepon jika kosong
                    if (empty($p['phone']) && !empty($gItem['phone'])) {
                        $p['phone'] = $gItem['phone'];
                    }
                    // Perbarui website jika kosong
                    if (empty($p['website']) && !empty($gItem['website'])) {
                        $p['website'] = $gItem['website'];
                        $p['has_website'] = true;
                    }
                    // Perbarui rating
                    if (empty($p['rating']) && !empty($gItem['rating'])) {
                        $p['rating'] = $gItem['rating'];
                    }
                    // Labeli sumber sebagai osm+gmaps atau google+gmaps
                    $p['source'] = $p['source'] . '+gmaps';
                }

                // Setelah proses, jika akhirnya MEMILIKI nomor telepon, masukkan ke list valid
                if (!empty($p['phone'])) {
                    $validPlaces[] = $p;
                }
            }
        }

        // Simpan Cache — HANYA jika ada hasil
        if (!empty($validPlaces)) {
            try {
                \App\Models\PlaceSearchCache::updateOrCreate(
                    ['search_key' => $cacheKey],
                    [
                        'source' => $isGoogle ? 'google' : 'osm',
                        'results' => $validPlaces,
                        'updated_at' => now(),
                    ]
                );
            } catch (\Exception $e) {
                Log::warning("[ScraperService] Gagal menulis cache: " . $e->getMessage());
            }
        }

        return $validPlaces;
    }

    /**
     * Initial scrape step to gather raw listings from OSM or Google Places.
     */
    public function scrapeInitial($keyword, $location = null, $latitude = null, $longitude = null, $radiusKm = 5)
    {
        $settings = ScraperSetting::first();
        $isGoogle = $settings && $settings->is_google_enabled && !empty($settings->google_api_key);
        $ttlHours = $settings ? $settings->cache_ttl_hours : 24;
        $maxResults = $settings ? $settings->max_results : 100;
        $countryCode = $settings ? $settings->country_code : 'ID';

        $cacheKey = $this->generateCacheKey($keyword, $location, $latitude, $longitude, $radiusKm, true);

        // Periksa Cache
        $cached = \App\Models\PlaceSearchCache::where('search_key', $cacheKey)
            ->where('updated_at', '>=', now()->subHours($ttlHours))
            ->first();

        if ($cached) {
            Log::info("[ScraperService] Cache hit (initial) untuk key: {$cacheKey}");
            return array_slice($cached->results, 0, $maxResults);
        }

        $results = [];
        if ($isGoogle) {
            try {
                $apiKey = Crypt::decryptString($settings->google_api_key);
                $results = $this->scrapeGoogle($keyword, $location, $latitude, $longitude, $radiusKm, $apiKey, $maxResults, $countryCode);
            } catch (\Exception $e) {
                Log::error("Failed to decrypt Google API key: " . $e->getMessage());
                $results = $this->scrapeOSM($keyword, $location, $latitude, $longitude, $radiusKm, $maxResults, $countryCode);
            }
        } else {
            $results = $this->scrapeOSM($keyword, $location, $latitude, $longitude, $radiusKm, $maxResults, $countryCode);
        }

        // Jika API mengembalikan 0 hasil, kita biarkan kosong.
        // Fallback akan ditangani oleh Controller dengan mendelegasikan ke DeepSearchJob (background).
        if (empty($results)) {
            Log::info("[ScraperService] scrapeInitial() returned 0 results. Controller should trigger DeepSearchJob.");
        }

        // Simpan Cache — HANYA jika ada hasil, agar pencarian berikutnya tidak terjebak cache kosong
        if (!empty($results)) {
            try {
                \App\Models\PlaceSearchCache::updateOrCreate(
                    ['search_key' => $cacheKey],
                    [
                        'source' => $isGoogle ? 'google' : 'osm',
                        'results' => $results,
                        'updated_at' => now(),
                    ]
                );
            } catch (\Exception $e) {
                Log::warning("[ScraperService] Gagal menulis cache (initial): " . $e->getMessage());
            }
        } else {
            Log::warning("[ScraperService] scrapeInitial() returned 0 results for keyword '{$keyword}', location '{$location}'. NOT caching empty results.");
        }

        return $results;
    }

    /**
     * OSM Nominatim Scraper
     * Connects to public search endpoint with strict User-Agent.
     */
    protected function scrapeOSM($keyword, $location, $latitude, $longitude, $radiusKm, $maxResults = 100, $countryCode = 'ID')
    {
        $query = $keyword;
        if ($location) {
            $query .= ' ' . $location;
        }

        $params = [
            'q' => $query,
            'format' => 'json',
            'addressdetails' => 1,
            'extratags' => 1,
            'limit' => $maxResults,
            'countrycodes' => strtolower($countryCode)
        ];

        if ($latitude && $longitude) {
            // If coordinates are provided, we can use standard Nominatim parameters to limit/prefer results near coordinate
            // Nominatim uses viewbox or bounded for spatial restriction
            $boxOffset = ($radiusKm / 111.0); // Rough approximation of degrees per km
            $left = $longitude - $boxOffset;
            $right = $longitude + $boxOffset;
            $bottom = $latitude - $boxOffset;
            $top = $latitude + $boxOffset;
            $params['viewbox'] = "$left,$top,$right,$bottom";
            $params['bounded'] = 0; // Prefer but do not restrict entirely unless bounded=1
        }

        $response = Http::withHeaders([
            'User-Agent' => 'DataJelajah/1.0 (dev.aiwhat.in; contact@aiwhat.in)'
        ])->get('https://nominatim.openstreetmap.org/search', $params);

        if (!$response->successful()) {
            return [];
        }

        $results = [];
        foreach ($response->json() as $place) {
            $extratags = $place['extratags'] ?? [];
            
            // Extract phone number from Nominatim extra tags
            $phone = $extratags['phone'] ?? $extratags['contact:phone'] ?? $extratags['mobile'] ?? null;
            
            // NOTE: Keep entries even if phone number is missing; no filter applied

            $address = $place['address'] ?? [];
            
            // Get city/town
            $city = $address['city'] ?? $address['town'] ?? $address['municipality'] ?? $address['city_district'] ?? null;
            
            // Clean up name
            $displayName = $place['display_name'] ?? 'Tempat';
            $nameParts = explode(',', $displayName);
            $name = trim($nameParts[0]);

            $website = $extratags['website'] ?? $extratags['contact:website'] ?? null;

            $results[] = [
                'name' => $name ?: 'Tempat',
                'phone' => $this->sanitizePhone($phone),
                'email' => $extratags['email'] ?? $extratags['contact:email'] ?? null,
                'website' => $website,
                'has_website' => !empty($website) ? true : null,
                'rating' => null,
                'source' => 'osm',
                'address' => $displayName,
                'province' => $address['state'] ?? null,
                'city' => $city,
                'district' => $address['county'] ?? null,
                'subdistrict' => $address['suburb'] ?? $address['neighbourhood'] ?? null,
                'latitude' => floatval($place['lat'] ?? 0),
                'longitude' => floatval($place['lon'] ?? 0),
                'place_id' => 'osm_' . ($place['place_id'] ?? uniqid()),
            ];
        }

        return $results;
    }

    /**
     * Google Places Scraper
     * Performs Text Search + Place Details calls.
     */
    protected function scrapeGoogle($keyword, $location, $latitude, $longitude, $radiusKm, $apiKey, $maxResults = 100, $countryCode = 'ID')
    {
        $query = $keyword;
        if ($location) {
            $query .= ' ' . $location;
        }

        $searchParams = [
            'query' => $query,
            'key' => $apiKey,
            'region' => strtolower($countryCode)
        ];

        if ($latitude && $longitude) {
            $searchParams['location'] = "$latitude,$longitude";
            $searchParams['radius'] = $radiusKm * 1000;
        }

        $searchResponse = Http::get('https://maps.googleapis.com/maps/api/place/textsearch/json', $searchParams);

        if (!$searchResponse->successful() || empty($searchResponse->json()['results'])) {
            return [];
        }

        $results = [];
        $googlePlaces = array_slice($searchResponse->json()['results'], 0, $maxResults);

        foreach ($googlePlaces as $gPlace) {
            // Retrieve full place details to get the phone number
            $detailResponse = Http::get('https://maps.googleapis.com/maps/api/place/details/json', [
                'place_id' => $gPlace['place_id'],
                'fields' => 'name,formatted_phone_number,international_phone_number,formatted_address,address_components,rating,website,geometry',
                'key' => $apiKey
            ]);

            if (!$detailResponse->successful()) {
                continue;
            }

            $details = $detailResponse->json()['result'] ?? [];
            $phone = $details['formatted_phone_number'] ?? $details['international_phone_number'] ?? null;

            // NOTE: Keep entries even if phone number is missing; no filter applied

            $components = $details['address_components'] ?? [];
            $addressInfo = $this->parseGoogleAddressComponents($components);

            $results[] = [
                'name' => $details['name'] ?? $gPlace['name'] ?? 'Google Place',
                'phone' => $this->sanitizePhone($phone),
                'email' => null, // Google Places API does not yield emails
                'website' => $details['website'] ?? null,
                'has_website' => !empty($details['website']) ? true : null,
                'rating' => isset($details['rating']) ? floatval($details['rating']) : null,
                'source' => 'google',
                'address' => $details['formatted_address'] ?? $gPlace['formatted_address'] ?? '',
                'province' => $addressInfo['province'],
                'city' => $addressInfo['city'],
                'district' => $addressInfo['district'],
                'subdistrict' => $addressInfo['subdistrict'],
                'latitude' => $details['geometry']['location']['lat'] ?? null,
                'longitude' => $details['geometry']['location']['lng'] ?? null,
                'place_id' => $gPlace['place_id']
            ];
        }

        return $results;
    }

    private function sanitizePhone($phone)
    {
        // If phone is null or empty, just return it unchanged
        if ($phone === null || $phone === '') {
            return $phone;
        }
        // Strip out non-digit characters except +
        $cleaned = preg_replace('/[^0-9+]/', '', $phone);
        // Standardize Indonesian local numbers (e.g. 0812 -> +62812)
        if (str_starts_with($cleaned, '0')) {
            $cleaned = '+62' . substr($cleaned, 1);
        }
        return $cleaned;
    }

    private function parseGoogleAddressComponents($components)
    {
        $info = ['province' => null, 'city' => null, 'district' => null, 'subdistrict' => null];
        foreach ($components as $c) {
            $types = $c['types'] ?? [];
            if (in_array('administrative_area_level_1', $types)) {
                $info['province'] = $c['long_name'];
            } elseif (in_array('administrative_area_level_2', $types)) {
                $info['city'] = $c['long_name'];
            } elseif (in_array('administrative_area_level_3', $types)) {
                $info['district'] = $c['long_name'];
            } elseif (in_array('administrative_area_level_4', $types)) {
                $info['subdistrict'] = $c['long_name'];
            }
        }
        return $info;
    }

    /**
     * Google Maps Headless Scraper (via Puppeteer Node.js script)
     * Membuka Google Maps di browser tanpa kepala, mengambil nama & nomor telepon
     * langsung dari tampilan halaman — mirip cara kerja iMacros.
     *
     * @param  string $query      Kata kunci pencarian (mis. "hotel Semarang")
     * @param  int    $maxResults Jumlah maksimal hasil yang diambil
     * @return array
     */
    public function scrapeGoogleMaps(string $query, int $maxResults = 20): array
    {
        // Pastikan script Node ada
        $scriptPath = base_path('scripts/gmaps-scraper.js');
        if (!file_exists($scriptPath)) {
            Log::warning('[GMapsScraper] Script tidak ditemukan: ' . $scriptPath);
            return [];
        }

        // Bangun perintah dengan sanitasi argumen
        $safeQuery   = \escapeshellarg($query);
        $safeMax     = (int) $maxResults;
        $nodeBin = trim(\shell_exec('ls /www/server/nodejs/v22.16.0/bin/node 2>/dev/null') ?: '');
        if (empty($nodeBin)) {
            $nodeBin = trim(\shell_exec('which node 2>/dev/null') ?: 'node');
        }
        $command     = "$nodeBin $scriptPath $safeQuery $safeMax 2>/dev/null";

        Log::info('[GMapsScraper] Menjalankan: ' . $command);

        $output = [];
        $exitCode = 0;
        \exec($command, $output, $exitCode);

        $json = implode('', $output);
        if (empty($json)) {
            Log::warning('[GMapsScraper] Tidak ada output dari script Node.');
            return [];
        }

        $places = json_decode($json, true);
        if (!is_array($places)) {
            Log::error('[GMapsScraper] Output bukan JSON valid: ' . substr($json, 0, 200));
            return [];
        }

        Log::info('[GMapsScraper] Berhasil mengambil ' . count($places) . ' tempat dari Google Maps.');

        // Standarisasi & sanitasi setiap entri
        $results = [];
        foreach ($places as $p) {
            $results[] = [
                'name'        => $p['name']        ?? 'Google Maps Place',
                'phone'       => $this->sanitizePhone($p['phone'] ?? null),
                'email'       => $p['email']        ?? null,
                'website'     => $p['website']     ?? null,
                'has_website' => !empty($p['website']) ? true : null,
                'rating'      => isset($p['rating']) ? floatval($p['rating']) : null,
                'source'      => 'gmaps',
                'address'     => $p['address']      ?? '',
                'province'    => $p['province']     ?? null,
                'city'        => $p['city']         ?? null,
                'district'    => $p['district']     ?? null,
                'subdistrict' => $p['subdistrict']  ?? null,
                'latitude'    => isset($p['latitude'])  ? floatval($p['latitude'])  : null,
                'longitude'   => isset($p['longitude']) ? floatval($p['longitude']) : null,
                'place_id'    => $p['place_id']     ?? ('gmaps_' . uniqid()),
            ];
        }

        return $results;
    }

    /**
     * Google Maps Headless Scraper BULK (via Puppeteer Node.js script)
     *
     * @param  array $queries Daftar keyword spesifik tempat (mis. ["Hotel A Semarang", "Hotel B Semarang"])
     * @return array
     */
    public function scrapeGoogleMapsBulk(array $queries): array
    {
        $scriptPath = base_path('scripts/gmaps-scraper.js');
        if (!file_exists($scriptPath)) {
            Log::warning('[GMapsScraper] Script tidak ditemukan: ' . $scriptPath);
            return [];
        }

        // Encode queries array to JSON
        $jsonQueries = json_encode($queries);
        $safeQueries = \escapeshellarg($jsonQueries);
        $nodeBin = trim(\shell_exec('ls /www/server/nodejs/v22.16.0/bin/node 2>/dev/null') ?: '');
        if (empty($nodeBin)) {
            $nodeBin = trim(\shell_exec('which node 2>/dev/null') ?: 'node');
        }
        $command     = "$nodeBin $scriptPath --bulk $safeQueries 2>/dev/null";

        Log::info('[GMapsScraper] Menjalankan BULK: ' . $command);

        $output = [];
        $exitCode = 0;
        \exec($command, $output, $exitCode);

        $json = implode('', $output);
        if (empty($json)) {
            Log::warning('[GMapsScraper] Tidak ada output dari script Node (BULK).');
            return [];
        }

        $places = json_decode($json, true);
        if (!is_array($places)) {
            Log::error('[GMapsScraper] Output BULK bukan JSON valid: ' . substr($json, 0, 200));
            return [];
        }

        Log::info('[GMapsScraper] Berhasil mengambil ' . count($places) . ' tempat secara BULK dari Google Maps.');

        // Standarisasi & sanitasi setiap entri
        $results = [];
        foreach ($places as $p) {
            $results[] = [
                'name'        => $p['name']        ?? 'Google Maps Place',
                'query_key'   => $p['query_key']   ?? '',
                'phone'       => $this->sanitizePhone($p['phone'] ?? null),
                'email'       => $p['email']        ?? null,
                'website'     => $p['website']     ?? null,
                'has_website' => !empty($p['website']) ? true : null,
                'rating'      => isset($p['rating']) ? floatval($p['rating']) : null,
                'source'      => 'gmaps',
                'address'     => $p['address']      ?? '',
                'province'    => $p['province']     ?? null,
                'city'        => $p['city']         ?? null,
                'district'    => $p['district']     ?? null,
                'subdistrict' => $p['subdistrict']  ?? null,
                'latitude'    => isset($p['latitude'])  ? floatval($p['latitude'])  : null,
                'longitude'   => isset($p['longitude']) ? floatval($p['longitude']) : null,
                'place_id'    => $p['place_id']     ?? ('gmaps_' . uniqid()),
            ];
        }

        return $results;
    }

    /**
     * Merge OSM results and Google Maps Puppeteer results.
     * Enriches OSM places lacking phone numbers with Google Maps data,
     * and appends non-duplicate places found only in Google Maps.
     */
    protected function mergeResults($osmResults, $gmapsResults)
    {
        $merged = [];
        $gmapsLookup = [];

        // Build a lookup table from Google Maps results based on a normalized name
        foreach ($gmapsResults as $gItem) {
            $cleanName = $this->cleanNameForMatching($gItem['name']);
            if ($cleanName) {
                $gmapsLookup[$cleanName] = $gItem;
            }
        }

        // Process OSM results and enrich them if we find a match in Google Maps
        foreach ($osmResults as $oItem) {
            $oCleanName = $this->cleanNameForMatching($oItem['name']);
            $matchedGmaps = null;

            // 1. Exact match search
            if (isset($gmapsLookup[$oCleanName])) {
                $matchedGmaps = $gmapsLookup[$oCleanName];
            } else {
                // 2. Substring match search
                foreach ($gmapsLookup as $gClean => $gItem) {
                    if (str_contains($gClean, $oCleanName) || str_contains($oCleanName, $gClean)) {
                        $matchedGmaps = $gItem;
                        break;
                    }
                }
            }

            // If a match is found, enrich OSM data with details from Google Maps
            if ($matchedGmaps) {
                if (empty($oItem['phone']) && !empty($matchedGmaps['phone'])) {
                    $oItem['phone'] = $matchedGmaps['phone'];
                }
                if (empty($oItem['rating']) && !empty($matchedGmaps['rating'])) {
                    $oItem['rating'] = $matchedGmaps['rating'];
                }
                if (empty($oItem['website']) && !empty($matchedGmaps['website'])) {
                    $oItem['website'] = $matchedGmaps['website'];
                    $oItem['has_website'] = true;
                }
                
                // Track that this was enriched from both sources
                $oItem['source'] = 'osm+gmaps';

                // Remove from lookup to avoid adding duplicates later
                $matchedClean = $this->cleanNameForMatching($matchedGmaps['name']);
                unset($gmapsLookup[$matchedClean]);
            }

            $merged[] = $oItem;
        }

        // Add remaining Google Maps places that were not matched with OSM places
        foreach ($gmapsLookup as $gItem) {
            $merged[] = $gItem;
        }

        return $merged;
    }

    /**
     * Helper to clean place names for string matching.
     */
    private function cleanNameForMatching($name)
    {
        if (empty($name)) {
            return '';
        }
        $name = strtolower($name);
        // Remove non-alphanumeric characters
        $name = preg_replace('/[^a-z0-9]/', '', $name);
        return trim($name);
    }

    /**
     * Generate unique search cache key based on query parameters.
     */
    private function generateCacheKey($keyword, $location, $latitude, $longitude, $radiusKm, $isInitial = false)
    {
        $payload = [
            'keyword' => strtolower(trim($keyword ?? '')),
            'location' => strtolower(trim($location ?? '')),
            'latitude' => $latitude ? round($latitude, 4) : null,
            'longitude' => $longitude ? round($longitude, 4) : null,
            'radius' => $radiusKm,
            'is_initial' => $isInitial,
        ];
        return md5(json_encode($payload));
    }
}

