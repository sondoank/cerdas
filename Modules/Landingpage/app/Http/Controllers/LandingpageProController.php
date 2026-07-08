<?php

namespace Modules\Landingpage\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LandingpagePro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Modules\Device\Models\Device;
use Modules\Whatsapp\Models\Berkala;

use Modules\SettingAi\Models\SettingAi;

class LandingpageProController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $isSuperAdmin = $user->role_id == 1; // role_id 1 = Super Admin
        
        // Cek permission jika perlu (mirip controller lama)
        if ($user->role_id == 2 && $user->lp != 1) {
             return redirect()->route('dashboard');
        }

        // Super Admin sees all, regular users see only their own
        $lpsQuery = $isSuperAdmin 
            ? LandingpagePro::with('user:id,name')
            : LandingpagePro::where('user_id', $user->id);
            
        $lps = $lpsQuery->orderBy('created_at', 'desc')->get();

        // Count leads for each LP
        foreach ($lps as $lp) {
            // For super admin, use the LP owner's contact table
            $lpUserId = $lp->user_id;
            $contactTable = "zu{$lpUserId}_contacts";
            
            if (\Illuminate\Support\Facades\Schema::hasTable($contactTable)) {
                $lp->leads_count = \Illuminate\Support\Facades\DB::table($contactTable)
                    ->where('category', 'LP Pro: ' . $lp->title)
                    ->count();
            } else {
                $lp->leads_count = 0;
            }
            
            // Add user name for super admin view
            if ($isSuperAdmin) {
                $lp->user_name = $lp->user->name ?? 'Unknown';
            }

            // Check if it's a store
            $lp->is_store = false;
            if (!empty($lp->components)) {
                $components = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
                if (is_array($components)) {
                    foreach ($components as $block) {
                        if (isset($block['type']) && $block['type'] === 'product_list') {
                            $lp->is_store = true;
                            break;
                        }
                    }
                }
            }
        }

        return Inertia::render('Landingpage::ProIndex', [
            'lps' => $lps,
            'isSuperAdmin' => $isSuperAdmin
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $devices = Device::where('user_id', $user->id)->get();
        $ais = SettingAi::where('user_id', $user->id)->get();

        return Inertia::render('Landingpage::ProBuilder', [
            'devices' => $devices,
            'ais' => $ais,
            'inventoryProducts' => \Modules\Inventory\Models\InventoryProduct::where('user_id', $user->id)->with('variants')->get(),
            'inventoryCategories' => \Modules\Inventory\Models\InventoryCategory::where('user_id', $user->id)->get(),
            'lp' => null // Mode create
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|unique:landingpage_pros,url|alpha_dash',
            'components' => 'nullable|array',
            'design' => 'nullable|array',
            'meta_description' => 'nullable|string|max:500',
            'meta_image' => 'nullable|string|max:255',
            'fb_pixel' => 'nullable|string|max:50',
            'google_analytics' => 'nullable|string|max:50',
            'floating_wa' => 'nullable|boolean',
            'floating_wa_number' => 'nullable|string|max:20',
            'floating_wa_text' => 'nullable|string|max:255',
            'redirect_url' => 'nullable|string|max:500',
            'header_scripts' => 'nullable|string',
            'footer_scripts' => 'nullable|string',
            'enable_auto_reply' => 'nullable|boolean',
            'auto_reply_message' => 'nullable|string',
            'followups' => 'nullable|array',
            'enable_lead_rotator' => 'nullable|boolean',
            'rotator_numbers' => 'nullable|array',
            'webhook_url' => 'nullable|string|max:500',
            'contact_tags' => 'nullable|string|max:255',
            'ai_assistant_id' => 'nullable|integer',
            'google_sheet_id' => 'nullable|string|max:255',
            'inventory_product_id' => 'nullable|integer',
        ]);

        $user = Auth::user();

        $lp = LandingpagePro::create([
            'user_id' => $user->id,
            'device_id' => $request->device_id,
            'title' => $request->title,
            'url' => $request->url,
            'meta_description' => $request->meta_description,
            'meta_image' => $request->meta_image,
            'fb_pixel' => $request->fb_pixel,
            'google_analytics' => $request->google_analytics,
            'floating_wa' => $request->floating_wa ?? false,
            'floating_wa_number' => $request->floating_wa_number,
            'floating_wa_text' => $request->floating_wa_text,
            'redirect_url' => $request->redirect_url,
            'header_scripts' => $request->header_scripts,
            'footer_scripts' => $request->footer_scripts,
            'enable_auto_reply' => $request->enable_auto_reply ?? false,
            'auto_reply_message' => $request->auto_reply_message,
            'enable_lead_rotator' => $request->enable_lead_rotator ?? false,
            'rotator_numbers' => $request->rotator_numbers ?? [],
            'webhook_url' => $request->webhook_url,
            'contact_tags' => $request->contact_tags,
            'ai_assistant_id' => $request->ai_assistant_id,
            'google_sheet_id' => $request->google_sheet_id,
            'inventory_product_id' => $request->inventory_product_id,
            'components' => $request->components ?? [],
            'design' => $request->design ?? [],
            'status' => true,
        ]);

        // Handle Follow-ups (Berkala)
        if ($request->followups && is_array($request->followups)) {
            $proses_id = uniqid();
            foreach ($request->followups as $f) {
                Berkala::create([
                    'user_id' => $user->id,
                    'category' => 'landingpage-pro',
                    'device_id' => $request->device_id,
                    'message' => $f['message'],
                    'hari' => $f['hari'],
                    'jam' => $f['jam'],
                    'status' => 0,
                    'proses_id' => $proses_id
                ]);
            }
            $lp->update(['berkala_id' => $proses_id]);
        }

        return redirect()->route('landingpage-pro.index')
            ->with('success', 'Landing Page Pro berhasil dibuat!');
    }

    public function generateAiDesign(Request $request, $id)
    {
        $lp = LandingpagePro::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        
        $request->validate([
            'prompt' => 'required|string|max:1000'
        ]);

        $userPrompt = $request->input('prompt');

        $systemPrompt = "Kamu adalah desainer UI/UX E-Commerce kelas dunia. Pengguna ingin membuat toko online dengan deskripsi: '{$userPrompt}'. 
        Berikan rekomendasi desain berupa warna utama (primaryColor dalam format Hex), warna teks (textColor, biasanya putih #ffffff atau gelap #1f2937), jenis font modern (fontFamily dari Google Fonts, misal: 'Inter', 'Outfit', 'Playfair Display'), dan sebuah kalimat slogan/tagline pendek untuk toko tersebut (tagline).
        PENTING: Balas HANYA dengan JSON murni tanpa ada formatting markdown, markdown code block (seperti ```json), atau teks lain di sekitarnya.
        Contoh balasan:
        {
            \"primaryColor\": \"#ec4899\",
            \"textColor\": \"#ffffff\",
            \"fontFamily\": \"Inter\",
            \"tagline\": \"Kecantikan dalam setiap sentuhan\"
        }";

        try {
            // Check AI Balance before doing anything
            $user = \App\Models\User::find(Auth::id());
            if ($user->credit_balance < 690) {
                throw new \Exception('Saldo AI tidak mencukupi (Butuh Rp 690). Silakan top up terlebih dahulu.');
            }

            $response = $this->callGeminiApi($systemPrompt);
            
            // Clean up if gemini returned markdown by accident
            $response = str_replace(['```json', '```'], '', $response);
            $response = trim($response);
            
            $designData = json_decode($response, true);
            
            if (!$designData || !isset($designData['primaryColor'])) {
                throw new \Exception('Gagal memproses data desain dari AI.');
            }

            // Update landingpage design
            $design = is_array($lp->design) ? $lp->design : (json_decode($lp->design, true) ?? []);
            $design['theme_color'] = $designData['primaryColor'];
            $design['font_family'] = $designData['fontFamily'] ?? 'Inter';
            $lp->design = $design;
            
            // Update hero component if exists
            $components = is_array($lp->components) ? $lp->components : (json_decode($lp->components, true) ?? []);
            foreach ($components as &$comp) {
                if ($comp['type'] === 'hero') {
                    $comp['data']['bgColor'] = $designData['primaryColor'];
                    $comp['data']['textColor'] = $designData['textColor'] ?? '#ffffff';
                    $comp['data']['headline'] = $designData['tagline'] ?? ($comp['data']['headline'] ?? '');
                }
                if ($comp['type'] === 'navigation') {
                     $comp['data']['bgColor'] = $designData['primaryColor'];
                     $comp['data']['textColor'] = $designData['textColor'] ?? '#ffffff';
                }
            }
            $lp->components = $components;
            
            $lp->save();

            // Deduct AI Balance after successful design application
            \App\Models\AiTransaction::logAndDeduct(
                Auth::id(),
                'toko_pintar_ai_designer',
                690,
                'Generate Desain Etalase (AI)'
            );

            return back()->with('success', 'Desain toko berhasil diperbarui otomatis oleh AI!');

        } catch (\Exception $e) {
            return back()->withErrors(['prompt' => $e->getMessage()]);
        }
    }

    private function callGeminiApi(string $prompt): string
    {
        $keys = \Modules\SettingAi\Models\AiApiKey::where('provider', 'gemini')
            ->where('is_active', true)
            ->orderBy('error_count', 'asc')
            ->orderBy('last_used_at', 'asc')
            ->get();
            
        if ($keys->isEmpty()) {
            $envKey = config('services.gemini.key');
            if ($envKey) {
                return $this->attemptGeminiRequest($prompt, $envKey);
            }
            throw new \Exception('Tidak ada API Key Gemini yang tersedia.');
        }

        $lastError = '';
        foreach ($keys as $dbKey) {
            try {
                $response = $this->attemptGeminiRequest($prompt, $dbKey->api_key);
                $dbKey->update(['last_used_at' => now(), 'error_count' => 0]);
                return $response;
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                $dbKey->increment('error_count');
                \Illuminate\Support\Facades\Log::warning("Gemini Key ID {$dbKey->id} failed for AI Designer: " . $lastError);
            }
        }
        throw new \Exception($lastError ?: 'Semua API Key Gemini sedang tidak tersedia. Silakan coba lagi nanti.');
    }

    private function attemptGeminiRequest(string $prompt, string $apiKey): string
    {
        $model = 'gemini-1.5-flash';
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
        $data = [
            'contents' => [['parts' => [['text' => $prompt]]]]
        ];
        $response = \Illuminate\Support\Facades\Http::timeout(30)->post($url, $data);
        $result = $response->json();
        
        if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
            return $result['candidates'][0]['content']['parts'][0]['text'];
        }
        
        if (isset($result['error']['message'])) {
            $errorMsg = $result['error']['message'] ?? 'Unknown Gemini Error';
            throw new \Exception($errorMsg);
        }
        
        throw new \Exception('Respons tidak valid dari Gemini API.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = Auth::user();
        $lp = LandingpagePro::where('user_id', $user->id)->findOrFail($id);
        $devices = Device::where('user_id', $user->id)->get();
        $ais = SettingAi::where('user_id', $user->id)->get();
        
        // Fetch followups if berkala_id exists
        $followups = [];
        if ($lp->berkala_id) {
            $followups = Berkala::where('proses_id', $lp->berkala_id)->get();
        }

        return Inertia::render('Landingpage::ProBuilder', [
            'devices' => $devices,
            'ais' => $ais,
            'inventoryProducts' => \Modules\Inventory\Models\InventoryProduct::where('user_id', $user->id)->with('variants')->get(),
            'inventoryCategories' => \Modules\Inventory\Models\InventoryCategory::where('user_id', $user->id)->get(),
            'lp' => $lp,
            'followups' => $followups
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $lp = LandingpagePro::where('user_id', $user->id)->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|alpha_dash|unique:landingpage_pros,url,' . $id,
            'components' => 'nullable|array',
            'meta_description' => 'nullable|string|max:500',
            'meta_image' => 'nullable|string|max:255',
            'fb_pixel' => 'nullable|string|max:50',
            'google_analytics' => 'nullable|string|max:50',
            'floating_wa' => 'nullable|boolean',
            'floating_wa_number' => 'nullable|string|max:20',
            'floating_wa_text' => 'nullable|string|max:255',
            'redirect_url' => 'nullable|string|max:500',
            'header_scripts' => 'nullable|string',
            'footer_scripts' => 'nullable|string',
            'enable_auto_reply' => 'nullable|boolean',
            'auto_reply_message' => 'nullable|string',
            'followups' => 'nullable|array',
            'enable_lead_rotator' => 'nullable|boolean',
            'rotator_numbers' => 'nullable|array',
            'webhook_url' => 'nullable|string|max:500',
            'contact_tags' => 'nullable|string|max:255',
            'ai_assistant_id' => 'nullable|integer',
            'google_sheet_id' => 'nullable|string|max:255',
            'inventory_product_id' => 'nullable|integer',
        ]);

        $lp->update([
            'title' => $request->title,
            'url' => $request->url,
            'device_id' => $request->device_id,
            'meta_description' => $request->meta_description,
            'meta_image' => $request->meta_image,
            'fb_pixel' => $request->fb_pixel,
            'google_analytics' => $request->google_analytics,
            'floating_wa' => $request->floating_wa ?? false,
            'floating_wa_number' => $request->floating_wa_number,
            'floating_wa_text' => $request->floating_wa_text,
            'redirect_url' => $request->redirect_url,
            'header_scripts' => $request->header_scripts,
            'footer_scripts' => $request->footer_scripts,
            'enable_auto_reply' => $request->enable_auto_reply ?? false,
            'auto_reply_message' => $request->auto_reply_message,
            'enable_lead_rotator' => $request->enable_lead_rotator ?? false,
            'rotator_numbers' => $request->rotator_numbers ?? [],
            'webhook_url' => $request->webhook_url,
            'contact_tags' => $request->contact_tags,
            'ai_assistant_id' => $request->ai_assistant_id,
            'google_sheet_id' => $request->google_sheet_id,
            'inventory_product_id' => $request->inventory_product_id,
            'components' => $request->components,
            'design' => $request->design,
        ]);

        // Handle Follow-ups (Berkala Sync)
        if ($request->followups && is_array($request->followups)) {
            $proses_id = $lp->berkala_id ?: uniqid();
            
            // Delete removed followups (simple sync: delete all and re-create for this proses_id)
            // Or better: update existing and create new
            Berkala::where('proses_id', $proses_id)->delete();
            
            foreach ($request->followups as $f) {
                Berkala::create([
                    'user_id' => $user->id,
                    'category' => 'landingpage-pro',
                    'device_id' => $request->device_id,
                    'message' => $f['message'],
                    'hari' => $f['hari'],
                    'jam' => $f['jam'],
                    'status' => 0,
                    'proses_id' => $proses_id
                ]);
            }
            if (!$lp->berkala_id) {
                $lp->update(['berkala_id' => $proses_id]);
            }
        } else if ($lp->berkala_id) {
             // If followups cleared in request but existed in DB
             Berkala::where('proses_id', $lp->berkala_id)->delete();
             $lp->update(['berkala_id' => null]);
        }

        // Jika request dari AJAX/Builder auto-save, return JSON
        if ($request->wantsJson()) {
            return response()->json(['message' => 'Saved', 'status' => 200]);
        }

        return redirect()->route('landingpage-pro.index')
            ->with('success', 'Perubahan berhasil disimpan!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $lp = LandingpagePro::where('user_id', $user->id)->findOrFail($id);
        
        // Delete associated followups
        if ($lp->berkala_id) {
            Berkala::where('proses_id', $lp->berkala_id)->delete();
        }
        
        $lp->delete();

        return redirect()->route('landingpage-pro.index')
            ->with('success', 'Landing Page dihapus.');
    }

    /**
     * Duplicate the specified resource.
     */
    public function duplicate($id)
    {
        $user = Auth::user();
        $original = LandingpagePro::where('user_id', $user->id)->findOrFail($id);
        
        $new = $original->replicate();
        $new->title = $original->title . ' (Copy)';
        $new->url = $original->url . '-copy-' . uniqid();
        $new->view_count = 0;
        $new->save();

        return redirect()->route('landingpage-pro.index')
            ->with('success', 'Landing Page berhasil diduplikasi!');
    }
    
    /**
     * Render the public page
     */
    public function publicView($url)
    {
        $lp = LandingpagePro::where('url', $url)->where('status', true)->firstOrFail();
        
        // Handle preview mode
        if (request()->has('preview_id')) {
            $previewData = \Illuminate\Support\Facades\Cache::get(request()->preview_id);
            if ($previewData) {
                $components = [
                    [
                        'id' => 'hero_store_preview',
                        'type' => 'hero',
                        'data' => [
                            'headline' => $previewData['welcome_text'] ?? 'Selamat datang!',
                            'subheadline' => 'Temukan berbagai produk berkualitas kami di sini.',
                            'image' => $previewData['banner_image'],
                            'bgColor' => $previewData['theme_color'],
                            'textColor' => '#ffffff',
                        ]
                    ],
                    [
                        'id' => 'products_preview',
                        'type' => 'product_list',
                        'data' => [
                            'sourceType' => 'inventory',
                            'columns' => 3,
                            'bgColor' => '#f8f9fa',
                        ]
                    ]
                ];
                $lp->components = $components;
            }
        } else {
            // Increment view count hanya jika bukan mode preview
            $lp->increment('view_count');
        }
        
        // Ambil data produk dan kategori untuk Toko Pintar (Web Storefront)
        $inventoryProducts = \Modules\Inventory\Models\InventoryProduct::where('user_id', $lp->user_id)->with('variants')->get();
        $inventoryCategories = \Modules\Inventory\Models\InventoryCategory::where('user_id', $lp->user_id)->get();
        
        return view('landingpage-pro.public', compact('lp', 'inventoryProducts', 'inventoryCategories'));
    }
}
