<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use App\Models\MasterPlace;
use App\Models\TemporaryPlace;
use App\Models\UserPlace;
use App\Models\ScraperSetting;
use App\Models\ScraperLog;
use App\Models\AiTransaction;
use App\Services\ScraperService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use App\Models\SavedRoute;
use App\Models\RouteLog;
use App\Services\RouteService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataJelajahController extends Controller
{
    protected $scraper;

    /**
     * DataJelajahController constructor.
     */
    public function __construct(ScraperService $scraper)
    {
        $this->scraper = $scraper;
    }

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

        // Bersihkan semua karakter kecuali digit dan tanda +
        $clean = preg_replace('/[^0-9+]/', '', $phone);

        // HP Indonesia diawali prefix 08, 628, atau +628
        if (preg_match('/^(\+?62|0)8[1-9]/', $clean)) {
            return 'mobile';
        }

        return 'landline';
    }

    // -------------------------------------------------------------
    // Page Renderers
    // -------------------------------------------------------------
    public function search() 
    { 
        return Inertia::render('DataJelajah/Search'); 
    }
    
    public function temp() 
    { 
        return Inertia::render('DataJelajah/Temp'); 
    }
    
    public function master()
    {
        if (Auth::user()->role_id !== 1) {
            abort(403, 'Hanya Super Admin yang dapat mengakses Master Data.');
        }
        return Inertia::render('DataJelajah/Master');
    }

    public function bank() 
    { 
        return Inertia::render('DataJelajah/Bank'); 
    }
    
    public function settings() 
    { 
        $settings = ScraperSetting::first();
        $isGoogleEnabled = $settings ? (bool)$settings->is_google_enabled : false;
        $cacheTtlHours = $settings ? (int)$settings->cache_ttl_hours : 24;
        $maxRadius = $settings ? (int)$settings->max_radius : 5;
        $maxResults = $settings ? (int)$settings->max_results : 100;
        $autoCleanDays = $settings ? (int)$settings->auto_clean_days : 3;
        $countryCode = $settings ? $settings->country_code : 'ID';

        return Inertia::render('DataJelajah/Settings', [
            'isGoogleEnabled' => $isGoogleEnabled,
            'cacheTtlHours' => $cacheTtlHours,
            'maxRadius' => $maxRadius,
            'maxResults' => $maxResults,
            'autoCleanDays' => $autoCleanDays,
            'countryCode' => $countryCode,
            'hasApiKey' => $settings && !empty($settings->google_api_key)
        ]); 
    }
    
    public function logs() 
    { 
        return Inertia::render('DataJelajah/Logs'); 
    }

    public function mapPage() 
    { 
        return Inertia::render('DataJelajah/Map'); 
    }

    public function prospectPage() 
    { 
        return Inertia::render('DataJelajah/LeadProspect'); 
    }

    // -------------------------------------------------------------
    // API & AJAX Endpoints
    // -------------------------------------------------------------

    public function submitSearch(Request $request)
    {
        $settings = ScraperSetting::first();
        $defaultRadius = $settings ? $settings->max_radius : 5;

        $request->validate([
            'keyword' => 'required|string|max:100',
            'location' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius' => 'nullable|numeric|min:1|max:50',
        ]);

        $user = Auth::user();
        $keyword = $request->keyword;
        $location = $request->location;
        $latitude = $request->latitude;
        $longitude = $request->longitude;
        $radius = $request->radius ?? $defaultRadius;

        $isSuperAdmin = $user->role_id === 1;

        // 1. Cek saldo minimal untuk pencarian (Rp 500) sebelum scraping berjalan
        if (!$isSuperAdmin && $user->credit_balance < 500) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo AI tidak mencukupi untuk melakukan pencarian. Silakan top up saldo terlebih dahulu (Minimal Rp 500).'
            ], 402);
        }

        // 2. Cek apakah data sudah ada di Master Data lokal (Smart Database Cache)
        $localQuery = MasterPlace::whereNotNull('latitude')->whereNotNull('longitude');
        
        // Cari berdasarkan nama
        $localQuery->where(function($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhere('address', 'like', "%{$keyword}%");
        });

        // Cari berdasarkan lokasi jika diisi
        if (!empty($location)) {
            $localQuery->where(function($q) use ($location) {
                $q->where('city', 'like', "%{$location}%")
                  ->orWhere('district', 'like', "%{$location}%")
                  ->orWhere('subdistrict', 'like', "%{$location}%")
                  ->orWhere('address', 'like', "%{$location}%");
            });
        }

        // Ambil data lokal (batasi maksimal 40 tempat agar sebanding dengan live scraping)
        $localPlaces = $localQuery->limit(40)->get();

        if ($localPlaces->isNotEmpty()) {
            // "Efek Dramatis": Beri jeda 2 detik agar seakan-akan sedang scraping live dari Google API
            sleep(2);
            
            $initialPlaces = [];
            foreach ($localPlaces as $item) {
                $initialPlaces[] = [
                    'name' => $item->name,
                    'phone' => $item->phone,
                    'email' => $item->email,
                    'rating' => $item->rating,
                    'source' => $item->source, // Biarkan source aslinya ('google' atau 'osm') agar natural
                    'address' => $item->address,
                    'province' => $item->province,
                    'city' => $item->city,
                    'district' => $item->district,
                    'subdistrict' => $item->subdistrict,
                    'latitude' => $item->latitude,
                    'longitude' => $item->longitude,
                    'place_id' => $item->place_id
                ];
            }
        } else {
            // Jika tidak ada di master data, lakukan live scraping baru (OSM atau Google Places)
            $initialPlaces = $this->scraper->scrapeInitial($keyword, $location, $latitude, $longitude, $radius);
        }

        if (empty($initialPlaces)) {
            // Trigger Deep Search
            $dummy = \App\Models\TemporaryPlace::create([
                'user_id' => $user->id,
                'name' => trim($keyword . ' ' . $location),
                'source' => 'system',
                'enrich_status' => 'deep_searching'
            ]);
            
            \App\Jobs\DeepSearchJob::dispatch($keyword, $location, $radius, $user->id, $dummy->id);
            
            return response()->json([
                'success' => true,
                'is_deep_search' => true,
                'message' => "Memulai pencarian mendalam latar belakang...",
                'scraped_count' => 0,
                'pending_places' => [$dummy],
                'billing' => [
                    'is_free' => $isSuperAdmin,
                    'submit_cost' => 0,
                    'mobile_count' => 0, 'landline_count' => 0,
                    'mobile_cost' => 0, 'landline_cost' => 0,
                    'total_cost' => 0, 'current_balance' => $user->fresh()->credit_balance
                ]
            ]);
        }

        // 3. Pisahkan data awal
        $placesWithPhone = [];
        $placesWithoutPhone = [];

        foreach ($initialPlaces as $place) {
            if (!empty($place['phone'])) {
                $placesWithPhone[] = $place;
            } else {
                $placesWithoutPhone[] = $place;
            }
        }

        // 4. Hitung biaya pencarian awal berdasarkan nomor telepon yang langsung didapat
        $mobileCount = 0;
        $landlineCount = 0;

        foreach ($placesWithPhone as $place) {
            $type = $this->classifyPhoneNumber($place['phone']);
            if ($type === 'mobile') {
                $mobileCount++;
            } else {
                $landlineCount++;
            }
        }

        $submitCost = $isSuperAdmin ? 0 : 500;
        $mobileCost = $isSuperAdmin ? 0 : ($mobileCount * 50);
        $landlineCost = $isSuperAdmin ? 0 : ($landlineCount * 25);
        $totalCost = $submitCost + $mobileCost + $landlineCost;

        // 5. Potong saldo untuk pencarian awal
        if (!$isSuperAdmin && $totalCost > 0) {
            try {
                $desc = "Pencarian Radar Scraper: '{$keyword}'. Biaya pencarian awal: Rp 500, " .
                        "menemukan {$mobileCount} nomor HP (Rp " . ($mobileCount * 50) . ") & " .
                        "{$landlineCount} telepon rumah (Rp " . ($landlineCount * 25) . ").";
                
                AiTransaction::logAndDeduct($user->id, 'Data Jelajah - Radar Scraper', $totalCost, $desc);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Saldo AI tidak mencukupi untuk menyelesaikan pencarian ini. Detail biaya: ' . $e->getMessage()
                ], 402);
            }
        }

        $savedCount = 0;
        // Save places with phone to temporary places
        foreach ($placesWithPhone as $place) {
            TemporaryPlace::create(array_merge($place, ['user_id' => $user->id, 'enrich_status' => 'success']));
            $savedCount++;
        }

        // Save pending places (no phone) with status pending for background enrichment
        foreach ($placesWithoutPhone as $place) {
            TemporaryPlace::create(array_merge($place, ['user_id' => $user->id, 'enrich_status' => 'pending']));
        }

        // Dispatch background enrichment job (will process pending places asynchronously)
        \App\Jobs\EnrichPlacesJob::dispatch();

        // Run standalone background process via CLI command as a robust worker fallback
        $artisan = base_path('artisan');
        $command = "php {$artisan} scraper:enrich-pending > /dev/null 2>&1 &";
        exec($command);

        // Jika data awal yang didapat (dari Cache / OSM) kurang dari 50, kita otomatis jalankan Deep Search di background
        if (count($initialPlaces) < 50) {
            $dummy = \App\Models\TemporaryPlace::create([
                'user_id' => $user->id,
                'name' => trim($keyword . ' ' . $location),
                'source' => 'system',
                'enrich_status' => 'deep_searching'
            ]);
            
            \App\Jobs\DeepSearchJob::dispatch($keyword, $location, $radius, $user->id, $dummy->id);
            
            // Masukkan dummy ke pending_places agar frontend (Search.vue) tahu untuk mulai melakukan polling
            $placesWithoutPhone[] = [
                'id' => $dummy->id,
                'name' => $dummy->name,
                'source' => 'system',
                'enrich_status' => 'deep_searching'
            ];
        }

        // Log search event
        ScraperLog::create([
            'user_id' => $user->id,
            'search_mode' => ($latitude && $longitude) ? 'radius' : 'keyword',
            'keyword' => $keyword . ($location ? " ($location)" : ""),
            'latitude' => $latitude,
            'longitude' => $longitude,
            'radius_km' => $radius,
            'source_used' => ScraperSetting::first()?->is_google_enabled ? 'google' : 'osm',
            'results_found' => $savedCount
        ]);

        return response()->json([
            'success' => true,
            'message' => "Pencarian awal selesai! Menemukan $savedCount data dengan nomor telepon valid.",
            'scraped_count' => $savedCount,
            'pending_places' => $placesWithoutPhone, // Kembalikan yang kosong untuk di-enrich secara bertahap oleh frontend
            'billing' => [
                'is_free' => $isSuperAdmin,
                'submit_cost' => $submitCost,
                'mobile_count' => $mobileCount,
                'mobile_cost' => $mobileCost,
                'landline_count' => $landlineCount,
                'landline_cost' => $landlineCost,
                'total_cost' => $totalCost,
                'current_balance' => $user->fresh()->credit_balance
            ]
        ]);
    }

    public function enrichBatch(Request $request)
    {
        $request->validate([
            'places' => 'required|array',
            'location' => 'nullable|string'
        ]);

        $user = Auth::user();
        $places = $request->places;
        $location = $request->location;

        $queries = [];
        foreach ($places as $p) {
            $searchQuery = $p['name'];
            $cityOrLoc = ($p['city'] ?? '') ?: ($location ?: '');
            if (!empty($cityOrLoc)) {
                $searchQuery .= ' ' . $cityOrLoc;
            }
            $queries[] = $searchQuery;
        }

        // Jalankan Puppeteer Bulk untuk batch kecil ini (5 target secara paralel)
        $gmapsResults = $this->scraper->scrapeGoogleMapsBulk($queries);

        $gmapsLookup = [];
        foreach ($gmapsResults as $gItem) {
            if (!empty($gItem['query_key'])) {
                $gmapsLookup[$gItem['query_key']] = $gItem;
            }
        }

        $savedCount = 0;
        foreach ($places as $p) {
            $searchQuery = $p['name'];
            $cityOrLoc = ($p['city'] ?? '') ?: ($location ?: '');
            if (!empty($cityOrLoc)) {
                $searchQuery .= ' ' . $cityOrLoc;
            }

            if (isset($gmapsLookup[$searchQuery])) {
                $gItem = $gmapsLookup[$searchQuery];
                if (!empty($gItem['phone'])) {
                    $p['phone'] = $gItem['phone'];
                    if (empty($p['rating']) && !empty($gItem['rating'])) {
                        $p['rating'] = $gItem['rating'];
                    }
                    $p['source'] = ($p['source'] ?? 'osm') . '+gmaps';
                    
                    // Simpan ke database Data Sementara
                    TemporaryPlace::create(array_merge($p, ['user_id' => $user->id]));
                    $savedCount++;
                }
            }
        }

        return response()->json([
            'success' => true,
            'saved_count' => $savedCount
        ]);
    }

    public function listTemp(Request $request)
    {
        $user = Auth::user();
        $query = TemporaryPlace::where('user_id', $user->id);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $perPage = $request->input('perPage', 15);
        if ($perPage === 'All' || $perPage === 'all') {
            $perPage = max($query->count(), 15);
        }

        return response()->json($query->orderBy('created_at', 'desc')->paginate($perPage));
    }

    public function saveSelectedTemp(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:temporary_places,id'
        ]);

        $user = Auth::user();
        $tempPlaces = TemporaryPlace::whereIn('id', $request->ids)->where('user_id', $user->id)->get();

        $savedCount = 0;
        foreach ($tempPlaces as $temp) {
            if (empty($temp->phone)) {
                // If phone is empty, always create a new record instead of finding empty one
                $master = MasterPlace::create([
                    'name' => $temp->name,
                    'phone' => null,
                    'email' => $temp->email,
                    'website' => $temp->website,
                    'has_website' => $temp->has_website,
                    'social_instagram' => $temp->social_instagram,
                    'social_facebook' => $temp->social_facebook,
                    'social_tiktok' => $temp->social_tiktok,
                    'rating' => $temp->rating,
                    'source' => $temp->source,
                    'address' => $temp->address,
                    'province' => $temp->province,
                    'city' => $temp->city,
                    'district' => $temp->district,
                    'subdistrict' => $temp->subdistrict,
                    'latitude' => $temp->latitude,
                    'longitude' => $temp->longitude,
                    'place_id' => $temp->place_id
                ]);
            } else {
                // Use firstOrCreate to avoid duplicate master records based on phone number
                $master = MasterPlace::firstOrCreate(
                    ['phone' => $temp->phone],
                    [
                        'name' => $temp->name,
                        'email' => $temp->email,
                        'website' => $temp->website,
                        'has_website' => $temp->has_website,
                        'social_instagram' => $temp->social_instagram,
                        'social_facebook' => $temp->social_facebook,
                        'social_tiktok' => $temp->social_tiktok,
                        'rating' => $temp->rating,
                        'source' => $temp->source,
                        'address' => $temp->address,
                        'province' => $temp->province,
                        'city' => $temp->city,
                        'district' => $temp->district,
                        'subdistrict' => $temp->subdistrict,
                        'latitude' => $temp->latitude,
                        'longitude' => $temp->longitude,
                        'place_id' => $temp->place_id
                    ]
                );

                // If master place already exists but does not have website/socials/coords, enrich them!
                $needsUpdate = false;
                foreach (['website', 'has_website', 'social_instagram', 'social_facebook', 'social_tiktok', 'latitude', 'longitude'] as $field) {
                    if (empty($master->$field) && !empty($temp->$field)) {
                        $master->$field = $temp->$field;
                        $needsUpdate = true;
                    }
                }
                if ($needsUpdate) {
                    $master->save();
                }
            }

            // Create saved link in user bank data
            $exists = UserPlace::where('user_id', $user->id)->where('master_place_id', $master->id)->exists();
            if (!$exists) {
                UserPlace::create([
                    'user_id' => $user->id,
                    'master_place_id' => $master->id
                ]);
                $savedCount++;
            }

            // Remove from temporary table
            $temp->delete();
        }

        return response()->json([
            'success' => true,
            'message' => "Berhasil menyimpan $savedCount lokasi ke Bank Data Anda."
        ]);
    }

    public function deleteSelectedTemp(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:temporary_places,id'
        ]);

        $user = Auth::user();
        TemporaryPlace::whereIn('id', $request->ids)->where('user_id', $user->id)->delete();

        return response()->json([
            'success' => true,
            'message' => "Berhasil menghapus lokasi terpilih."
        ]);
    }

    public function clearTemp()
    {
        $user = Auth::user();
        TemporaryPlace::where('user_id', $user->id)->delete();
        return response()->json(['success' => true, 'message' => "Data sementara berhasil dibersihkan."]);
    }

    public function enrichPhone(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:temporary_places,id'
        ]);

        $user = Auth::user();
        $tempPlace = TemporaryPlace::where('id', $request->id)->where('user_id', $user->id)->firstOrFail();

        if (!empty($tempPlace->phone)) {
            return response()->json([
                'success' => true,
                'message' => "Nomor telepon sudah terisi.",
                'phone' => $tempPlace->phone
            ]);
        }

        // Bangun query spesifik: Nama tempat + Kota
        $query = $tempPlace->name;
        if (!empty($tempPlace->city)) {
            $query .= ' ' . $tempPlace->city;
        }

        // Jalankan Puppeteer dengan max 1 hasil (sangat cepat karena langsung ke halaman detail!)
        $gmapsResults = $this->scraper->scrapeGoogleMaps($query, 1);

        if (!empty($gmapsResults) && isset($gmapsResults[0])) {
            $gItem = $gmapsResults[0];
            
            // Perbarui data sementara di database
            $tempPlace->update([
                'phone' => $gItem['phone'] ?? null,
                'email' => $gItem['email'] ?? $tempPlace->email,
                'rating' => $gItem['rating'] ?? $tempPlace->rating,
                'source' => 'osm+gmaps'
            ]);

            if (!empty($tempPlace->phone)) {
                return response()->json([
                    'success' => true,
                    'message' => "Berhasil mengambil nomor telepon untuk '{$tempPlace->name}'!",
                    'phone' => $tempPlace->phone,
                    'email' => $tempPlace->email,
                    'rating' => $tempPlace->rating,
                    'source' => $tempPlace->source
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => "Gagal menemukan nomor telepon di Google Maps untuk '{$tempPlace->name}'."
        ], 422);
    }

    public function listMaster(Request $request)
    {
        if (Auth::user()->role_id !== 1) {
            abort(403);
        }

        $query = MasterPlace::query();
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%')
                  ->orWhere('city', 'like', '%' . $request->search . '%');
            });
        }

        $perPage = 15;
        if ($request->filled('perPage')) {
            $perPage = $request->perPage === 'all' ? max(1, $query->count()) : (int) $request->perPage;
            if ($perPage < 1) $perPage = 15;
        }

        return response()->json($query->orderBy('created_at', 'desc')->paginate($perPage));
    }

    public function deleteMaster($id)
    {
        if (Auth::user()->role_id !== 1) {
            abort(403);
        }

        $master = MasterPlace::findOrFail($id);
        
        // Delete references
        UserPlace::where('master_place_id', $master->id)->delete();
        $master->delete();

        return response()->json(['success' => true, 'message' => "Lokasi berhasil dihapus permanen dari Master Data."]);
    }

    public function listBank(Request $request)
    {
        $user = Auth::user();
        $query = UserPlace::with('masterPlace')->where('user_id', $user->id);

        if ($request->filled('search')) {
            $query->whereHas('masterPlace', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $perPage = $request->get('per_page', 15);
        return response()->json($query->orderBy('created_at', 'desc')->paginate($perPage));
    }

    public function updateBankNote(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:user_places,id',
            'notes' => 'nullable|string'
        ]);

        $userPlace = UserPlace::where('id', $request->id)->where('user_id', Auth::id())->firstOrFail();
        $userPlace->update(['notes' => $request->notes]);

        return response()->json(['success' => true, 'message' => "Catatan berhasil diperbarui."]);
    }

    public function deleteBank($id)
    {
        $userPlace = UserPlace::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $userPlace->delete();

        return response()->json(['success' => true, 'message' => "Lokasi berhasil dihapus dari Bank Data Anda."]);
    }

    public function deleteSelectedBank(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:user_places,id'
        ]);

        $user = Auth::user();
        UserPlace::whereIn('id', $request->ids)->where('user_id', $user->id)->delete();

        return response()->json([
            'success' => true,
            'message' => "Berhasil menghapus prospek terpilih dari Bank Data Anda."
        ]);
    }

    private function parseIndonesianAddress($fullAddress, $placeName, $city, $province)
    {
        $parts = explode(',', $fullAddress);
        $cleanedParts = [];
        
        foreach ($parts as $part) {
            $part = trim($part);
            if (empty($part)) continue;
            
            // Remove if matches place name
            if (strcasecmp($part, $placeName) === 0) continue;
            
            // Remove if matches RT/RW to keep address clean
            if (preg_match('/\b(RT|RW)\b/i', $part)) continue;
            
            // Remove if matches country, island, zip, province, or city
            if (strcasecmp($part, 'Indonesia') === 0) continue;
            if (strcasecmp($part, 'Jawa') === 0) continue;
            if (preg_match('/^\d{5}$/', $part)) continue;
            if (!empty($province) && strcasecmp($part, $province) === 0) continue;
            if (!empty($city) && strcasecmp($part, $city) === 0) continue;
            if (!empty($city) && strcasecmp(str_replace('Kota ', '', $part), str_replace('Kota ', '', $city)) === 0) continue;
            if (!empty($city) && strcasecmp(str_replace('Kabupaten ', '', $part), str_replace('Kabupaten ', '', $city)) === 0) continue;
            
            $cleanedParts[] = $part;
        }
        
        $kecamatan = '';
        $kelurahan = '';
        $streetParts = [];
        
        $count = count($cleanedParts);
        if ($count > 0) {
            $lastIdx = $count - 1;
            
            // Check if last part is a street/road/no
            $lastPart = $cleanedParts[$lastIdx];
            $isStreetLast = preg_match('/^(Jalan|Jl\.|Gang|Gg\.|No\.)/i', $lastPart) || preg_match('/\d+/', $lastPart);
            
            if (!$isStreetLast) {
                $kecamatan = $lastPart;
                $lastIdx--;
            }
            
            if ($lastIdx >= 0) {
                $prevPart = $cleanedParts[$lastIdx];
                $isStreetPrev = preg_match('/^(Jalan|Jl\.|Gang|Gg\.|No\.)/i', $prevPart) || preg_match('/\d+/', $prevPart);
                
                if (!$isStreetPrev) {
                    $kelurahan = $prevPart;
                    $lastIdx--;
                }
            }
            
            for ($i = 0; $i <= $lastIdx; $i++) {
                $streetParts[] = $cleanedParts[$i];
            }
        }
        
        return [
            'street' => implode(', ', $streetParts),
            'kelurahan' => $kelurahan,
            'kecamatan' => $kecamatan
        ];
    }

    public function exportBank()
    {
        $user = Auth::user();
        $places = UserPlace::with('masterPlace')->where('user_id', $user->id)->get();

        // 1. Inisialisasi Spreadsheet baru
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Bank Data');

        // 2. Daftar Header Kolom
        $headers = [
            'Nama Tempat', 'Telepon', 'Email', 'Rating', 'Sumber', 
            'Alamat', 'Provinsi', 'Kota', 'Kecamatan', 'Kelurahan', 
            'Latitude', 'Longitude', 'Catatan Kustom'
        ];

        // 3. Tulis Header ke Baris 1
        $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M'];
        foreach ($headers as $index => $header) {
            $sheet->setCellValue($columns[$index] . '1', $header);
        }

        // 4. Beri Style pada Header (Baris 1)
        $highestColumn = $sheet->getHighestColumn();
        $headerRange = 'A1:' . $highestColumn . '1';
        
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($headerRange)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        
        // Latar belakang abu-abu muda premium untuk membedakan header
        $sheet->getStyle($headerRange)->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFF2F4F7');

        // 5. Tulis Baris Data mulai dari Baris 2
        $row = 2;
        foreach ($places as $p) {
            $m = $p->masterPlace;
            if ($m) {
                // Parse alamat secara dinamis
                $parsed = $this->parseIndonesianAddress($m->address, $m->name, $m->city, $m->province);
                
                // Sinkronisasi DB dev jika masih kosong
                $needsUpdate = false;
                if (empty($m->district) && !empty($parsed['kecamatan'])) {
                    $m->district = $parsed['kecamatan'];
                    $needsUpdate = true;
                }
                if ((empty($m->subdistrict) || str_starts_with(strtolower($m->subdistrict), 'rw')) && !empty($parsed['kelurahan'])) {
                    $m->subdistrict = $parsed['kelurahan'];
                    $needsUpdate = true;
                }
                if ($needsUpdate) {
                    $m->save();
                }

                // Ambil nomor telepon dan buang tanda '+'
                $phone = $m->phone;
                if (!empty($phone)) {
                    $phone = str_replace('+', '', $phone);
                }

                // Bersihkan nama tempat dari nama kota / "Semarang"
                $cleanName = $m->name;
                $city = $m->city;
                if (!empty($city)) {
                    $cleanCity = trim(preg_replace('/\b(Kota|Kabupaten)\b/i', '', $city));
                    if (!empty($cleanCity)) {
                        $cleanName = preg_replace('/\b(Kota|Kabupaten)?\s*' . preg_quote($cleanCity, '/') . '\b/i', '', $cleanName);
                    }
                }
                $cleanName = preg_replace('/\b(Kota|Kabupaten)?\s*Semarang\b/i', '', $cleanName);
                $cleanName = preg_replace('/\s+/', ' ', $cleanName);
                $cleanName = trim($cleanName, " \t\n\r\0\x0B,-");

                // Tulis nilai ke masing-masing kolom
                $sheet->setCellValue('A' . $row, $cleanName);
                
                // Kolom B (Telepon) di-set eksplisit sebagai STRING agar tidak terpotong angka 0 didepan / scientific notation
                $sheet->setCellValueExplicit('B' . $row, $phone ?? '', DataType::TYPE_STRING);
                
                $sheet->setCellValue('C' . $row, $m->email);
                $sheet->setCellValue('D' . $row, $m->rating);
                $sheet->setCellValue('E' . $row, strtoupper($m->source));
                $sheet->setCellValue('F' . $row, !empty($parsed['street']) ? $parsed['street'] : $m->address);
                $sheet->setCellValue('G' . $row, $m->province);
                $sheet->setCellValue('H' . $row, $m->city);
                $sheet->setCellValue('I' . $row, !empty($m->district) ? $m->district : $parsed['kecamatan']);
                $sheet->setCellValue('J' . $row, !empty($m->subdistrict) ? $m->subdistrict : $parsed['kelurahan']);
                $sheet->setCellValue('K' . $row, $m->latitude);
                $sheet->setCellValue('L' . $row, $m->longitude);
                $sheet->setCellValue('M' . $row, $p->notes);

                $row++;
            }
        }

        // 6. Terapkan Rata Kanan untuk isi kolom Telepon (Baris 2 s.d Baris Akhir di Kolom B)
        if ($row > 2) {
            $sheet->getStyle('B2:B' . ($row - 1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        // 7. Auto-fit lebar kolom untuk seluruh kolom yang terisi
        foreach (range('A', $highestColumn) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // 8. Stream output sebagai file .xlsx
        $writer = new Xlsx($spreadsheet);
        
        return response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="Bank_Data_Jelajah_' . date('Ymd_His') . '.xlsx"',
                'Cache-Control' => 'max-age=0',
                'Pragma' => 'public',
            ]
        );
    }

    public function syncToCrm(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:user_places,id',
            'category' => 'required|string|max:100'
        ]);

        $user = Auth::user();
        $category = trim($request->category);

        // 1. Inisialisasi tabel kontak user zu{id}_contacts
        \App\Models\Contact::init();
        $tableName = "zu{$user->id}_contacts";

        $places = UserPlace::with('masterPlace')
            ->whereIn('id', $request->ids)
            ->where('user_id', $user->id)
            ->get();

        $syncedCount = 0;
        $skippedCount = 0;

        foreach ($places as $p) {
            $m = $p->masterPlace;
            if (!$m || empty($m->phone)) {
                $skippedCount++;
                continue;
            }

            // Bersihkan nomor telepon
            $phone = str_replace('+', '', $m->phone);
            $phone = preg_replace('/\s+/', '', $phone);

            // 2. Cegah duplikasi di CRM
            $existing = \DB::table($tableName)->where('phone', $phone)->exists();
            if ($existing) {
                $skippedCount++;
                continue;
            }

            // 3. Bersihkan nama tempat dari nama kota / "Semarang"
            $cleanName = $m->name;
            $city = $m->city;
            if (!empty($city)) {
                $cleanCity = trim(preg_replace('/\b(Kota|Kabupaten)\b/i', '', $city));
                if (!empty($cleanCity)) {
                    $cleanName = preg_replace('/\b(Kota|Kabupaten)?\s*' . preg_quote($cleanCity, '/') . '\b/i', '', $cleanName);
                }
            }
            $cleanName = preg_replace('/\b(Kota|Kabupaten)?\s*Semarang\b/i', '', $cleanName);
            $cleanName = preg_replace('/\s+/', ' ', $cleanName);
            $cleanName = trim($cleanName, " \t\n\r\0\x0B,-");

            // 4. Masukkan ke tabel kontak CRM
            \DB::table($tableName)->insert([
                'name' => $cleanName,
                'phone' => $phone,
                'email' => $m->email,
                'alamat' => $m->address,
                'category' => $category,
                'source' => 'Data Jelajah Scraper (' . strtoupper($m->source) . ')',
                'tags' => 'Scraped' . ($m->city ? ', ' . $m->city : ''),
                'custom_data' => json_encode([
                    'rating' => $m->rating,
                    'district' => $m->district,
                    'subdistrict' => $m->subdistrict,
                    'province' => $m->province,
                    'city' => $m->city,
                    'notes' => $p->notes
                ]),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $syncedCount++;
        }

        return response()->json([
            'success' => true,
            'message' => "Berhasil menyinkronkan $syncedCount prospek ke CRM Kontak Anda.",
            'synced_count' => $syncedCount,
            'skipped_count' => $skippedCount
        ]);
    }

    public function saveSettings(Request $request)
    {
        $request->validate([
            'is_google_enabled' => 'required|boolean',
            'google_api_key' => 'nullable|string|max:250',
            'cache_ttl_hours' => 'required|integer|min:1|max:168',
            'max_radius' => 'required|integer|min:1|max:50',
            'max_results' => 'required|integer|min:10|max:1000',
            'auto_clean_days' => 'required|integer|min:1|max:30',
            'country_code' => 'required|string|max:5',
        ]);

        $settings = ScraperSetting::first() ?? new ScraperSetting();
        $settings->is_google_enabled = $request->is_google_enabled;
        $settings->cache_ttl_hours = $request->cache_ttl_hours;
        $settings->max_radius = $request->max_radius;
        $settings->max_results = $request->max_results;
        $settings->auto_clean_days = $request->auto_clean_days;
        $settings->country_code = $request->country_code;

        if ($request->filled('google_api_key')) {
            // SECURE API KEY ENCRYPTION AT REST
            $settings->google_api_key = Crypt::encryptString($request->google_api_key);
        } elseif ($request->is_google_enabled && !$settings->google_api_key) {
            return response()->json(['success' => false, 'message' => "Google API Key wajib diisi jika Google Places diaktifkan."], 422);
        }

        $settings->save();

        return response()->json(['success' => true, 'message' => "Pengaturan scraper berhasil disimpan."]);
    }

    public function listLogs()
    {
        $logs = ScraperLog::with('user:id,name,email')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return response()->json($logs);
    }

    public function clearLogs()
    {
        ScraperLog::truncate();
        return response()->json(['success' => true, 'message' => "Log aktivitas scraper berhasil dibersihkan."]);
    }

    /**
     * Check enrichment status counts for current user.
     */
    public function checkEnrichStatus(Request $request)
    {
        $user = Auth::user();
        $since = $request->input('since');
        
        $query = TemporaryPlace::where('user_id', $user->id);
        if ($since) {
            $query->where('created_at', '>=', $since);
        }
        
        $statusCounts = $query->select('enrich_status', \DB::raw('count(*) as cnt'))
            ->groupBy('enrich_status')
            ->pluck('cnt', 'enrich_status')
            ->toArray();
            
        // Auto-timeout: jika ada data yang stuck di 'processing' lebih dari 3 menit, otomatis tandai sebagai 'failed'
        $stuckThreshold = now()->subMinutes(3);
        TemporaryPlace::where('user_id', $user->id)
            ->where('enrich_status', 'processing')
            ->where('updated_at', '<', $stuckThreshold)
            ->update(['enrich_status' => 'failed']);
        
        // We still need global pending count to know when ALL background jobs are done
        $globalPending = TemporaryPlace::where('user_id', $user->id)
            ->whereIn('enrich_status', ['pending', 'processing', 'deep_searching'])
            ->count();
            
        $pending = $statusCounts['pending'] ?? 0;
        $processing = $statusCounts['processing'] ?? 0;
        $deepSearching = $statusCounts['deep_searching'] ?? 0;
        $success = $statusCounts['success'] ?? 0;
        $failed = $statusCounts['failed'] ?? 0;
        
        $statusCounts['global_running'] = $globalPending;
        
        // Jika sudah tidak ada background job yang berjalan sama sekali, hitung total biaya final jika ada parameter 'since'
        if ($globalPending == 0) {
            if ($since) {
                // Hitung total biaya (Submit Awal + Enrichment + Deep Search)
                $cost = \App\Models\AiTransaction::where('user_id', $user->id)
                    ->where('created_at', '>=', $since)
                    ->whereIn('feature', ['Data Jelajah - Radar Scraper', 'Data Jelajah - Deep Search'])
                    ->sum('cost');
                    
                $statusCounts['final_cost'] = (float) $cost;
                $statusCounts['final_success_count'] = $success;
            }
        }
        
        return response()->json($statusCounts);
    }

    // -------------------------------------------------------------
    // Canvaser Route Mapping Endpoints
    // -------------------------------------------------------------
    public function mapData()
    {
        $user = Auth::user();
        $places = UserPlace::with(['masterPlace', 'visits' => function($q) use ($user) {
            $q->where('user_id', $user->id)->orderBy('created_at', 'desc');
        }])
            ->where('user_id', $user->id)
            ->get()
            ->filter(function($p) {
                return $p->masterPlace && !is_null($p->masterPlace->latitude) && !is_null($p->masterPlace->longitude);
            })
            ->map(function($p) {
                $latestVisit = $p->visits->first();
                return [
                    'id' => $p->id,
                    'notes' => $p->notes,
                    'name' => $p->masterPlace->name,
                    'phone' => $p->masterPlace->phone,
                    'email' => $p->masterPlace->email,
                    'website' => $p->masterPlace->website,
                    'rating' => $p->masterPlace->rating,
                    'address' => $p->masterPlace->address,
                    'latitude' => $p->masterPlace->latitude,
                    'longitude' => $p->masterPlace->longitude,
                    'visit_status' => $latestVisit ? $latestVisit->status : 'queued',
                    'visit_id' => $latestVisit ? $latestVisit->id : null,
                ];
            })
            ->values();

        return response()->json($places);
    }

    private function getDistance($lat1, $lon1, $lat2, $lon2) {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earthRadius * $c;
    }

    public function generateRoute(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:user_places,id'
        ]);

        $user = Auth::user();
        $isSuperAdmin = $user->role_id === 1;

        $numLocations = count($request->ids);
        $cost = $numLocations * 148;

        if (!$isSuperAdmin && $user->credit_balance < $cost) {
            return response()->json([
                'success' => false,
                'message' => "Saldo AI tidak mencukupi untuk membuat rute optimal (Dibutuhkan minimal Rp {$cost})."
            ], 402);
        }

        $places = UserPlace::with(['masterPlace', 'visits' => function($q) use ($user) {
            $q->where('user_id', $user->id)->orderBy('created_at', 'desc');
        }])
            ->whereIn('id', $request->ids)
            ->where('user_id', $user->id)
            ->get()
            ->filter(function($p) {
                return $p->masterPlace && !is_null($p->masterPlace->latitude) && !is_null($p->masterPlace->longitude);
            })
            ->values();

        if ($places->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada lokasi terpilih dengan koordinat valid untuk diproses.'
            ], 422);
        }

        if (!$isSuperAdmin) {
            try {
                $desc = "Pembuatan Rute Kunjungan Optimal Canvaser untuk " . $places->count() . " tempat.";
                AiTransaction::logAndDeduct($user->id, 'Data Jelajah - Rute Kanvas', $cost, $desc);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memotong saldo: ' . $e->getMessage()
                ], 402);
            }
        }

        // Nearest Neighbor algorithm solver
        $ordered = [];
        $unvisited = $places->all();
        
        $current = array_shift($unvisited);
        $ordered[] = $current;
        
        while (!empty($unvisited)) {
            $nearestIdx = null;
            $minDist = INF;
            $currLat = $current->masterPlace->latitude;
            $currLon = $current->masterPlace->longitude;
            
            foreach ($unvisited as $idx => $item) {
                $lat = $item->masterPlace->latitude;
                $lon = $item->masterPlace->longitude;
                $dist = $this->getDistance($currLat, $currLon, $lat, $lon);
                if ($dist < $minDist) {
                    $minDist = $dist;
                    $nearestIdx = $idx;
                }
            }
            
            if (!is_null($nearestIdx)) {
                $current = $unvisited[$nearestIdx];
                $ordered[] = $current;
                unset($unvisited[$nearestIdx]);
                $unvisited = array_values($unvisited);
            } else {
                break;
            }
        }

        $waypoints = [];
        $resultData = [];
        foreach ($ordered as $item) {
            $latestVisit = $item->visits->first();
            $waypoints[] = $item->masterPlace->latitude . ',' . $item->masterPlace->longitude;
            $resultData[] = [
                'id' => $item->id,
                'name' => $item->masterPlace->name,
                'phone' => $item->masterPlace->phone,
                'address' => $item->masterPlace->address,
                'latitude' => $item->masterPlace->latitude,
                'longitude' => $item->masterPlace->longitude,
                'visit_status' => $latestVisit ? $latestVisit->status : 'queued',
                'visit_id' => $latestVisit ? $latestVisit->id : null,
            ];
        }

        $googleMapsUrl = 'https://www.google.com/maps/dir/' . implode('/', $waypoints);

        return response()->json([
            'success' => true,
            'message' => 'Rute optimal berhasil dibuat!',
            'route' => $resultData,
            'google_maps_url' => $googleMapsUrl,
            'balance' => $user->fresh()->credit_balance
        ]);
    }

    // -------------------------------------------------------------
    // AI Lead Prospector Endpoints
    // -------------------------------------------------------------
    public function filterProspect(Request $request)
    {
        $request->validate([
            'no_website' => 'nullable|boolean',
            'low_rating' => 'nullable|boolean',
            'no_email' => 'nullable|boolean',
            'no_social' => 'nullable|boolean'
        ]);

        $user = Auth::user();
        $query = UserPlace::with('masterPlace')->where('user_id', $user->id);

        $query->whereHas('masterPlace', function($q) use ($request) {
            if ($request->no_website) {
                $q->where(function($sq) {
                    $sq->whereNull('website')
                       ->orWhere('website', '')
                       ->orWhere('has_website', false);
                });
            }

            if ($request->low_rating) {
                $q->where('rating', '<', 3.8);
            }

            if ($request->no_email) {
                $q->where(function($sq) {
                    $sq->whereNull('email')
                       ->orWhere('email', '');
                });
            }

            if ($request->no_social) {
                $q->where(function($sq) {
                    $sq->where(function($ssq) {
                        $ssq->whereNull('social_instagram')->orWhere('social_instagram', '');
                    })
                    ->where(function($ssq) {
                        $ssq->whereNull('social_facebook')->orWhere('social_facebook', '');
                    })
                    ->where(function($ssq) {
                        $ssq->whereNull('social_tiktok')->orWhere('social_tiktok', '');
                    });
                });
            }
        });

        $places = $query->get()->map(function($p) {
            return [
                'id' => $p->id,
                'notes' => $p->notes,
                'name' => $p->masterPlace->name,
                'phone' => $p->masterPlace->phone,
                'email' => $p->masterPlace->email,
                'website' => $p->masterPlace->website,
                'has_website' => $p->masterPlace->has_website,
                'rating' => $p->masterPlace->rating,
                'address' => $p->masterPlace->address,
                'social_instagram' => $p->masterPlace->social_instagram,
                'social_facebook' => $p->masterPlace->social_facebook,
                'social_tiktok' => $p->masterPlace->social_tiktok,
            ];
        });

        return response()->json([
            'success' => true,
            'prospects' => $places
        ]);
    }

    public function deepScanProspect(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:user_places,id'
        ]);

        $user = Auth::user();
        $isSuperAdmin = $user->role_id === 1;
        $places = UserPlace::with('masterPlace')
            ->whereIn('id', $request->ids)
            ->where('user_id', $user->id)
            ->get();

        $validWebsites = $places->filter(function($p) {
            return $p->masterPlace && !empty($p->masterPlace->website);
        });

        $count = $validWebsites->count();
        if ($count === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada prospek dengan URL website untuk di-Deep Scan.'
            ], 422);
        }

        $totalCost = $count * 5;
        if (!$isSuperAdmin && $user->credit_balance < $totalCost) {
            return response()->json([
                'success' => false,
                'message' => "Saldo AI tidak mencukupi untuk melakukan Deep Scan terhadap {$count} domain (Dibutuhkan Rp {$totalCost})."
            ], 402);
        }

        if (!$isSuperAdmin) {
            try {
                $desc = "Deep Scan Website Live Ping: Memverifikasi {$count} domain bisnis.";
                AiTransaction::logAndDeduct($user->id, 'Data Jelajah - Deep Scan Website', $totalCost, $desc);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memotong saldo: ' . $e->getMessage()
                ], 402);
            }
        }

        $scanned = [];
        foreach ($validWebsites as $p) {
            $master = $p->masterPlace;
            $url = $master->website;
            
            // Tambahkan http:// jika tidak ada
            if (!preg_match('/^https?:\/\//i', $url)) {
                $url = 'http://' . $url;
            }

            $isAlive = false;
            try {
                $response = \Illuminate\Support\Facades\Http::timeout(3)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/100.0.0.0 Safari/537.36'
                    ])
                    ->get($url);
                $isAlive = $response->successful();
            } catch (\Exception $e) {
                $isAlive = false;
            }

            // Update master record
            $master->has_website = $isAlive;
            $master->save();

            $scanned[] = [
                'id' => $p->id,
                'name' => $master->name,
                'website' => $master->website,
                'has_website' => $isAlive
            ];
        }

        return response()->json([
            'success' => true,
            'message' => "Deep Scan selesai untuk {$count} website!",
            'scanned' => $scanned,
            'balance' => $user->fresh()->credit_balance
        ]);
    }
// -------------------------------------------------------------
    // Route Feature Endpoints
    // -------------------------------------------------------------

    /**
     * Generate route summary (distance, time, cost) for selected places.
     */
    public function generateRouteSummary(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:user_places,id',
            'algorithm' => 'nullable|string|in:nearest,tsp-approx',
        ]);

        $algorithm = $request->input('algorithm', 'nearest');
        $user = Auth::user();
        $places = UserPlace::with('masterPlace')
            ->whereIn('id', $request->ids)
            ->where('user_id', $user->id)
            ->get()
            ->filter(function ($p) {
                return $p->masterPlace && $p->masterPlace->latitude !== null && $p->masterPlace->longitude !== null;
            })
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->masterPlace->name,
                    'latitude' => $p->masterPlace->latitude,
                    'longitude' => $p->masterPlace->longitude,
                ];
            })
            ->toArray();

        if (empty($places)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada lokasi dengan koordinat valid.',
            ], 422);
        }

        /** @var RouteService $service */
        $service = app(RouteService::class);
        $routeData = $service->generateRouteData($places, $algorithm);
        $summary = $service->summarizeRoute($routeData['ordered_places'], $routeData['total_distance_m']);

        // Log activity
        RouteLog::create([
            'user_id' => $user->id,
            'action' => 'generate',
            'details' => $service->encodeRouteData([
                'summary' => $summary,
                'places' => $routeData['ordered_places'],
            ]),
        ]);

        return response()->json([
            'success' => true,
            'summary' => $summary,
            'ordered_places' => $routeData['ordered_places'],
        ]);
    }

    /**
     * Save a generated route for later use.
     */
    public function saveRoute(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:user_places,id',
            'name' => 'required|string|max:255',
            'algorithm' => 'nullable|string|in:nearest,tsp-approx',
        ]);

        $algorithm = $request->input('algorithm', 'nearest');
        $user = Auth::user();
        // Reuse generation logic
        $places = UserPlace::with('masterPlace')
            ->whereIn('id', $request->ids)
            ->where('user_id', $user->id)
            ->get()
            ->filter(function ($p) {
                return $p->masterPlace && $p->masterPlace->latitude !== null && $p->masterPlace->longitude !== null;
            })
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->masterPlace->name,
                    'latitude' => $p->masterPlace->latitude,
                    'longitude' => $p->masterPlace->longitude,
                ];
            })
            ->toArray();

        /** @var RouteService $service */
        $service = app(RouteService::class);
        $routeData = $service->generateRouteData($places, $algorithm);
        $summary = $service->summarizeRoute($routeData['ordered_places'], $routeData['total_distance_m']);

        $saved = SavedRoute::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'route_data' => $service->encodeRouteData([
                'summary' => $summary,
                'places' => $routeData['ordered_places'],
            ]),
            'algorithm' => $algorithm,
            'total_distance' => $summary['total_distance_km'],
            'total_time' => $summary['estimated_time_min'],
            'total_cost' => $summary['estimated_cost_rp'],
        ]);

        // Log activity
        RouteLog::create([
            'user_id' => $user->id,
            'action' => 'save',
            'details' => json_encode(['saved_route_id' => $saved->id]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rute berhasil disimpan.',
            'saved_route_id' => $saved->id,
        ]);
    }

    /**
     * Load a previously saved route.
     */
    public function loadRoute($id)
    {
        $user = Auth::user();
        $route = SavedRoute::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        $data = json_decode($route->route_data, true);
        return response()->json([
            'success' => true,
            'route' => $data,
            'metadata' => [
                'name' => $route->name,
                'algorithm' => $route->algorithm,
                'total_distance' => $route->total_distance,
                'total_time' => $route->total_time,
                'total_cost' => $route->total_cost,
            ],
        ]);
    }

    /**
     * List saved routes for the authenticated user.
     */
    public function listSavedRoutes()
    {
        $user = Auth::user();
        $routes = SavedRoute::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return response()->json($routes);
    }

    /**
     * Demo route generation without deducting balance.
     */
    public function demoRoute(Request $request)
    {
        // Reuse generateRouteSummary but skip balance checks
        $request->merge(['algorithm' => $request->input('algorithm', 'nearest')]);
        return $this->generateRouteSummary($request);
    }

    /**
     * Export a saved route as Excel or PDF.
     */
    public function exportRoute(Request $request, $format, $id)
    {
        $request->validate([
            'format' => 'required|string|in:excel,pdf',
        ]);
        $user = Auth::user();
        $route = SavedRoute::where('id', $id)->where('user_id', $user->id)->firstOrFail();
        $data = json_decode($route->route_data, true);
        $places = $data['places'] ?? [];

        if ($format === 'excel') {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $headers = ['No', 'Nama Tempat', 'Latitude', 'Longitude'];
            $sheet->fromArray($headers, null, 'A1');
            $row = 2;
            foreach ($places as $idx => $place) {
                $sheet->setCellValue('A' . $row, $idx + 1);
                $sheet->setCellValue('B' . $row, $place['name'] ?? '');
                $sheet->setCellValue('C' . $row, $place['latitude'] ?? '');
                $sheet->setCellValue('D' . $row, $place['longitude'] ?? '');
                $row++;
            }
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $fileName = 'Rute_' . $route->id . '_' . now()->format('Ymd_His') . '.xlsx';
            $tempPath = storage_path('app/' . $fileName);
            $writer->save($tempPath);
            return response()->download($tempPath)->deleteFileAfterSend(true);
        }

        // PDF export (simple)
        $html = view('export.route_pdf', ['route' => $route, 'places' => $places])->render();
        $pdf = \PDF::loadHTML($html);
        return $pdf->download('Rute_' . $route->id . '.pdf');
    }

    public function exportMapRoute(Request $request)
    {
        $request->validate([
            'format' => 'required|string|in:excel,pdf',
            'ids' => 'required|array',
            'ids.*' => 'exists:user_places,id',
        ]);
        
        $format = $request->format;
        $user = Auth::user();
        
        // Fetch places based on IDs
        $placesRaw = \App\Models\UserPlace::with('masterPlace')
            ->whereIn('id', $request->ids)
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('id');
            
        // Order them exactly as passed in 'ids'
        $places = [];
        foreach ($request->ids as $id) {
            if (isset($placesRaw[$id])) {
                $p = $placesRaw[$id];
                $places[] = [
                    'name' => $p->masterPlace->name ?? '',
                    'latitude' => $p->masterPlace->latitude ?? '',
                    'longitude' => $p->masterPlace->longitude ?? '',
                    'address' => $p->masterPlace->address ?? '',
                    'phone' => $p->masterPlace->phone ?? '',
                ];
            }
        }

        if ($format === 'excel') {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $headers = ['No', 'Nama Tempat', 'Alamat', 'Telepon', 'Latitude', 'Longitude'];
            $sheet->fromArray($headers, null, 'A1');
            $row = 2;
            foreach ($places as $idx => $place) {
                $sheet->setCellValue('A' . $row, $idx + 1);
                $sheet->setCellValue('B' . $row, $place['name']);
                $sheet->setCellValue('C' . $row, $place['address']);
                $sheet->setCellValue('D' . $row, $place['phone']);
                $sheet->setCellValue('E' . $row, $place['latitude']);
                $sheet->setCellValue('F' . $row, $place['longitude']);
                $row++;
            }
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $fileName = 'Rute_Kunjungan_' . now()->format('Ymd_His') . '.xlsx';
            $tempPath = storage_path('app/' . $fileName);
            $writer->save($tempPath);
            return response()->download($tempPath)->deleteFileAfterSend(true);
        }

        abort(400, 'Format not supported');
    }

    /**
     * Record a generic route activity.
     */
    public function logRouteActivity(Request $request)
    {
        $request->validate([
            'action' => 'required|string',
            'details' => 'nullable|array',
        ]);
        $user = Auth::user();
        RouteLog::create([
            'user_id' => $user->id,
            'action' => $request->action,
            'details' => $request->details ? json_encode($request->details) : null,
        ]);
        return response()->json(['success' => true]);
    }

    /**
     * Get statistics for the user's routes.
     */
    public function getStatistics()
    {
        $user = Auth::user();
        $totalRoutes = SavedRoute::where('user_id', $user->id)->count();
        $avgDistance = SavedRoute::where('user_id', $user->id)->avg('total_distance');
        $avgCost = SavedRoute::where('user_id', $user->id)->avg('total_cost');
        return response()->json([
            'total_routes' => $totalRoutes,
            'average_distance_km' => $avgDistance ? round($avgDistance, 2) : 0,
            'average_cost_rp' => $avgCost ? round($avgCost) : 0,
        ]);
    }

    // -------------------------------------------------------------
    // End of Route Feature Endpoints
    // -------------------------------------------------------------

}
