<?php

namespace Modules\Inventory\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Inventory\Models\InventoryProduct;
use Modules\Inventory\Models\InventoryCategory;
use Modules\Inventory\Models\InventoryTransaction;
use Modules\Inventory\Models\InventorySupplier;
use Illuminate\Validation\Rule;
use Modules\Inventory\Models\InventoryWarehouse;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Contact;

class InventoryController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $userId = $user->id;
        
        $this->seedDefaultCategoriesIfNeeded($user);

        $stats = [
            'total_products' => InventoryProduct::where('user_id', $userId)->count(),
            'low_stock' => InventoryProduct::where('user_id', $userId)
                ->whereColumn('stock', '<=', 'min_stock')
                ->count(),
            'total_transactions' => InventoryTransaction::where('user_id', $userId)->count(),
        ];

        $products = InventoryProduct::with(['category', 'supplier'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $transactions = InventoryTransaction::with('product')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $suppliers = InventorySupplier::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        $categories = InventoryCategory::where('user_id', $userId)
            ->orWhereNull('user_id')
            ->orderBy('name', 'asc')
            ->get();

        // Calculate AI Restock / Sales Run-Out Forecast Projections
        $forecastProducts = [];
        foreach ($products as $prod) {
            // Count total items sold in the last 14 days
            $outQty = InventoryTransaction::where('product_id', $prod->id)
                ->where('type', 'out')
                ->where('transaction_date', '>=', now()->subDays(14))
                ->sum('quantity');
            
            $dailyBurnRate = $outQty / 14;
            
            if ($dailyBurnRate > 0) {
                $daysRemaining = round($prod->stock / $dailyBurnRate, 1);
            } else {
                $daysRemaining = 999; // Represents infinite/safe
            }
            
            $status = 'Safe';
            $statusColor = 'success';
            
            if ($daysRemaining <= 3) {
                $status = 'Sangat Kritis';
                $statusColor = 'danger';
            } elseif ($daysRemaining <= 7) {
                $status = 'Kritis';
                $statusColor = 'warning';
            } elseif ($daysRemaining <= 14) {
                $status = 'Hati-Hati';
                $statusColor = 'info';
            } else {
                $status = 'Aman';
                $statusColor = 'success';
            }
            
            $forecastProducts[] = [
                'id' => $prod->id,
                'name' => $prod->name,
                'sku' => $prod->sku ?: '-',
                'stock' => $prod->stock,
                'unit' => $prod->unit,
                'daily_burn' => round($dailyBurnRate, 2),
                'days_remaining' => $daysRemaining == 999 ? '∞' : $daysRemaining,
                'status' => $status,
                'status_color' => $statusColor,
                'recommended_order' => $dailyBurnRate > 0 ? ceil($dailyBurnRate * 14) : $prod->min_stock,
                'warehouse_location' => $prod->warehouse_location ?: 'Gudang Utama',
                'supplier' => $prod->supplier ? [
                    'id' => $prod->supplier->id,
                    'name' => $prod->supplier->name,
                    'phone' => $prod->supplier->phone,
                    'contact_person' => $prod->supplier->contact_person,
                ] : null
            ];
        }
        
        // Sort so that the most critical items (fewest days remaining) appear first
        usort($forecastProducts, function($a, $b) {
            $da = $a['days_remaining'] === '∞' ? 9999 : $a['days_remaining'];
            $db = $b['days_remaining'] === '∞' ? 9999 : $b['days_remaining'];
            return $da <=> $db;
        });

        // Calculate Dead Stock products (0 out transactions in last 60 days)
        $deadStockProducts = [];
        $sixtyDaysAgo = now()->subDays(60);
        
        foreach ($products as $prod) {
            // Count outbound movements in 60 days
            $outCount = InventoryTransaction::where('product_id', $prod->id)
                ->where('type', 'out')
                ->where('transaction_date', '>=', $sixtyDaysAgo)
                ->count();
                
            if ($outCount === 0 && $prod->stock > 0) {
                // Determine how many days since last outbound transaction
                $lastOutTx = InventoryTransaction::where('product_id', $prod->id)
                    ->where('type', 'out')
                    ->orderBy('transaction_date', 'desc')
                    ->first();
                    
                $daysSinceLastSale = $lastOutTx 
                    ? (int) abs(round(now()->diffInDays($lastOutTx->transaction_date)))
                    : (int) abs(round(now()->diffInDays($prod->created_at))); // fallback to creation date if no sales ever
                
                $deadStockProducts[] = [
                    'id' => $prod->id,
                    'name' => $prod->name,
                    'sku' => $prod->sku ?: '-',
                    'stock' => $prod->stock,
                    'unit' => $prod->unit,
                    'price' => $prod->price,
                    'days_inactive' => $daysSinceLastSale,
                    'warehouse_location' => $prod->warehouse_location ?: 'Gudang Utama',
                ];
            }
        }
        
        // Sort dead stock by longest inactive period first
        usort($deadStockProducts, function($a, $b) {
            return $b['days_inactive'] <=> $a['days_inactive'];
        });

        // Load user's custom warehouses, fallback to default if none exist
        $warehouseRecords = InventoryWarehouse::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        $userWarehouseNames = $warehouseRecords->pluck('name')->toArray();

        if (empty($userWarehouseNames)) {
            $userWarehouseNames = ['Gudang Utama'];
        }

        // Chart Data (Last 30 Days)
        $chartDataRaw = InventoryTransaction::where('user_id', $userId)
            ->where('transaction_date', '>=', now()->subDays(30))
            ->get();
        
        $chartDates = [];
        $chartIn = [];
        $chartOut = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartDates[] = now()->subDays($i)->format('d M');
            $chartIn[] = $chartDataRaw->where('type', 'in')->filter(function($trx) use ($date) {
                return \Carbon\Carbon::parse($trx->transaction_date)->format('Y-m-d') === $date;
            })->sum('quantity');
            $chartOut[] = $chartDataRaw->where('type', 'out')->filter(function($trx) use ($date) {
                return \Carbon\Carbon::parse($trx->transaction_date)->format('Y-m-d') === $date;
            })->sum('quantity');
        }
        $chartData = [
            'labels' => $chartDates,
            'in' => $chartIn,
            'out' => $chartOut
        ];

        // Top 5 Products
        $topProducts = InventoryTransaction::where('user_id', $userId)
            ->where('type', 'out')
            ->where('transaction_date', '>=', now()->subDays(30))
            ->selectRaw('product_id, SUM(quantity) as total_sold')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->with('product')
            ->get();

        return Inertia::render('Inventory::Index', [
            'stats' => $stats,
            'products' => $products,
            'transactions' => $transactions,
            'suppliers' => $suppliers,
            'categories' => $categories,
            'forecast' => $forecastProducts,
            'deadStock' => $deadStockProducts,
            'warehouses' => $userWarehouseNames,
            'warehouseRecords' => $warehouseRecords,
            'chartData' => $chartData,
            'topProducts' => $topProducts,
        ]);
    }

    public function promotions()
    {
        $userId = auth()->id();
        $products = InventoryProduct::where('user_id', $userId)->get();

        // Calculate Dead Stock products (0 out transactions in last 60 days)
        $deadStockProducts = [];
        $sixtyDaysAgo = now()->subDays(60);
        
        foreach ($products as $prod) {
            // Count outbound movements in 60 days
            $outCount = InventoryTransaction::where('product_id', $prod->id)
                ->where('type', 'out')
                ->where('transaction_date', '>=', $sixtyDaysAgo)
                ->count();
                
            if ($outCount === 0 && $prod->stock > 0) {
                // Determine how many days since last outbound transaction
                $lastOutTx = InventoryTransaction::where('product_id', $prod->id)
                    ->where('type', 'out')
                    ->orderBy('transaction_date', 'desc')
                    ->first();
                    
                $daysSinceLastSale = $lastOutTx 
                    ? (int) abs(round(now()->diffInDays($lastOutTx->transaction_date)))
                    : (int) abs(round(now()->diffInDays($prod->created_at))); // fallback to creation date if no sales ever
                
                $deadStockProducts[] = [
                    'id' => $prod->id,
                    'name' => $prod->name,
                    'sku' => $prod->sku ?: '-',
                    'stock' => $prod->stock,
                    'unit' => $prod->unit,
                    'price' => $prod->price,
                    'days_inactive' => $daysSinceLastSale,
                    'warehouse_location' => $prod->warehouse_location ?: 'Gudang Utama',
                ];
            }
        }
        
        // Sort dead stock by longest inactive period first
        usort($deadStockProducts, function($a, $b) {
            return $b['days_inactive'] <=> $a['days_inactive'];
        });

        return Inertia::render('Inventory::Promotions', [
            'deadStock' => $deadStockProducts,
        ]);
    }

    public function products(Request $request)
    {
        $user = auth()->user();
        $userId = $user->id;
        
        $this->seedDefaultCategoriesIfNeeded($user);

        $query = InventoryProduct::with('category')->where('user_id', $userId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->whereColumn('stock', '<=', 'min_stock');
            } elseif ($request->stock_status === 'safe') {
                $query->whereColumn('stock', '>', 'min_stock');
            }
        }

        $sort = $request->get('sort_by', 'created_at');
        $order = $request->get('sort_order', 'desc');
        
        $allowedSorts = ['name', 'price', 'stock', 'created_at'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $order);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(10)->withQueryString();
        $categories = InventoryCategory::where('user_id', auth()->id())->get();
        
        $posSetting = \Modules\Pos\Models\PosSetting::where('user_id', auth()->id())->first();
        $skuGenerationType = $posSetting ? $posSetting->sku_generation_type : 'manual';
        $customUnits = $posSetting && $posSetting->custom_units ? $posSetting->custom_units : 'pcs,kg,gram,liter,ml,box,pack,lusin,kodi';

        return Inertia::render('Inventory::Products', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category_id', 'stock_status', 'sort_by', 'sort_order']),
            'skuGenerationType' => $skuGenerationType,
            'customUnits' => $customUnits
        ]);
    }

    public function transactions(Request $request)
    {
        $query = InventoryTransaction::with('product')
            ->where('user_id', auth()->id());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('product', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            })->orWhere('notes', 'like', "%{$search}%");
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $perPage = $request->filled('per_page') ? (int) $request->per_page : 15;

        $transactions = $query->orderBy('created_at', 'desc')
            ->paginate($perPage)->withQueryString();

        $products = InventoryProduct::where('user_id', auth()->id())
            ->orderBy('name')
            ->get(['id', 'name', 'sku', 'stock']);

        return Inertia::render('Inventory::Transactions', [
            'transactions' => $transactions,
            'products' => $products,
            'filters' => $request->only(['search', 'type', 'per_page'])
        ]);
    }

    public function suppliers()
    {
        $suppliers = InventorySupplier::where('user_id', auth()->id())
            ->orderBy('name', 'asc')
            ->get();

        return Inertia::render('Inventory::Suppliers', [
            'suppliers' => $suppliers
        ]);
    }

    public function settings()
    {
        $posSetting = \Modules\Pos\Models\PosSetting::firstOrCreate(
            ['user_id' => auth()->id()],
            ['store_name' => auth()->user()->name, 'receipt_template' => 'thermal_58mm']
        );

        return Inertia::render('Inventory::Settings', [
            'settings' => $posSetting
        ]);
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'sku_generation_type' => 'nullable|in:manual,auto_cat_name,auto_cat_date,auto_random,auto_prefix_increment',
            'sku_custom_prefix' => 'nullable|string|max:50',
        ]);

        $posSetting = \Modules\Pos\Models\PosSetting::firstOrCreate(
            ['user_id' => auth()->id()],
            ['store_name' => auth()->user()->name, 'receipt_template' => 'thermal_58mm']
        );

        $posSetting->update($validated);

        return back()->with('success', 'Pengaturan inventori berhasil disimpan!');
    }

    public function storeProduct(Request $request)
    {
        $userId = auth()->id();
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100',
            'category_id' => 'nullable',
            'supplier_id' => 'nullable',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'warehouse_location' => 'nullable|string|max:100',
            'is_visible_to_ai' => 'boolean',
            'product_type' => 'nullable|string|in:goods,service,raw_material',
            'batch_number' => 'nullable|string|max:100',
            'expiry_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'gallery' => 'nullable|array|max:5',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ]);

        $categoryId = $request->category_id;
        if ($categoryId === 'new' || !$categoryId) {
            $categoryId = null;
        }
        
        if ($request->new_category_name) {
            $cat = InventoryCategory::create([
                'user_id' => $userId,
                'name' => $request->new_category_name
            ]);
            $categoryId = $cat->id;
        }

        $supplierId = $request->supplier_id;
        if ($supplierId === 'new' || !$supplierId) {
            $supplierId = null;
        }


        // Auto-generate SKU based on PosSetting if not manual
        $sku = $request->sku;
        if (empty($sku)) {
            $posSetting = \Modules\Pos\Models\PosSetting::where('user_id', $userId)->first();
            $skuGenType = $posSetting ? $posSetting->sku_generation_type : 'manual';
            
            if ($skuGenType !== 'manual') {
                $catName = 'PRD';
                if ($categoryId) {
                    $cat = InventoryCategory::where('user_id', $userId)->find($categoryId);
                    if ($cat) $catName = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $cat->name), 0, 3));
                }
                
                if ($skuGenType === 'auto_cat_name') {
                    $prodName = strtoupper(substr(preg_replace('/[^B-DF-HJ-NP-TV-Z]/i', '', $request->name), 0, 3)); // 3 consonants
                    if (strlen($prodName) < 3) $prodName = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $request->name), 0, 3));
                    $sku = $catName . '-' . $prodName . '-' . rand(100, 999);
                } elseif ($skuGenType === 'auto_cat_date') {
                    $sku = $catName . '-' . date('ymd') . '-' . rand(10, 99);
                } elseif ($skuGenType === 'auto_random') {
                    $sku = 'PRD-' . strtoupper(substr(md5(uniqid()), 0, 5));
                } elseif ($skuGenType === 'auto_prefix_increment') {
                    $prefix = $posSetting->sku_custom_prefix ?: 'INV-';
                    
                    // Logic to find next sequence
                    $lastProduct = \Modules\Inventory\Models\InventoryProduct::where('user_id', $userId)
                        ->where('sku', 'like', $prefix . '%')
                        ->orderBy('id', 'desc')
                        ->first();
                        
                    $nextNum = 1;
                    if ($lastProduct) {
                        $lastNumStr = str_replace($prefix, '', $lastProduct->sku);
                        if (is_numeric($lastNumStr)) {
                            $nextNum = intval($lastNumStr) + 1;
                        } else {
                            $nextNum = \Modules\Inventory\Models\InventoryProduct::where('user_id', $userId)->where('sku', 'like', $prefix . '%')->count() + 1;
                        }
                    }
                    $sku = $prefix . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
                }
                
                // Ensure uniqueness
                while (InventoryProduct::where('user_id', $userId)->where('sku', $sku)->exists()) {
                    $sku .= rand(1, 9);
                }
            }
        }

        $galleryPaths = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('products', 'public');
            }
        }

        InventoryProduct::create([
            'user_id' => $userId,
            'category_id' => $categoryId,
            'supplier_id' => $supplierId,
            'name' => $request->name,
            'sku' => $sku,
            'price' => $request->price,
            'cost_price' => $request->cost_price,
            'stock' => $request->stock,
            'min_stock' => $request->min_stock,
            'unit' => $request->unit ?: 'Pcs',
            'description' => $request->description,
            'warehouse_location' => $request->warehouse_location ?: 'Gudang Utama',
            'is_visible_to_ai' => $request->has('is_visible_to_ai') ? $request->is_visible_to_ai : true,
            'product_type' => $request->product_type ?: 'goods',
            'batch_number' => $request->batch_number,
            'expiry_date' => $request->expiry_date,
            'image' => $request->hasFile('image') ? $request->file('image')->store('products', 'public') : null,
            'gallery' => $galleryPaths,
        ]);

        return redirect()->back()->with('success', __('Produk berhasil ditambahkan.'));
    }

    public function updateProduct(Request $request, $id)
    {
        $userId = auth()->id();
        $product = InventoryProduct::where('user_id', $userId)->findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:100',
            'category_id' => 'nullable',
            'supplier_id' => 'nullable',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'warehouse_location' => 'nullable|string|max:100',
            'is_visible_to_ai' => 'boolean',
            'product_type' => 'nullable|string|in:goods,service,raw_material',
            'batch_number' => 'nullable|string|max:100',
            'expiry_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'gallery' => 'nullable|array|max:5',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'retained_gallery' => 'nullable|array',
        ]);

        $categoryId = $request->category_id;
        if ($categoryId === 'new' || !$categoryId) {
            $categoryId = null;
        }

        if ($request->new_category_name) {
            $cat = InventoryCategory::create([
                'user_id' => $userId,
                'name' => $request->new_category_name
            ]);
            $categoryId = $cat->id;
        }

        $supplierId = $request->supplier_id;
        if ($supplierId === 'new' || !$supplierId) {
            $supplierId = null;
        }

        $sku = $request->sku ?? $product->sku;

        $updateData = [
            'category_id' => $categoryId,
            'supplier_id' => $supplierId,
            'name' => $request->name,
            'sku' => $sku,
            'price' => $request->price,
            'cost_price' => $request->cost_price,
            'stock' => $request->stock,
            'min_stock' => $request->min_stock,
            'unit' => $request->unit ?: 'Pcs',
            'description' => $request->description,
            'warehouse_location' => $request->warehouse_location ?: 'Gudang Utama',
            'is_visible_to_ai' => $request->has('is_visible_to_ai') ? $request->is_visible_to_ai : true,
            'product_type' => $request->product_type ?: 'goods',
            'batch_number' => $request->batch_number,
            'expiry_date' => $request->expiry_date,
        ];

        if ($request->hasFile('image')) {
            if ($product->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image);
            }
            $updateData['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('primary_image_path') && $request->primary_image_path !== $product->image) {
            $updateData['image'] = $request->primary_image_path;
        }

        $galleryPaths = $request->input('retained_gallery', []);
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $galleryPaths[] = $file->store('products', 'public');
            }
        }
        
        $oldGallery = $product->gallery ?? [];
        $filesToDelete = array_diff($oldGallery, $galleryPaths);
        foreach ($filesToDelete as $file) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($file);
        }
        $updateData['gallery'] = $galleryPaths;

        $product->update($updateData);

        return redirect()->back()->with('success', __('Produk berhasil diperbarui.'));
    }

    public function destroyProduct($id)
    {
        $product = InventoryProduct::where('user_id', auth()->id())->findOrFail($id);
        
        if ($product->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image);
        }
        
        if ($product->gallery && is_array($product->gallery)) {
            foreach ($product->gallery as $file) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($file);
            }
        }

        $product->delete();
        return redirect()->back()->with('success', __('Produk berhasil dihapus.'));
    }

    public function storeSupplier(Request $request)
    {
        $request->validate([
            'code' => [
                'nullable', 'string', 'max:50',
                Rule::unique('inventory_suppliers')->where(fn ($query) => $query->where('user_id', auth()->id()))
            ],
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'status' => 'boolean',
            'pic_phone' => 'nullable|string|max:50',
            'salutation' => 'nullable|string|max:50',
            'nickname' => 'nullable|string|max:100',
            'payment_type' => 'nullable|string|max:50',
            'term_days' => 'nullable|integer',
            'bank_name' => 'nullable|string|max:100',
            'bank_account' => 'nullable|string|max:50',
            'bank_account_name' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:50',
            'supplier_category' => 'nullable|string|max:100',
            'lead_time_days' => 'nullable|integer',
            'notes' => 'nullable|string',
            'province_id' => 'nullable|string|max:2',
            'city_id' => 'nullable|string|max:4',
            'district_id' => 'nullable|string|max:7',
        ]);
        $data = $request->all();
        $data['user_id'] = auth()->id();
        
        if (empty($data['code'])) {
            $count = InventorySupplier::where('user_id', auth()->id())->count() + 1;
            $data['code'] = 'SUP-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            while (InventorySupplier::where('user_id', auth()->id())->where('code', $data['code'])->exists()) {
                $count++;
                $data['code'] = 'SUP-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
        }

        $supplier = InventorySupplier::create($data);

        $this->syncSupplierToCrm($supplier);

        return redirect()->back()->with('success', __('Supplier berhasil ditambahkan.'));
    }

    public function updateSupplier(Request $request, $id)
    {
        $supplier = InventorySupplier::where('user_id', auth()->id())->findOrFail($id);
        $request->validate([
            'code' => [
                'nullable', 'string', 'max:50',
                Rule::unique('inventory_suppliers')->ignore($id)->where(fn ($query) => $query->where('user_id', auth()->id()))
            ],
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'status' => 'boolean',
            'pic_phone' => 'nullable|string|max:50',
            'salutation' => 'nullable|string|max:50',
            'nickname' => 'nullable|string|max:100',
            'payment_type' => 'nullable|string|max:50',
            'term_days' => 'nullable|integer',
            'bank_name' => 'nullable|string|max:100',
            'bank_account' => 'nullable|string|max:50',
            'bank_account_name' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:50',
            'supplier_category' => 'nullable|string|max:100',
            'lead_time_days' => 'nullable|integer',
            'notes' => 'nullable|string',
            'province_id' => 'nullable|string|max:2',
            'city_id' => 'nullable|string|max:4',
            'district_id' => 'nullable|string|max:7',
        ]);

        $supplier->update($request->all());

        $this->syncSupplierToCrm($supplier);

        return redirect()->back()->with('success', __('Supplier berhasil diperbarui.'));
    }

    public function destroySupplier($id)
    {
        $supplier = InventorySupplier::where('user_id', auth()->id())->findOrFail($id);
        $supplier->delete();
        return redirect()->back()->with('success', __('Supplier berhasil dihapus.'));
    }

    public function exportSuppliersExcel(Request $request)
    {
        $suppliers = InventorySupplier::with(['provinsi', 'kabupaten', 'kecamatan'])
            ->where('user_id', auth()->id())
            ->orderBy('name', 'asc')
            ->get();

        return (new FastExcel($suppliers))->download('daftar_supplier_inventori.xlsx', function ($supplier) {
            return [
                'Nama Perusahaan' => $supplier->name,
                'Kategori' => $supplier->supplier_category,
                'Nomor Perusahaan' => $supplier->phone,
                'Email' => $supplier->email,
                'Sapaan' => $supplier->salutation,
                'Nama Lengkap PIC' => $supplier->contact_person,
                'Panggilan' => $supplier->nickname,
                'Nomor PIC' => $supplier->pic_phone,
                'Provinsi' => $supplier->provinsi ? $supplier->provinsi->name : '',
                'Kota/Kabupaten' => $supplier->kabupaten ? $supplier->kabupaten->full_name : '',
                'Kecamatan' => $supplier->kecamatan ? $supplier->kecamatan->name : '',
                'Alamat Lengkap' => $supplier->address,
                'Tipe Pembayaran' => $supplier->payment_type,
                'Durasi Tempo (Hari)' => $supplier->term_days,
                'Nama Bank' => $supplier->bank_name,
                'Nomor Rekening' => $supplier->bank_account,
                'Atas Nama' => $supplier->bank_account_name,
                'NPWP' => $supplier->tax_id,
                'Lead Time (Hari)' => $supplier->lead_time_days,
                'Catatan' => $supplier->notes,
                'Status' => $supplier->status ? 'Aktif' : 'Non-aktif',
            ];
        });
    }

    public function downloadSupplierTemplateExcel()
    {
        $template = collect([
            [
                'Nama Supplier' => 'Contoh PT. Abadi',
                'Kontak Person' => 'Budi Santoso',
                'Telepon' => '08123456789',
                'Email' => 'budi@abadi.com',
                'Alamat' => 'Jl. Jend. Sudirman No. 1, Jakarta',
                'Status' => 'Aktif',
            ]
        ]);

        return (new FastExcel($template))->download('template_import_supplier.xlsx');
    }

    public function importSuppliersExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:5120',
        ]);

        $userId = auth()->id();
        $path = $request->file('file')->getRealPath();

        try {
            (new FastExcel)->import($path, function ($line) use ($userId) {
                if (empty($line['Nama Supplier'])) {
                    return null;
                }

                $status = true;
                if (isset($line['Status']) && strtolower(trim($line['Status'])) === 'non-aktif') {
                    $status = false;
                }

                return InventorySupplier::create([
                    'user_id' => $userId,
                    'name' => $line['Nama Supplier'],
                    'contact_person' => $line['Kontak Person'] ?? null,
                    'phone' => $line['Telepon'] ?? null,
                    'email' => $line['Email'] ?? null,
                    'address' => $line['Alamat'] ?? null,
                    'status' => $status,
                ]);
            });

            return redirect()->back()->with('success', __('Berhasil mengimpor data supplier dari Excel.'));
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['file' => __('Gagal mengimpor file: ') . $e->getMessage()]);
        }
    }

    public function storeTransaction(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|integer',
            'notes' => 'nullable|string',
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            // Lock the row to prevent race conditions
            $product = InventoryProduct::where('user_id', auth()->id())
                        ->lockForUpdate()
                        ->findOrFail($request->product_id);

            if ($request->type === 'out' && $product->stock < $request->quantity) {
                return redirect()->back()->withErrors(['quantity' => __('Stok tidak mencukupi untuk transaksi keluar.')]);
            }

            if ($request->type === 'adjustment' && $request->quantity < 0) {
                return redirect()->back()->withErrors(['quantity' => __('Stok fisik tidak boleh negatif.')]);
            }

            $difference = 0;
            if ($request->type === 'in') {
                $product->stock += $request->quantity;
                $product->save();
            } elseif ($request->type === 'out') {
                $product->stock -= $request->quantity;
                $product->save();
            } elseif ($request->type === 'adjustment') {
                $difference = $request->quantity - $product->stock;
                $product->stock = $request->quantity;
                $product->save();
            }

            InventoryTransaction::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'type' => $request->type,
                'quantity' => $request->type === 'adjustment' ? $difference : $request->quantity,
                'price' => $product->price,
                'notes' => $request->type === 'adjustment' ? 'Stock Opname (Aktual: ' . $request->quantity . ')' . ($request->notes ? ' - ' . $request->notes : '') : $request->notes,
                'transaction_date' => now()
            ]);

            return redirect()->back()->with('success', __('Transaksi berhasil dicatat.'));
        });
    }

    public function exportTransactionsExcel(Request $request)
    {
        $transactions = InventoryTransaction::with('product')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return (new FastExcel($transactions))->download('riwayat_transaksi_inventori.xlsx', function ($trx) {
            return [
                'Tanggal' => $trx->created_at ? $trx->created_at->format('Y-m-d H:i') : '-',
                'SKU Produk' => $trx->product ? $trx->product->sku : '-',
                'Nama Produk' => $trx->product ? $trx->product->name : 'Produk Dihapus',
                'Tipe Transaksi' => $trx->type === 'in' ? 'Barang Masuk' : 'Barang Keluar',
                'Jumlah' => $trx->quantity,
                'Catatan' => $trx->notes,
            ];
        });
    }

    public function transferStock(Request $request)
    {
        $userId = auth()->id();
        $request->validate([
            'product_id' => 'required|integer',
            'from_warehouse' => 'required|string|max:100',
            'to_warehouse' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        if ($request->from_warehouse === $request->to_warehouse) {
            return redirect()->back()->withErrors(['to_warehouse' => __('Gudang asal dan tujuan tidak boleh sama.')]);
        }

        // Get the source product
        $sourceProduct = InventoryProduct::where('user_id', $userId)
            ->where('warehouse_location', $request->from_warehouse)
            ->findOrFail($request->product_id);

        if ($sourceProduct->stock < $request->quantity) {
            return redirect()->back()->withErrors(['quantity' => __('Stok di gudang asal tidak mencukupi untuk melakukan transfer.')]);
        }

        // Decrease stock in source product
        $sourceProduct->decrement('stock', $request->quantity);

        // Record TRANSACTION for source product (Goods Out / Transfer Out)
        InventoryTransaction::create([
            'user_id' => $userId,
            'product_id' => $sourceProduct->id,
            'type' => 'out',
            'quantity' => $request->quantity,
            'price' => $sourceProduct->price,
            'notes' => '[Transfer Out] ' . __('Menuju') . ' ' . $request->to_warehouse . '. ' . __('Catatan') . ': ' . $request->notes,
            'transaction_date' => now()
        ]);

        // Find or create destination product
        $destinationProduct = InventoryProduct::where('user_id', $userId)
            ->where('warehouse_location', $request->to_warehouse)
            ->where('name', $sourceProduct->name)
            ->first();

        if (!$destinationProduct) {
            // Create a replica of the product in the destination warehouse
            $destinationProduct = InventoryProduct::create([
                'user_id' => $userId,
                'category_id' => $sourceProduct->category_id,
                'supplier_id' => $sourceProduct->supplier_id,
                'name' => $sourceProduct->name,
                'sku' => $sourceProduct->sku ? ($sourceProduct->sku . '-' . strtoupper(substr(uniqid(), -3))) : null,
                'price' => $sourceProduct->price,
                'stock' => $request->quantity,
                'min_stock' => $sourceProduct->min_stock,
                'unit' => $sourceProduct->unit ?: 'Pcs',
                'description' => $sourceProduct->description,
                'warehouse_location' => $request->to_warehouse,
            ]);
        } else {
            // Increase stock in destination product
            $destinationProduct->increment('stock', $request->quantity);
        }

        // Record TRANSACTION for destination product (Goods In / Transfer In)
        InventoryTransaction::create([
            'user_id' => $userId,
            'product_id' => $destinationProduct->id,
            'type' => 'in',
            'quantity' => $request->quantity,
            'price' => $destinationProduct->price,
            'notes' => '[Transfer In] ' . __('Dari') . ' ' . $request->from_warehouse . '. ' . __('Catatan') . ': ' . $request->notes,
            'transaction_date' => now()
        ]);

        return redirect()->back()->with('success', __('Stok berhasil ditransfer antar gudang.'));
    }

    public function generateDescription(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
        ]);

        $userId = auth()->id();
        $name = $request->name;
        $category = $request->category ?: 'Produk Umum';

        $systemText = "Anda adalah AI Copywriter profesional yang ahli dalam membuat deskripsi produk pemasaran yang menarik, persuasif, ramah SEO, dan berdaya jual tinggi. PENTING: Anda HANYA boleh membalas dengan hasil Teks Biasa (Plain Text). Jangan gunakan format Markdown (seperti **tebal**, *miring*, atau # heading). Jangan pernah gunakan kalimat pembuka (seperti 'Halo', 'Berikut...') atau penutup. Jangan ada obrolan tambahan apa pun.";
        $userText = "Buatkan deskripsi produk yang menarik, ramah SEO, dan langsung ke intinya untuk barang berikut:\nNama Produk: {$name}\nKategori: {$category}\n\nBerikan deskripsi yang rapi menggunakan simbol strip (-) untuk fitur unggulan produk. Jangan terlalu panjang, buat padat, profesional, dan siap dipakai di form input biasa.\nINGAT: HANYA berikan isi deskripsi produk tanpa sapaan, tanpa kata pengantar, tanpa penutup, dan TANPA FORMAT MARKDOWN BINTANG (**).";

        // Use a unique session key so it doesn't pollute the main chat session
        $tempSessionKey = 'inv_desc_gen_' . $userId . '_' . time();
        
        try {
            $response = \App\Helpers\OpenAIRequest::sendChatRequest($tempSessionKey, $systemText, $userText, $userId);
            $description = $response['choices'][0]['message']['content'];
            
            // Force clean markdown asterisks and hashes just in case the AI stubbornly includes them
            $description = str_replace(['**', '*', '#'], '', $description);
            
            // Clean up the Redis temp key
            try {
                \Illuminate\Support\Facades\Redis::del('chat_session_' . $tempSessionKey);
            } catch (\Exception $e) {
                // Ignore redis failures
            }
            
            return response()->json([
                'success' => true,
                'description' => $description
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function generatePo(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:255',
            'recommended_order' => 'required|integer',
            'unit' => 'required|string',
            'warehouse_location' => 'required|string',
            'supplier_name' => 'required|string',
            'contact_person' => 'nullable|string',
        ]);

        $userId = auth()->id();
        $productName = $request->product_name;
        $sku = $request->sku ?: '-';
        $qty = $request->recommended_order;
        $unit = $request->unit;
        $warehouse = $request->warehouse_location;
        $supplierName = $request->supplier_name;
        $contactPerson = $request->contact_person ?: $supplierName;

        $systemText = "Anda adalah AI Procurement & Purchase Assistant profesional. Tugas Anda adalah membuat draf Surat Pesanan (Purchase Order - PO) resmi yang sangat sopan, profesional, dan ringkas dalam Bahasa Indonesia untuk dikirim via WhatsApp kepada supplier.";
        
        $userText = "Buatkan draf pesan WhatsApp Purchase Order (PO) resmi untuk supplier berikut:\n"
                  . "Nama Supplier: {$supplierName}\n"
                  . "Nama Penerima/CP: {$contactPerson}\n\n"
                  . "Detail Pesanan:\n"
                  . "- Nama Produk: {$productName}\n"
                  . "- SKU: {$sku}\n"
                  . "- Jumlah Pesanan: {$qty} {$unit}\n"
                  . "- Alamat Tujuan Pengiriman/Gudang: {$warehouse}\n\n"
                  . "Tulis pesan dengan format rapi, sertakan salam pembuka profesional, detail pesanan yang jelas, dan penutup yang sopan. Pesan ini akan langsung dikirim lewat WhatsApp, jadi gunakan spasi baris/paragraf yang rapi dan emoji profesional secukupnya.";

        $tempSessionKey = 'inv_po_gen_' . $userId . '_' . time();
        
        try {
            $response = \App\Helpers\OpenAIRequest::sendChatRequest($tempSessionKey, $systemText, $userText, $userId);
            $poText = $response['choices'][0]['message']['content'];
            
            try {
                \Illuminate\Support\Facades\Redis::del('chat_session_' . $tempSessionKey);
            } catch (\Exception $e) {}
            
            return response()->json([
                'success' => true,
                'po_text' => $poText
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function generateDeadStockPromo(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:255',
            'stock' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $userId = auth()->id();
        $productName = $request->product_name;
        $sku = $request->sku ?: '-';
        $stock = $request->stock;
        $priceNum = $request->price;
        $price = number_format($priceNum, 0, ',', '.');

        // Fetch Top 5 Products for Smart Bundling context
        $topProductsQuery = InventoryTransaction::where('user_id', $userId)
            ->where('type', 'out')
            ->where('transaction_date', '>=', now()->subDays(30))
            ->selectRaw('product_id, SUM(quantity) as total_sold')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->with('product')
            ->get();

        $topProductsList = [];
        foreach ($topProductsQuery as $tp) {
            if ($tp->product && $tp->product->name !== $productName) {
                $topProductsList[] = $tp->product->name . " (Rp " . number_format($tp->product->price, 0, ',', '.') . ")";
            }
        }
        $topProductsString = count($topProductsList) > 0 ? implode(", ", $topProductsList) : "Belum ada data produk laris";

        $systemText = "Anda adalah AI Marketing Strategist & Copywriter profesional. Anda HARUS merespon HANYA dalam format JSON valid tanpa teks atau markdown tambahan apa pun (jangan gunakan blockquote ```json). \n"
                    . "Format JSON yang diharapkan:\n"
                    . "{\n"
                    . "  \"strategy\": {\n"
                    . "    \"bundling_idea\": \"Ide bundling dengan produk terlaris\",\n"
                    . "    \"dynamic_discount\": \"Saran harga diskon (misal: Diskon 20% jadi Rp XX.XXX)\",\n"
                    . "    \"target_audience\": \"Saran spesifik siapa yang cocok ditargetkan\",\n"
                    . "    \"predictive_impact\": \"Prediksi berapa hari stok habis jika promo ini dijalankan\"\n"
                    . "  },\n"
                    . "  \"copywriting\": {\n"
                    . "    \"whatsapp\": \"Teks broadcast WA (sertakan emoji dan CTA)\",\n"
                    . "    \"social_media\": \"Teks caption IG/TikTok (sertakan hashtag)\",\n"
                    . "    \"email\": \"Subjek: ... \\n\\nIsi email ...\"\n"
                    . "  }\n"
                    . "}";
        
        $userText = "Buatkan strategi dan copywriting promosi cuci gudang (dead stock) untuk produk berikut:\n"
                  . "Nama Produk: {$productName}\n"
                  . "SKU: {$sku}\n"
                  . "Stok Tersedia: {$stock} unit\n"
                  . "Harga Normal: Rp {$price}\n"
                  . "Produk Terlaris di Toko Ini (sebagai ide bundling): {$topProductsString}\n\n"
                  . "Berikan ide bundling yang spesifik dengan salah satu produk terlaris di atas jika memungkinkan, diskon harga yang masuk akal agar cepat terjual tapi tidak rugi besar, serta teks promosi yang menarik.";

        $tempSessionKey = 'inv_promo_gen_' . $userId . '_' . time();
        
        try {
            $response = \App\Helpers\OpenAIRequest::sendChatRequest($tempSessionKey, $systemText, $userText, $userId);
            $rawContent = $response['choices'][0]['message']['content'];
            
            // Remove markdown bold tags **
            $rawContent = str_replace('**', '', $rawContent);
            
            // Cleanup markdown code blocks if AI still outputs them
            $rawContent = str_replace(['```json', '```'], '', $rawContent);
            $parsedJson = json_decode(trim($rawContent), true);

            try {
                \Illuminate\Support\Facades\Redis::del('chat_session_' . $tempSessionKey);
            } catch (\Exception $e) {}
            
            if (!$parsedJson) {
                // Fallback if parsing fails
                return response()->json([
                    'success' => false,
                    'message' => 'Format AI tidak valid. Silakan coba lagi.'
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $parsedJson
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function syncToAds()
    {
        $userId = auth()->id();
        
        \Modules\Inventory\Jobs\SyncInventoryToAdsJob::dispatch($userId);

        return redirect()->back()->with('success', __('Berhasil menyinkronkan katalog produk ke otak AI (ADS) di background!'));
    }

    /**
     * Store a new warehouse for the current user.
     */
    public function storeWarehouse(Request $request)
    {
        $userId = auth()->id();
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $name = trim($request->name);

        // Check duplicate for this user (case-insensitive)
        $exists = InventoryWarehouse::where('user_id', $userId)
            ->whereRaw('LOWER(name) = ?', [strtolower($name)])
            ->exists();

        if ($exists) {
            return redirect()->back()->withErrors(['name' => __('Nama gudang sudah ada.')]);
        }

        InventoryWarehouse::create([
            'user_id' => $userId,
            'name' => $name,
        ]);

        return redirect()->back()->with('success', __('Gudang berhasil ditambahkan.'));
    }

    /**
     * Delete a warehouse. Prevents deletion if products still use it.
     */
    public function destroyWarehouse($id)
    {
        $userId = auth()->id();
        $warehouse = InventoryWarehouse::where('user_id', $userId)->findOrFail($id);

        // Check if any products still reference this warehouse name
        $productCount = InventoryProduct::where('user_id', $userId)
            ->where('warehouse_location', $warehouse->name)
            ->count();

        if ($productCount > 0) {
            return redirect()->back()->withErrors([
                'warehouse' => __('Tidak bisa menghapus gudang ini karena masih ada :count produk di dalamnya. Pindahkan produk terlebih dahulu.', ['count' => $productCount])
            ]);
        }

        $warehouse->delete();

        return redirect()->back()->with('success', __('Gudang berhasil dihapus.'));
    }

    // --- 6 NEW FEATURES IMPLEMENTATION ---

    public function bulkDestroyProducts(Request $request)
    {
        $ids = $request->input('ids', []);
        if (!empty($ids)) {
            InventoryProduct::where('user_id', auth()->id())->whereIn('id', $ids)->delete();
        }
        return back()->with('success', 'Produk berhasil dihapus secara massal.');
    }

    public function exportProductsExcel(Request $request)
    {
        $products = InventoryProduct::with('category')->where('user_id', auth()->id())->get();
        
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. Set Header
        $headers = ['SKU', 'Nama Produk', 'Deskripsi', 'Kategori', 'Harga', 'Stok', 'Min Stok', 'Satuan'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        // 2. Insert Data
        $row = 2;
        foreach ($products as $product) {
            $sheet->setCellValue('A' . $row, $product->sku);
            $sheet->setCellValue('B' . $row, $product->name);
            $sheet->setCellValue('C' . $row, $product->description);
            $sheet->setCellValue('D' . $row, $product->category ? $product->category->name : '');
            $sheet->setCellValue('E' . $row, is_numeric($product->price) ? (float)$product->price : 0);
            $sheet->setCellValue('F' . $row, is_numeric($product->stock) ? (int)$product->stock : 0);
            $sheet->setCellValue('G' . $row, is_numeric($product->min_stock) ? (int)$product->min_stock : 0);
            $sheet->setCellValue('H' . $row, $product->unit);
            $row++;
        }

        // If no products, still apply style to row 1
        $highestRow = $row > 2 ? $row - 1 : 1;
        $highestCol = 'H';

        // 3. Styling
        // Header Style (Green bg, White text, Bold, Center)
        $headerStyleArray = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'color' => ['argb' => 'FF00B050'], // Excel standard green
            ],
        ];
        $sheet->getStyle('A1:' . $highestCol . '1')->applyFromArray($headerStyleArray);

        if ($highestRow > 1) {
            // All Borders
            $styleArray = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000'],
                    ],
                ],
            ];
            $sheet->getStyle('A1:' . $highestCol . $highestRow)->applyFromArray($styleArray);

            // Formatting 'Harga' Column (Rp Accounting Format)
            $currencyFormat = '_-"Rp "* #,##0_-;\-"Rp "* #,##0_-;_-"Rp "* "-"_-;_-@_-';
            $sheet->getStyle('E2:E' . $highestRow)->getNumberFormat()->setFormatCode($currencyFormat);
        }

        // Auto-size columns
        foreach (range('A', $highestCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // 4. Output Download
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        $fileName = 'Export_Produk_' . date('Ymd_His') . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    public function downloadTemplateExcel()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // 1. Set Header
        $headers = ['SKU', 'Nama Produk', 'Deskripsi', 'Kategori', 'Harga', 'Stok', 'Min Stok', 'Satuan'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        // 2. Data from the user's screenshot
        $data = [
            ['FOOD-001', 'Nasi Goreng Spesial', 'Nasi goreng dengan telur mata sapi dan sate ayam.', 'Makanan', 35000, 98, 0, 'pcs'],
            ['FOOD-002', 'Sate Ayam Madura', '10 tusuk sate ayam dengan bumbu kacang kental.', 'Makanan', 25000, 100, 0, 'pcs'],
            ['BEV-001', 'Es Teh Manis', 'Es teh manis segar pelepas dahaga.', 'Minuman', 8000, 198, 0, 'pcs'],
            ['BEV-002', 'Es Kopi Susu Gula Aren', 'Es kopi susu kekinian dengan gula aren asli.', 'Minuman', 18000, 149, 0, 'pcs'],
            ['FOOD-003', 'Rendang Daging Asli', 'Rendang daging sapi empuk dengan bumbu kelapa kaya rempah.', 'Makanan', 45000, 47, 0, 'pcs'],
            ['FOOD-004', 'Mie Goreng Jawa', 'Mie goreng bumbu Jawa dengan suwiran ayam dan sayuran segar.', 'Makanan', 25000, 74, 0, 'pcs'],
            ['FOOD-005', 'Gado-Gado Spesial', 'Salad sayur rebus khas Indonesia dengan saus kacang legit dan kerupuk.', 'Makanan', 20000, 50, 0, 'pcs'],
            ['BEV-003', 'Jus Alpukat Coklat', 'Jus alpukat kental segar dengan lumuran kental manis coklat.', 'Minuman', 15000, 91, 0, 'pcs'],
            ['BEV-004', 'Es Campur Segar', 'Es serut dengan aneka buah, cincau, kolang-kaling dan sirup manis.', 'Minuman', 18000, 73, 0, 'pcs'],
            ['BEV-005', 'Wedang Jahe Hangat', 'Minuman jahe hangat tradisional yang menyehatkan dan melegakan tenggorokan.', 'Minuman', 12000, 95, 0, 'pcs']
        ];

        $row = 2;
        foreach ($data as $item) {
            $col = 'A';
            foreach ($item as $val) {
                $sheet->setCellValue($col . $row, $val);
                $col++;
            }
            $row++;
        }

        $highestRow = $sheet->getHighestRow();
        $highestCol = $sheet->getHighestColumn();

        // 3. Styling
        // Header Style (Green bg, White text, Bold, Center)
        $headerStyleArray = [
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'color' => ['argb' => 'FF00B050'], // Excel standard green
            ],
        ];
        $sheet->getStyle('A1:' . $highestCol . '1')->applyFromArray($headerStyleArray);

        // All Borders
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
        ];
        $sheet->getStyle('A1:' . $highestCol . $highestRow)->applyFromArray($styleArray);

        // Formatting 'Harga' Column (Rp Accounting Format)
        // Rp 35.000 format
        $currencyFormat = '_-"Rp "* #,##0_-;\-"Rp "* #,##0_-;_-"Rp "* "-"_-;_-@_-';
        $sheet->getStyle('E2:E' . $highestRow)->getNumberFormat()->setFormatCode($currencyFormat);

        // Auto-size columns
        foreach (range('A', $highestCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // 4. Output Download
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        $fileName = 'Template_Import_Produk.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    public function importProductsExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        $collection = (new \Rap2hpoutre\FastExcel\FastExcel)->import($request->file('file'));
        
        foreach ($collection as $row) {
            $sku = isset($row['SKU']) && $row['SKU'] !== '' ? $row['SKU'] : 'PROD-'.time().rand(10,99);
            $name = $row['Nama Produk'] ?? null;
            if (empty($name)) continue;

            $price = isset($row['Harga']) && is_numeric($row['Harga']) ? (float)$row['Harga'] : 0;
            $stock = isset($row['Stok']) && is_numeric($row['Stok']) ? (int)$row['Stok'] : 0;
            $minStock = isset($row['Min Stok']) && is_numeric($row['Min Stok']) ? (int)$row['Min Stok'] : 5;
            
            $categoryId = null;
            if (!empty($row['Kategori'])) {
                $category = \Modules\Inventory\Models\InventoryCategory::firstOrCreate([
                    'user_id' => auth()->id(),
                    'name' => $row['Kategori']
                ]);
                $categoryId = $category->id;
            }

            InventoryProduct::updateOrCreate(
                ['user_id' => auth()->id(), 'sku' => $sku],
                [
                    'name' => $name,
                    'description' => $row['Deskripsi'] ?? '',
                    'price' => $price,
                    'stock' => $stock,
                    'min_stock' => $minStock,
                    'unit' => $row['Satuan'] ?? 'pcs',
                    'category_id' => $categoryId
                ]
            );
        }

        return back()->with('success', 'Produk berhasil diimpor dari Excel.');
    }

    public function productStockHistory($id)
    {
        $product = InventoryProduct::where('user_id', auth()->id())->findOrFail($id);
        
        $history = InventoryTransaction::with('user')
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->orderBy('created_at', 'asc')
            ->get();
            
        $runningBalance = 0;
        $historyWithBalance = $history->map(function($trx) use (&$runningBalance) {
            if ($trx->type === 'in') {
                $runningBalance += $trx->quantity;
            } elseif ($trx->type === 'out') {
                $runningBalance -= $trx->quantity;
            } elseif ($trx->type === 'adjustment') {
                $runningBalance += $trx->quantity; // quantity here is difference
            }
            $trx->running_balance = $runningBalance;
            return $trx;
        });

        // Reverse to show newest first
        $historyWithBalance = $historyWithBalance->reverse()->values();
            
        return response()->json([
            'product' => $product,
            'history' => $historyWithBalance
        ]);
    }

    public function printBarcode(Request $request, $id)
    {
        $product = InventoryProduct::where('user_id', auth()->id())->findOrFail($id);
        $qty = $request->get('qty', 1);
        if ($qty > 500) $qty = 500; // max limit

        return view('inventory::print-barcode', compact('product', 'qty'));
    }

    private function syncSupplierToCrm(InventorySupplier $supplier)
    {
        $phone = $supplier->pic_phone ?: $supplier->phone;
        if (empty($phone)) {
            return;
        }

        // Initialize CRM Contact tables
        Contact::init();

        $name = $supplier->contact_person;
        if (empty($name)) {
            $name = $supplier->name;
        }
        
        $sapaan = $supplier->salutation ?? '';

        // Clean phone number (basic formatting to ensure standard CRM mapping)
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (substr($cleanPhone, 0, 1) === '0') {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }

        $contactModel = new Contact();
        $contact = $contactModel->where('phone', $cleanPhone)->first();
        
        $data = [
            'name' => $name,
            'sapaan' => $sapaan,
            'email' => $supplier->email,
            'alamat' => $supplier->address,
            'provinsi' => $supplier->province_id,
            'kabupaten' => $supplier->city_id,
            'kecamatan' => $supplier->district_id,
            'category' => 'Supplier',
        ];
        
        if ($contact) {
            $existingTags = $contact->tags ? explode(',', $contact->tags) : [];
            $existingTags = array_map('trim', $existingTags);
            if (!in_array('Supplier', $existingTags)) $existingTags[] = 'Supplier';
            if (!in_array('Inventory', $existingTags)) $existingTags[] = 'Inventory';
            
            $data['tags'] = implode(', ', array_filter($existingTags));
            $contact->update($data);
        } else {
            $data['phone'] = $cleanPhone;
            $data['tags'] = 'Supplier, Inventory';
            $contactModel->create($data);
        }
    }

    private function seedDefaultCategoriesIfNeeded($user)
    {
        $count = InventoryCategory::where('user_id', $user->id)->count();
        if ($count === 0) {
            $industryId = $user->industry_category_id;
            $defaults = [];
            
            if ($industryId == 2) { // F&B
                $defaults = ['Bahan Baku Utama', 'Bumbu & Pelengkap', 'Minuman', 'Kemasan'];
            } elseif ($industryId == 4) { // Klinik / Apotek
                $defaults = ['Obat Bebas', 'Obat Resep', 'Alat Medis'];
            } elseif ($industryId == 7) { // Otomotif / Bengkel
                $defaults = ['Suku Cadang', 'Oli & Cairan', 'Aksesoris'];
            } elseif ($industryId == 3 || $industryId == 8 || $industryId == 6) { // Jasa / Pendidikan / Salon / Hotel
                $defaults = ['Buku & Modul', 'Alat Tulis', 'Perlengkapan Layanan', 'Konsumabel'];
            } else { // Retail / Dagang Umum
                $defaults = ['Barang Dagangan', 'Perlengkapan Toko'];
            }

            foreach ($defaults as $name) {
                InventoryCategory::create([
                    'user_id' => $user->id,
                    'name' => $name
                ]);
            }
        }
    }
}
