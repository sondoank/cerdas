<?php

namespace Modules\Landingpage\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LandingpagePro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;

class TokoPintarController extends Controller
{
    /**
     * Tampilkan Dasbor Sentral Toko Pintar
     */
    public function index()
    {
        $user = Auth::user();

        // Cari LP Pro milik user yang mengandung blok "product_list"
        $lps = LandingpagePro::where('user_id', $user->id)->get();
        $storeLp = null;

        foreach ($lps as $lp) {
            if (!empty($lp->components)) {
                $components = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
                if (is_array($components)) {
                    foreach ($components as $block) {
                        if (isset($block['type']) && $block['type'] === 'product_list') {
                            $storeLp = $lp;
                            break 2;
                        }
                    }
                }
            }
        }

        // Ambil jumlah produk aktif
        $totalProducts = \Modules\Inventory\Models\InventoryProduct::where('user_id', $user->id)->count();

        // Hitung total Leads (Pesanan via WA)
        $leadsCount = 0;
        if ($storeLp) {
            $contactTable = "zu{$user->id}_contacts";
            if (\Illuminate\Support\Facades\Schema::hasTable($contactTable)) {
                $leadsCount = \Illuminate\Support\Facades\DB::table($contactTable)
                    ->where('category', 'LP Pro: ' . $storeLp->title)
                    ->count();
            }
        }

        // Hitung total Kunjungan Web
        $viewCount = $storeLp ? $storeLp->view_count : 0;

        // --- NEW FEATURES ---
        $recentOrders = [];
        $chartData = [];
        $latestProducts = [];
        
        if ($storeLp) {
            $contactTable = "zu{$user->id}_contacts";
            if (\Illuminate\Support\Facades\Schema::hasTable($contactTable)) {
                // Get recent 5 orders
                $recentOrders = \Illuminate\Support\Facades\DB::table($contactTable)
                    ->where('category', 'LP Pro: ' . $storeLp->title)
                    ->orderByDesc('created_at')
                    ->take(5)
                    ->get();
                    
                // Get chart data for last 7 days
                $last7Days = now()->subDays(6)->startOfDay();
                $chartQuery = \Illuminate\Support\Facades\DB::table($contactTable)
                    ->select(\Illuminate\Support\Facades\DB::raw('DATE(created_at) as date'), \Illuminate\Support\Facades\DB::raw('count(*) as count'))
                    ->where('category', 'LP Pro: ' . $storeLp->title)
                    ->where('created_at', '>=', $last7Days)
                    ->groupBy('date')
                    ->get()
                    ->pluck('count', 'date')->toArray();
                
                // Format chart data for 7 days
                for ($i = 6; $i >= 0; $i--) {
                    $dateObj = now()->subDays($i);
                    $dateStr = $dateObj->format('Y-m-d');
                    $labelStr = $dateObj->translatedFormat('d M');
                    $chartData['labels'][] = $labelStr;
                    $chartData['series'][] = isset($chartQuery[$dateStr]) ? $chartQuery[$dateStr] : 0;
                }
            }
        }
        
        // Latest 5 products
        $latestProducts = \Modules\Inventory\Models\InventoryProduct::where('user_id', $user->id)
            ->orderByDesc('id')
            ->take(5)
            ->get();

        // All products (id and name for select lists)
        $allProducts = \Modules\Inventory\Models\InventoryProduct::where('user_id', $user->id)
            ->select('id', 'name', 'image')
            ->orderBy('name')
            ->get();

        return Inertia::render('Landingpage::TokoPintar/Dashboard', [
            'storeLp' => $storeLp,
            'totalProducts' => $totalProducts,
            'leadsCount' => $leadsCount,
            'viewCount' => $viewCount,
            'recentOrders' => $recentOrders,
            'chartData' => empty($chartData) ? ['labels' => [], 'series' => []] : $chartData,
            'latestProducts' => $latestProducts,
            'allProducts' => $allProducts,
            'inventoryUrl' => '/inventory' // Shortcut url
        ]);
    }

    public function settings()
    {
        $user = Auth::user();

        // Cari LP Pro milik user yang mengandung blok "product_list"
        $lps = LandingpagePro::where('user_id', $user->id)->get();
        $storeLp = null;

        foreach ($lps as $lp) {
            if (!empty($lp->components)) {
                $components = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
                if (is_array($components)) {
                    foreach ($components as $block) {
                        if (isset($block['type']) && $block['type'] === 'product_list') {
                            $storeLp = $lp;
                            break 2;
                        }
                    }
                }
            }
        }

        if (!$storeLp) {
            return redirect()->route('toko-pintar.index')->with('error', 'Silakan buat Toko Pintar terlebih dahulu.');
        }

        return Inertia::render('Landingpage::TokoPintar/Settings', [
            'storeLp' => $storeLp,
        ]);
    }

    public function design()
    {
        $user = Auth::user();

        // Cari LP Pro milik user yang mengandung blok "product_list"
        $lps = LandingpagePro::where('user_id', $user->id)->get();
        $storeLp = null;

        foreach ($lps as $lp) {
            if (!empty($lp->components)) {
                $components = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
                if (is_array($components)) {
                    foreach ($components as $block) {
                        if (isset($block['type']) && $block['type'] === 'product_list') {
                            $storeLp = $lp;
                            break 2;
                        }
                    }
                }
            }
        }

        if (!$storeLp) {
            return redirect()->route('toko-pintar.index')->with('error', 'Silakan buat Toko Pintar terlebih dahulu.');
        }

        return Inertia::render('Landingpage::TokoPintar/Design', [
            'storeLp' => $storeLp,
        ]);
    }

    /**
     * Fitur One-Click Setup: Bikin Toko Otomatis
     */
    public function setup(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|alpha_dash|unique:landingpage_pros,url'
        ]);

        $user = Auth::user();

        // Cek apakah sudah ada toko biar nggak double
        $lps = LandingpagePro::where('user_id', $user->id)->get();
        foreach ($lps as $lp) {
            if (!empty($lp->components)) {
                $components = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
                if (is_array($components) && collect($components)->contains('type', 'product_list')) {
                    return redirect()->route('toko-pintar.index')->with('error', 'Anda sudah memiliki Toko Pintar aktif.');
                }
            }
        }

        // Bikin template komponen default untuk Toko Pintar
        $storeName = $request->title;
        $urlSlug = $request->url;

        $defaultComponents = [
            [
                "id" => "hero_" . uniqid(),
                "type" => "hero_advanced",
                "data" => [
                    "title" => "Selamat Datang di " . $storeName,
                    "subtitle" => "Pusat belanja online terpercaya dengan berbagai produk pilihan.",
                    "primaryAction" => "Belanja Sekarang",
                    "primaryLink" => "#katalog",
                    "showSecondary" => false,
                    "image" => "https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80",
                    "bgColor" => "#f8fafc",
                    "textColor" => "#1e293b",
                    "height" => "vh-75"
                ]
            ],
            [
                "id" => "catalog_" . uniqid(),
                "type" => "product_list",
                "data" => [
                    "title" => "Produk Kami",
                    "subtitle" => "Pilih dan pesan langsung via WhatsApp",
                    "sourceType" => "inventory", // SETTING OTOMATIS!
                    "categoryId" => "",
                    "columns" => 3,
                    "bgColor" => "#ffffff"
                ]
            ]
        ];

        $defaultDesign = [
            "primaryColor" => "#3b82f6",
            "secondaryColor" => "#f8fafc",
            "fontFamily" => "Inter, sans-serif",
            "animations" => true
        ];

        // Buat record LP Pro
        $lp = LandingpagePro::create([
            'user_id' => $user->id,
            'title' => $storeName,
            'url' => $urlSlug,
            'components' => json_encode($defaultComponents),
            'design' => json_encode($defaultDesign),
            'status' => 1
        ]);

        return redirect()->route('toko-pintar.index')->with('success', 'Toko Pintar berhasil dibuat!');
    }
    /**
     * Mengupdate nama dan url toko yang sudah ada.
     */
    public function updateInfo(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|alpha_dash'
        ]);

        $user = Auth::user();

        // Cari toko milik user (bisa ada lebih dari 1 LP, tapi kita asumsikan yang pertama yang mengandung product_list)
        $lps = LandingpagePro::where('user_id', $user->id)->get();
        $storeLp = null;
        
        foreach ($lps as $lp) {
            if (!empty($lp->components)) {
                $components = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
                if (is_array($components)) {
                    foreach ($components as $block) {
                        if (isset($block['type']) && $block['type'] === 'product_list') {
                            $storeLp = $lp;
                            break 2;
                        }
                    }
                }
            }
        }

        if (!$storeLp) {
            return redirect()->route('toko-pintar.index')->with('error', 'Toko tidak ditemukan.');
        }

        // Cek apakah URL dipakai oleh LP lain (bukan milik LP ini sendiri)
        $existingUrl = LandingpagePro::where('url', $request->url)
            ->where('id', '!=', $storeLp->id)
            ->first();

        if ($existingUrl) {
            // Throw validation exception for inertia
            throw \Illuminate\Validation\ValidationException::withMessages([
                'url' => ['Tautan URL tersebut sudah digunakan, silakan pilih yang lain.']
            ]);
        }

        // Update data
        $storeLp->title = $request->title;
        $storeLp->url = $request->url;
        $storeLp->save();

        return redirect()->route('toko-pintar.index')->with('success', 'Informasi toko pintar berhasil diperbarui.');
    }

    public function updateWaSettings(Request $request)
    {
        $request->validate([
            'wa_number' => 'required|string',
            'store_id' => 'required|integer'
        ]);

        $user = Auth::user();
        $storeLp = LandingpagePro::where('user_id', $user->id)->where('id', $request->store_id)->first();
        
        if (!$storeLp) {
            return back()->with('error', 'Toko tidak ditemukan.');
        }

        // Clean WA number format (remove non-numeric characters)
        $cleanNumber = preg_replace('/[^0-9]/', '', $request->wa_number);
        
        if (empty($cleanNumber)) {
            $cleanNumber = $request->wa_number; // fallback
        }

        $components = is_string($storeLp->components) ? json_decode($storeLp->components, true) : $storeLp->components;
        if (is_array($components)) {
            foreach ($components as &$block) {
                if (isset($block['type']) && $block['type'] === 'product_list') {
                    $block['wa_number'] = $cleanNumber;
                    break;
                }
            }
            $storeLp->components = $components;
        }

        // Use the lead rotator setting to explicitly store this single admin number
        // Alternatively, use floating_wa_number. Let's use rotator_numbers to ensure notification overrides user phone.
        $storeLp->enable_lead_rotator = 1;
        $storeLp->rotator_numbers = [$cleanNumber];
        $storeLp->save();

        return back()->with('success', 'Nomor WA penerima pesanan berhasil disimpan.');
    }

    /**
     * Tampilkan Halaman Pengaturan Tema Toko (Desain Cepat)
     */
    public function theme($id)
    {
        $user = Auth::user();
        $storeLp = LandingpagePro::where('user_id', $user->id)->where('id', $id)->firstOrFail();
        
        // Extract basic theme data if it exists in components
        $components = is_string($storeLp->components) ? json_decode($storeLp->components, true) : $storeLp->components;
        
        // We look for hero_header config to populate the form if available
        $themeConfig = [
            'theme_color' => '#3b82f6', // Default blue
            'banner_image' => null,
            'welcome_text' => 'Selamat datang di toko kami!',
        ];

        if (is_array($components)) {
            foreach ($components as $block) {
                if (isset($block['type']) && $block['type'] === 'hero') {
                    if (isset($block['data'])) {
                        $themeConfig['welcome_text'] = $block['data']['headline'] ?? $themeConfig['welcome_text'];
                        $themeConfig['banner_image'] = $block['data']['image'] ?? null;
                    }
                }
            }
        }

        return Inertia::render('Landingpage::TokoPintar/ThemeSettings', [
            'storeLp' => $storeLp,
            'themeConfig' => $themeConfig
        ]);
    }

    /**
     * Proses Simpan Pengaturan Tema Toko (Desain Cepat)
     */
    public function updateTheme(Request $request, $id)
    {
        $request->validate([
            'theme_color' => 'required|string',
            'welcome_text' => 'nullable|string',
            'banner_image' => 'nullable|image|max:2048' // Optional upload
        ]);

        $user = Auth::user();
        $storeLp = LandingpagePro::where('user_id', $user->id)->where('id', $id)->firstOrFail();

        // Handle File Upload for Banner
        $bannerUrl = $request->input('banner_image_existing'); // If kept
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->move(public_path('uploads/lp_pro_images'), $fileName);
            $bannerUrl = url('uploads/lp_pro_images/' . $fileName);
        }

        // Generate the standardized components JSON for a smart store
        $components = [
            // 2. Hero Header for Banner
            [
                'id' => 'hero_store_' . time(),
                'type' => 'hero',
                'data' => [
                    'headline' => $request->welcome_text ?? 'Selamat datang!',
                    'subheadline' => 'Temukan berbagai produk berkualitas kami di sini.',
                    'image' => $bannerUrl,
                    'bgColor' => $request->theme_color,
                    'textColor' => '#ffffff',
                ]
            ],
            // 3. Product Catalog Grid
            [
                'id' => 'products_' . time(),
                'type' => 'product_list',
                'data' => [
                    'sourceType' => 'inventory',
                    'columns' => 3,
                    'bgColor' => '#f8f9fa',
                ]
            ]
        ];

        // Ensure we preserve other blocks if they exist (or maybe overwrite? For Toko Pintar "Quick Design" it's cleaner to just overwrite or merge smartly)
        // For simplicity and "Quick Mode", we overwrite to ensure the clean look, but the user is warned in UI.
        
        $storeLp->components = $components;
        
        // Optionally update global brand color if supported
        if ($request->hasFile('logo')) {
            // Logic for logo upload if needed in future
        }

        $storeLp->save();

        return back()->with('success', 'Tema berhasil disimpan dan diterapkan!');
    }

    /**
     * Cache payload tema untuk preview real-time
     */
    public function previewTheme(Request $request, $id)
    {
        $request->validate([
            'theme_color' => 'required|string',
            'welcome_text' => 'nullable|string',
        ]);

        $user = Auth::user();
        $storeLp = LandingpagePro::where('user_id', $user->id)->where('id', $id)->firstOrFail();

        // Handle File Upload for Banner (sama seperti updateTheme)
        $bannerUrl = $request->input('banner_image_existing'); 
        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $fileName = time() . '_preview_' . $file->getClientOriginalName();
            $path = $file->move(public_path('uploads/lp_pro_images'), $fileName);
            $bannerUrl = url('uploads/lp_pro_images/' . $fileName);
        }

        $previewId = uniqid('preview_');
        \Illuminate\Support\Facades\Cache::put($previewId, [
            'theme_color' => $request->theme_color,
            'welcome_text' => $request->welcome_text,
            'banner_image' => $bannerUrl
        ], now()->addMinutes(15));

        return response()->json([
            'preview_id' => $previewId,
            'preview_url' => route('toko-pintar.public', ['url' => $storeLp->url, 'preview_id' => $previewId])
        ]);
    }

    public function products()
    {
        $user = Auth::user();
        
        $products = \Modules\Inventory\Models\InventoryProduct::where('user_id', $user->id)
            ->with(['category', 'variants'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $categories = \Modules\Inventory\Models\InventoryCategory::where('user_id', $user->id)->get();
        
        return Inertia::render('Landingpage::TokoPintar/Products', [
            'products' => $products,
            'categories' => $categories
        ]);
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:inventory_categories,id',
            'description' => 'nullable|string',
            'images.*' => 'nullable|image|max:2048', // max 2MB per image
            'images' => 'nullable|array|max:5', // max 5 images
            'variants' => 'nullable|string', // JSON string
            'badge' => 'nullable|string|max:50',
            'condition' => 'nullable|string|in:Baru,Bekas',
            'marketplace_links' => 'nullable|string', // JSON string
        ]);

        $user = Auth::user();
        $gallery = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/products'), $filename);
                $gallery[] = '/uploads/products/' . $filename;
            }
        }

        // Set the first image as the primary image
        $mainImage = count($gallery) > 0 ? $gallery[0] : null;

        $product = \Modules\Inventory\Models\InventoryProduct::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'price' => $request->price,
            'cost_price' => $request->cost_price ?? 0,
            'stock' => $request->stock ?? 0,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image' => $mainImage,
            'gallery' => $gallery,
            'is_visible_to_ai' => true,
            'badge' => $request->badge,
            'condition' => $request->condition ?? 'Baru',
            'marketplace_links' => $request->filled('marketplace_links')
                ? json_decode($request->marketplace_links, true)
                : null,
        ]);

        $initialStock = (int) ($request->stock ?? 0);
        if ($initialStock > 0) {
            \Modules\Inventory\Models\InventoryTransaction::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'type' => 'masuk',
                'quantity' => $initialStock,
                'notes' => 'Stok Awal dari Toko Pintar',
                'date' => now()
            ]);
        }

        if ($request->filled('variants')) {
            $variants = json_decode($request->variants, true);
            if (is_array($variants)) {
                foreach ($variants as $variant) {
                    if (!empty($variant['name']) && isset($variant['price']) && isset($variant['stock'])) {
                        \Modules\Inventory\Models\InventoryProductVariant::create([
                            'product_id' => $product->id,
                            'name' => $variant['name'],
                            'price' => $variant['price'],
                            'stock' => $variant['stock']
                        ]);
                    }
                }
            }
        }

        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    public function updateProduct(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:inventory_categories,id',
            'description' => 'nullable|string',
            'images.*' => 'nullable|image|max:2048',
            'images' => 'nullable|array|max:5',
            'existing_gallery' => 'nullable|array', // For keeping images that were not deleted
            'existing_gallery.*' => 'string',
            'variants' => 'nullable|string',
            'badge' => 'nullable|string|max:50',
            'condition' => 'nullable|string|in:Baru,Bekas',
            'marketplace_links' => 'nullable|string', // JSON string
        ]);

        $user = Auth::user();
        $product = \Modules\Inventory\Models\InventoryProduct::where('user_id', $user->id)->findOrFail($id);

        $newGallery = $request->existing_gallery ?? [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/products'), $filename);
                $newGallery[] = '/uploads/products/' . $filename;
            }
        }
        
        // Enforce max 5
        if(count($newGallery) > 5) {
            $newGallery = array_slice($newGallery, 0, 5);
        }

        $mainImage = count($newGallery) > 0 ? $newGallery[0] : null;

        $newStock = (int) ($request->stock ?? 0);
        $oldStock = (int) $product->stock;
        $stockDiff = $newStock - $oldStock;

        $product->image = $mainImage;
        $product->gallery = $newGallery;
        $product->name = $request->name;
        $product->price = $request->price;
        $product->cost_price = $request->cost_price ?? 0;
        $product->stock = $newStock;
        $product->category_id = $request->category_id;
        $product->description = $request->description;
        $product->badge = $request->badge;
        $product->condition = $request->condition ?? 'Baru';
        $product->marketplace_links = $request->filled('marketplace_links')
            ? json_decode($request->marketplace_links, true)
            : null;
        $product->save();

        if ($stockDiff != 0) {
            \Modules\Inventory\Models\InventoryTransaction::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'type' => $stockDiff > 0 ? 'masuk' : 'keluar',
                'quantity' => abs($stockDiff),
                'notes' => 'Penyesuaian stok dari Toko Pintar',
                'date' => now()
            ]);
        }

        if ($request->has('variants')) {
            // Remove old variants
            $product->variants()->delete();
            $variants = json_decode($request->variants, true);
            if (is_array($variants)) {
                foreach ($variants as $variant) {
                    if (!empty($variant['name']) && isset($variant['price']) && isset($variant['stock'])) {
                        \Modules\Inventory\Models\InventoryProductVariant::create([
                            'product_id' => $product->id,
                            'name' => $variant['name'],
                            'price' => $variant['price'],
                            'stock' => $variant['stock']
                        ]);
                    }
                }
            }
        }

        return back()->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroyProduct($id)
    {
        $user = Auth::user();
        $product = \Modules\Inventory\Models\InventoryProduct::where('user_id', $user->id)->findOrFail($id);
        
        if ($product->image && str_starts_with($product->image, '/uploads/products/')) {
            $oldPath = public_path($product->image);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }
        
        $product->delete();

        return back()->with('success', 'Produk berhasil dihapus!');
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        \Modules\Inventory\Models\InventoryCategory::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    /**
     * Simpan konfigurasi ongkir RajaOngkir ke dalam kolom design toko.
     */
    public function updateShippingSettings(Request $request)
    {
        $request->validate([
            'rajaongkir_api_key' => 'required',
            'origin_city_id'     => 'required',
            'origin_city_name'   => 'required',
            'couriers'           => 'nullable|array',
        ]);

        $user    = Auth::user();
        $lps     = LandingpagePro::where('user_id', $user->id)->get();
        $storeLp = null;

        foreach ($lps as $lp) {
            $comps = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
            if (is_array($comps) && collect($comps)->contains('type', 'product_list')) {
                $storeLp = $lp;
                break;
            }
        }

        if (!$storeLp) {
            return back()->with('error', 'Toko tidak ditemukan.');
        }

        $design = is_array($storeLp->design) ? $storeLp->design : [];
        $design['shipping'] = [
            'rajaongkir_api_key' => $request->rajaongkir_api_key,
            'origin_city_id'     => $request->origin_city_id,
            'origin_city_name'   => $request->origin_city_name,
            'couriers'           => $request->couriers ?? ['jne', 'jnt', 'sicepat', 'pos'],
            'free_shipping_min_order' => $request->free_shipping_min_order ?? null,
            'free_shipping_subsidy'   => $request->free_shipping_subsidy ?? null,
            'free_shipping_excluded_products' => $request->free_shipping_excluded_products ?? [],
        ];
        $storeLp->design = $design;
        $storeLp->save();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Pengaturan ongkir berhasil disimpan!']);
        }
        return back()->with('success', 'Pengaturan ongkir berhasil disimpan!');
    }

    public function updateCoupons(Request $request)
    {
        $request->validate([
            'coupons' => 'nullable|array',
        ]);

        $user    = Auth::user();
        $lps     = LandingpagePro::where('user_id', $user->id)->get();
        $storeLp = null;

        foreach ($lps as $lp) {
            $comps = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
            if (is_array($comps) && collect($comps)->contains('type', 'product_list')) {
                $storeLp = $lp;
                break;
            }
        }

        if (!$storeLp) {
            return response()->json(['message' => 'Toko tidak ditemukan.'], 404);
        }

        $design = is_array($storeLp->design) ? $storeLp->design : [];
        $design['coupons'] = $request->coupons ?? [];
        
        $storeLp->design = $design;
        $storeLp->save();

        return response()->json(['message' => 'Kode promo berhasil disimpan!']);
    }

    /**
     * Proxy: Daftar Provinsi dari RajaOngkir (auth — hanya untuk admin toko).
     * Mendukung api_key dari query param (untuk tes sebelum simpan).
     */
    public function getRajaOngkirProvinces(\Illuminate\Http\Request $request)
    {
        $apiKey = $request->query('api_key');

        if (!$apiKey) {
            // Fallback: ambil dari database
            $user    = Auth::user();
            $lps     = LandingpagePro::where('user_id', $user->id)->get();
            $storeLp = null;

            foreach ($lps as $lp) {
                $comps = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
                if (is_array($comps) && collect($comps)->contains('type', 'product_list')) {
                    $storeLp = $lp;
                    break;
                }
            }

            $design = is_array($storeLp?->design) ? $storeLp->design : [];
            $apiKey = $design['shipping']['rajaongkir_api_key'] ?? null;
        }

        if (!$apiKey) {
            return response()->json(['error' => 'API Key belum dikonfigurasi.'], 400);
        }

        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'key' => $apiKey,
            'Accept' => 'application/json',
        ])->get('https://rajaongkir.komerce.id/api/v1/destination/province');

        return response()->json($response->json());
    }

    /**
     * Proxy: Daftar Kota dari RajaOngkir (auth — hanya untuk admin toko).
     * Mendukung api_key dari query param (untuk tes sebelum simpan).
     */
    public function getRajaOngkirCities(\Illuminate\Http\Request $request)
    {
        $apiKey = $request->query('api_key');

        if (!$apiKey) {
            $user    = Auth::user();
            $lps     = LandingpagePro::where('user_id', $user->id)->get();
            $storeLp = null;

            foreach ($lps as $lp) {
                $comps = is_string($lp->components) ? json_decode($lp->components, true) : $lp->components;
                if (is_array($comps) && collect($comps)->contains('type', 'product_list')) {
                    $storeLp = $lp;
                    break;
                }
            }

            $design = is_array($storeLp?->design) ? $storeLp->design : [];
            $apiKey = $design['shipping']['rajaongkir_api_key'] ?? null;
        }

        if (!$apiKey) {
            return response()->json(['error' => 'API Key belum dikonfigurasi.'], 400);
        }

        $provinceId = $request->query('province_id');
        $url = 'https://rajaongkir.komerce.id/api/v1/destination/city';
        if ($provinceId) {
            $url .= '/' . $provinceId;
        }

        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'key' => $apiKey,
            'Accept' => 'application/json',
        ])->get($url);

        return response()->json($response->json());
    }

    /**
     * Proxy: Daftar Provinsi dari RajaOngkir (publik — untuk frontend toko).
     */
    public function getPublicRajaOngkirProvinces(\Illuminate\Http\Request $request, $url)
    {
        $storeLp = LandingpagePro::where('url', $url)->first();
        if (!$storeLp) {
            return response()->json(['error' => 'Toko tidak ditemukan.'], 404);
        }

        $design = is_array($storeLp->design) ? $storeLp->design : [];
        $apiKey = $design['shipping']['rajaongkir_api_key'] ?? null;

        if (!$apiKey) {
            return response()->json(['error' => 'API Key belum dikonfigurasi.'], 400);
        }

        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'key' => $apiKey,
            'Accept' => 'application/json',
        ])->get('https://rajaongkir.komerce.id/api/v1/destination/province');

        return response()->json($response->json());
    }

    /**
     * Proxy: Daftar Kota dari RajaOngkir (publik — untuk frontend toko).
     */
    public function getPublicRajaOngkirCities(\Illuminate\Http\Request $request, $url)
    {
        $storeLp = LandingpagePro::where('url', $url)->first();
        if (!$storeLp) {
            return response()->json(['error' => 'Toko tidak ditemukan.'], 404);
        }

        $design = is_array($storeLp->design) ? $storeLp->design : [];
        $apiKey = $design['shipping']['rajaongkir_api_key'] ?? null;

        if (!$apiKey) {
            return response()->json(['error' => 'API Key belum dikonfigurasi.'], 400);
        }

        $provinceId = $request->query('province_id');
        $apiUrl = 'https://rajaongkir.komerce.id/api/v1/destination/city';
        if ($provinceId) {
            $apiUrl .= '/' . $provinceId;
        }

        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'key' => $apiKey,
            'Accept' => 'application/json',
        ])->get($apiUrl);

        return response()->json($response->json());
    }

    /**
     * Hitung ongkir real-time dari RajaOngkir (publik — dipanggil dari halaman toko).
     */
    public function calculateShippingCost(\Illuminate\Http\Request $request, $url)
    {
        $request->validate([
            'destination_city_id' => 'required',
            'weight'              => 'required|numeric|min:1',
            'courier'             => 'required|string',
        ]);

        $storeLp = LandingpagePro::where('url', $url)->first();

        if (!$storeLp) {
            return response()->json(['error' => 'Toko tidak ditemukan.'], 404);
        }

        $design     = is_array($storeLp->design) ? $storeLp->design : [];
        $shipping   = $design['shipping'] ?? null;

        if (!$shipping || empty($shipping['rajaongkir_api_key'])) {
            return response()->json(['error' => 'Fitur ongkir belum dikonfigurasi oleh toko ini.'], 400);
        }

        $apiKey      = $shipping['rajaongkir_api_key'];
        $originCity  = $shipping['origin_city_id'];

        $response = \Illuminate\Support\Facades\Http::asForm()->withHeaders([
            'key' => $apiKey,
            'Accept' => 'application/json',
        ])->post('https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost', [
                'origin'      => $originCity,
                'destination' => $request->destination_city_id,
                'weight'      => (int) $request->weight,
                'courier'     => strtolower($request->courier),
            ]);

        \Illuminate\Support\Facades\Log::info('Komerce Cost Response:', ['status' => $response->status(), 'body' => $response->json()]);

        return response()->json($response->json());
    }
}
