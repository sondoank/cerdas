<?php

namespace Modules\Asset\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\Asset\app\Models\CompanyAsset;
use Modules\Asset\app\Models\AssetMaintenanceLog;
use Modules\Asset\app\Models\AssetAssignmentLog;
use Modules\Asset\app\Models\AssetSetting;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Helpers\Gemini;
use Rap2hpoutre\FastExcel\FastExcel;
use Barryvdh\DomPDF\Facade\Pdf;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'dashboard');
        
        $assets = CompanyAsset::where('user_id', auth()->id())
            ->with(['maintenanceLogs', 'assignmentLogs'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalActive = $assets->count();
        $needsMaintenance = $assets->whereIn('condition', ['Perlu Perawatan', 'Perlu Perbaikan', 'Rusak'])->count();
        $goodCondition = $assets->where('condition', 'Baik')->count();
        
        $totalDepreciation = 0;
        foreach ($assets as $asset) {
            $totalDepreciation += ($asset->purchase_price - $asset->current_value);
        }
        
        $allMaintenanceLogs = AssetMaintenanceLog::whereHas('asset', function ($query) {
            $query->where('user_id', auth()->id());
        })->with('asset')->orderBy('maintenance_date', 'desc')->get();

        $allAssignmentLogs = AssetAssignmentLog::whereHas('asset', function ($query) {
            $query->where('user_id', auth()->id());
        })->with('asset')->orderBy('date_assigned', 'desc')->get();

        $employees = \DB::table('attendance_employees')
                        ->where('user_id', auth()->id())
                        ->select('name', 'department_or_class', 'position')
                        ->get();

        $assetSettings = AssetSetting::where('user_id', auth()->id())->first();

        return Inertia::render('Asset::Index', [
            'assets' => $assets,
            'employees' => $employees,
            'assetSettings' => $assetSettings,
            'tab' => $tab,
            'allMaintenanceLogs' => $allMaintenanceLogs,
            'allAssignmentLogs' => $allAssignmentLogs,
            'stats' => [
                'totalActive' => $totalActive,
                'needsMaintenance' => $needsMaintenance,
                'goodCondition' => $goodCondition,
                'totalDepreciation' => $totalDepreciation
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'category' => 'required|string',
            'condition' => 'required|string',
            'purchase_date' => 'required|date',
            'purchase_price' => 'required|numeric|min:0',
            'estimated_life_months' => 'required|integer|min:1',
            'salvage_value' => 'required|numeric|min:0',
            'warranty_months' => 'nullable|integer|min:0',
            'assigned_to' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'receipt' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048',
            'qty' => 'nullable|integer|min:1',
            'status' => 'nullable|string'
        ]);

        $qty = $validated['qty'] ?? 1;
        unset($validated['qty']);

        $validated['user_id'] = auth()->id();

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('assets/photos', 'public');
        }
        if ($request->hasFile('receipt')) {
            $validated['receipt_path'] = $request->file('receipt')->store('assets/receipts', 'public');
        }

        for ($i = 0; $i < $qty; $i++) {
            $assetData = $validated;
            $assetData['asset_code'] = 'AST-' . strtoupper(Str::random(6));
            CompanyAsset::create($assetData);
        }

        return redirect()->back()->with('success', $qty > 1 ? $qty . ' ' . __('Aset berhasil didaftarkan.') : __('Aset berhasil didaftarkan.'));
    }

    public function show($id)
    {
        $asset = CompanyAsset::where('user_id', auth()->id())->with(['maintenanceLogs', 'assignmentLogs'])->findOrFail($id);
        
        $employees = \DB::table('attendance_employees')
                        ->where('user_id', auth()->id())
                        ->select('name', 'department_or_class', 'position')
                        ->get();

        return Inertia::render('Asset::Show', [
            'asset' => $asset,
            'employees' => $employees
        ]);
    }

    public function update(Request $request, $id)
    {
        $asset = CompanyAsset::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'category' => 'required|string',
            'condition' => 'required|string',
            'purchase_date' => 'required|date',
            'purchase_price' => 'required|numeric|min:0',
            'estimated_life_months' => 'required|integer|min:1',
            'salvage_value' => 'required|numeric|min:0',
            'warranty_months' => 'nullable|integer|min:0',
            'assigned_to' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'receipt' => 'nullable|mimes:jpeg,png,jpg,pdf|max:2048',
            'status' => 'nullable|string'
        ]);

        if ($request->hasFile('photo')) {
            if ($asset->photo_path) Storage::disk('public')->delete($asset->photo_path);
            $validated['photo_path'] = $request->file('photo')->store('assets/photos', 'public');
        }
        if ($request->hasFile('receipt')) {
            if ($asset->receipt_path) Storage::disk('public')->delete($asset->receipt_path);
            $validated['receipt_path'] = $request->file('receipt')->store('assets/receipts', 'public');
        }

        $asset->update($validated);

        return redirect()->back()->with('success', __('Aset berhasil diperbarui.'));
    }

    public function destroy($id)
    {
        $asset = CompanyAsset::where('user_id', auth()->id())->findOrFail($id);
        if ($asset->photo_path) Storage::disk('public')->delete($asset->photo_path);
        if ($asset->receipt_path) Storage::disk('public')->delete($asset->receipt_path);
        $asset->delete();

        return redirect()->route('asset.index')->with('success', __('Aset berhasil dihapus.'));
    }

    // --- Sub Entities ---

    public function storeMaintenance(Request $request, $id)
    {
        $asset = CompanyAsset::where('user_id', auth()->id())->findOrFail($id);
        $validated = $request->validate([
            'maintenance_date' => 'required|date',
            'description' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        $asset->maintenanceLogs()->create($validated);

        // Update condition if needed
        if ($request->has('update_condition')) {
            $asset->update(['condition' => $request->update_condition]);
        }

        return redirect()->back()->with('success', __('Riwayat servis berhasil ditambahkan.'));
    }

    public function storeAssignment(Request $request, $id)
    {
        $asset = CompanyAsset::where('user_id', auth()->id())->findOrFail($id);
        $validated = $request->validate([
            'assigned_to' => 'required|string|max:255',
            'date_assigned' => 'required|date',
            'date_returned' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);

        // Auto return previous active assignment if any
        $activeAssignment = $asset->assignmentLogs()->whereNull('date_returned')->first();
        if ($activeAssignment && !$validated['date_returned']) {
            $activeAssignment->update(['date_returned' => now()]);
        }

        $asset->assignmentLogs()->create($validated);
        $asset->update(['assigned_to' => $validated['assigned_to']]);

        return redirect()->back()->with('success', __('Riwayat penyerahan berhasil dicatat.'));
    }

    // --- Exports ---

    public function exportExcel()
    {
        $assets = CompanyAsset::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
        return (new FastExcel($assets))->download('Data_Aset_'.date('Ymd').'.xlsx', function ($asset) {
            return [
                'Kode Aset' => $asset->asset_code,
                'Nama' => $asset->name,
                'Kategori' => $asset->category,
                'Kondisi' => $asset->condition,
                'Tanggal Beli' => $asset->purchase_date,
                'Harga Beli' => $asset->purchase_price,
                'Nilai Sisa (Residu)' => $asset->salvage_value,
                'Umur Ekonomis (Bulan)' => $asset->estimated_life_months,
                'Penyusutan per Bulan' => $asset->monthly_depreciation,
                'Nilai Buku Saat Ini' => $asset->current_value,
                'Penanggung Jawab' => $asset->assigned_to,
            ];
        });
    }

    public function exportPdf()
    {
        $assets = CompanyAsset::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
        
        $pdf = Pdf::loadView('asset::exports.pdf', compact('assets'));
        return $pdf->download('Laporan_Aset_'.date('Ymd').'.pdf');
    }

    public function auditPage()
    {
        return Inertia::render('Asset::Audit');
    }

    public function auditAsset(Request $request)
    {
        $request->validate([
            'asset_code' => 'required|string',
            'status' => 'required|string'
        ]);

        $asset = CompanyAsset::where('user_id', auth()->id())->where('asset_code', $request->asset_code)->first();

        if (!$asset) {
            return response()->json(['success' => false, 'message' => 'Aset tidak ditemukan!'], 404);
        }

        $asset->update([
            'last_audited_at' => now(),
            'audit_status' => $request->status,
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Aset '.$asset->name.' berhasil diaudit!',
            'asset' => $asset
        ]);
    }

    public function printLabel(Request $request)
    {
        $query = CompanyAsset::where('user_id', auth()->id())->orderBy('created_at', 'desc');
        
        if ($request->has('ids') && !empty($request->ids)) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        $assets = $query->get();
        return Inertia::render('Asset::PrintLabel', [
            'assets' => $assets
        ]);
    }

    public function getLabels(Request $request)
    {
        $query = CompanyAsset::where('user_id', auth()->id())->orderBy('created_at', 'desc');
        
        if ($request->has('ids') && !empty($request->ids)) {
            $ids = explode(',', $request->ids);
            $query->whereIn('id', $ids);
        }

        return response()->json($query->get());
    }

    public function predictSalvageValue(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'category' => 'required|string',
            'purchase_price' => 'required|numeric',
            'estimated_life_months' => 'required|integer'
        ]);

        $userId = auth()->id() ?? 1;
        $cost = 100; // Nominal potongan saldo dalam Rupiah (contoh: Rp 100)

        // Cek saldo sebelum memanggil AI agar tidak membuang kuota API jika saldo kurang
        $user = \App\Models\User::find($userId);
        if ($user && $user->credit_balance < $cost) {
            $formattedCost = number_format($cost, 0, ',', '.');
            return response()->json(['error' => "Saldo Anda tidak mencukupi. Dibutuhkan Rp $formattedCost untuk menggunakan fitur prediksi AI ini."], 402);
        }

        $prompt = "Anda adalah Asisten Penilai Aset. Tolong berikan prediksi Nilai Sisa (Salvage Value / Residu) untuk aset berikut ini di Indonesia:
Nama Aset: " . $request->name . "
Kategori: " . $request->category . "
Harga Beli: Rp " . number_format($request->purchase_price, 0, ',', '.') . "
Perkiraan Masa Pakai: " . $request->estimated_life_months . " bulan

Berikan respons DALAM FORMAT JSON SAJA (tanpa markdown ```json ... ```). Formatnya harus seperti ini:
{
    \"predicted_value\": 1500000,
    \"reason\": \"Berikan penjelasan logis singkat (1-2 kalimat) mengapa nilainya turun menjadi sekian, berdasarkan standar depresiasi atau harga pasar bekas barang tersebut.\"
}
Pastikan `predicted_value` adalah angka murni (integer).";

        try {
            $aiResponse = Gemini::generateContent(
                $userId, 
                "Anda adalah Asisten Penilai Aset profesional.", 
                $prompt
            );
            
            $response = $aiResponse['choices'][0]['message']['content'] ?? '';
            $response = str_replace(['```json', '```'], '', $response);
            
            \Illuminate\Support\Facades\Log::info("Gemini Residu Prediction: " . $response);
            
            $json = json_decode(trim($response), true);

            if (!$json || !isset($json['predicted_value'])) {
                return response()->json(['error' => 'Gagal memproses respon AI.'], 500);
            }

            // Potong saldo setelah berhasil mendapatkan jawaban
            if ($user) {
                \App\Models\AiTransaction::logAndDeduct($userId, 'Prediksi Nilai Residu', $cost, 'Aset: ' . $request->name);
            }

            return response()->json($json);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal memproses: ' . $e->getMessage()], 500);
        }
    }

    public function scanReceipt(Request $request)
    {
        $request->validate([
            'receipt' => 'required|image|max:4096'
        ]);

        $userId = auth()->id() ?? 1;
        $cost = 150; // Cost for Vision API

        $user = \App\Models\User::find($userId);
        if ($user && $user->credit_balance < $cost) {
            $formattedCost = number_format($cost, 0, ',', '.');
            return response()->json(['error' => "Saldo tidak cukup. Dibutuhkan Rp $formattedCost untuk fitur Auto-Fill."], 402);
        }

        try {
            $path = $request->file('receipt')->store('temp', 'public');
            $fullPath = storage_path('app/public/' . $path);
            
            $prompt = "Anda adalah sistem OCR canggih khusus aset perusahaan. Analisa nota/faktur pembelian ini. Ekstrak data berikut dan balas HANYA dalam format JSON (tanpa markdown).
Format:
{
  \"name\": \"Nama barang/aset yang dibeli\",
  \"purchase_price\": 10000000,
  \"purchase_date\": \"YYYY-MM-DD\",
  \"category\": \"IT & Elektronik\",
  \"warranty_months\": 12,
  \"sn\": \"nomor seri/IMEI jika ada\"
}
Catatan: Harga berupa angka murni (integer). Kategori pilih salah satu: IT & Elektronik, Kendaraan, Mesin Produksi, Furnitur & Inventaris, Properti & Tanah, atau Lainnya. Jika tidak ada di nota, beri nilai null.";

            $responseStr = \App\Helpers\GeminiHelper::promptVision($prompt, $fullPath);
            \Illuminate\Support\Facades\Storage::disk('public')->delete($path); // cleanup

            $responseStr = str_replace(['```json', '```'], '', $responseStr);
            $json = json_decode(trim($responseStr), true);

            if (!$json) {
                return response()->json(['error' => 'Gagal membaca isi nota.'], 500);
            }

            if ($user) {
                \App\Models\AiTransaction::logAndDeduct($userId, 'Auto-Fill Aset', $cost, 'Scan Nota');
            }

            return response()->json($json);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function predictMarketValue(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'purchase_price' => 'required|numeric',
            'purchase_date' => 'required|date',
            'condition' => 'required|string',
            'category' => 'required|string'
        ]);

        $userId = auth()->id() ?? 1;
        $cost = 100;

        $user = \App\Models\User::find($userId);
        if ($user && $user->credit_balance < $cost) {
            return response()->json(['error' => 'Saldo tidak cukup.'], 402);
        }

        $ageMonths = \Carbon\Carbon::parse($request->purchase_date)->diffInMonths(now());

        $prompt = "Prediksi Harga Pasar Nyata untuk aset berikut:
Aset: {$request->name}
Kategori: {$request->category}
Harga Awal: Rp " . number_format($request->purchase_price, 0, ',', '.') . "
Umur: {$ageMonths} bulan
Kondisi Fisik: {$request->condition}

Berdasarkan harga pasar sekunder (bekas) saat ini di Indonesia, berikan estimasi. Balas DALAM FORMAT JSON SAJA:
{
    \"market_value\": 5000000,
    \"reason\": \"Alasan singkat (1-2 kalimat) mengapa harganya sekian berdasarkan depresiasi merk ini di pasaran.\"
}";

        try {
            $aiResponse = Gemini::generateContent($userId, "Anda adalah Asisten Penilai Aset/Barang Bekas.", $prompt);
            $response = $aiResponse['choices'][0]['message']['content'] ?? '';
            $response = str_replace(['```json', '```'], '', $response);
            $json = json_decode(trim($response), true);

            if (!$json) throw new \Exception("Invalid JSON");

            if ($user) {
                \App\Models\AiTransaction::logAndDeduct($userId, 'Prediksi Harga Pasar', $cost, 'Aset: ' . $request->name);
            }

            return response()->json($json);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function predictMaintenance(Request $request)
    {
        $request->validate([
            'id' => 'required|integer'
        ]);

        $asset = CompanyAsset::with('maintenanceLogs')->findOrFail($request->id);
        
        $userId = auth()->id() ?? 1;
        $cost = 150;

        $user = \App\Models\User::find($userId);
        if ($user && $user->credit_balance < $cost) {
            return response()->json(['error' => 'Saldo tidak cukup.'], 402);
        }

        $historyText = "Riwayat Servis:\n";
        if ($asset->maintenanceLogs->count() > 0) {
            foreach ($asset->maintenanceLogs->take(3) as $log) {
                $historyText .= "- {$log->maintenance_date}: {$log->description} (Rp {$log->cost})\n";
            }
        } else {
            $historyText .= "- Belum pernah servis\n";
        }

        $ageMonths = \Carbon\Carbon::parse($asset->purchase_date)->diffInMonths(now());

        $prompt = "Anda adalah AI Predictive Maintenance. Analisa aset ini:
Aset: {$asset->name} ({$asset->category})
Umur Pakai: {$ageMonths} bulan
Kondisi: {$asset->condition}
{$historyText}

Prediksikan:
1. Kapan bulan/tahun servis berikutnya disarankan? (estimasi dari riwayat/standar industri)
2. Komponen apa yang mungkin perlu diganti?
3. Estimasi biaya.

Balas HANYA DALAM JSON:
{
    \"next_date_formatted\": \"Agustus 2026\",
    \"recommendation\": \"Penjelasan singkat apa yang harus dicek/diganti\",
    \"estimated_cost\": 500000
}";

        try {
            $aiResponse = Gemini::generateContent($userId, "Anda Ahli Maintenance Aset.", $prompt);
            $response = $aiResponse['choices'][0]['message']['content'] ?? '';
            $response = str_replace(['```json', '```'], '', $response);
            $json = json_decode(trim($response), true);

            if (!$json) throw new \Exception("Invalid JSON");

            if ($user) {
                \App\Models\AiTransaction::logAndDeduct($userId, 'Predictive Maintenance', $cost, 'Aset: ' . $asset->name);
            }

            return response()->json($json);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'qr_security_level' => 'required|in:public,pin,auth',
            'qr_global_pin' => 'nullable|string',
        ]);

        AssetSetting::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'qr_security_level' => $request->qr_security_level,
                'qr_global_pin' => $request->qr_global_pin,
            ]
        );

        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }

    public function scanResult($id, Request $request)
    {
        $asset = CompanyAsset::with(['maintenanceLogs', 'assignmentLogs'])->findOrFail($id);
        $setting = AssetSetting::where('user_id', $asset->user_id)->first();
        
        $level = $setting ? $setting->qr_security_level : 'public';

        if ($level === 'auth') {
            if (!auth()->check()) {
                // Redirect to login if not authenticated
                return redirect()->route('login', ['redirect' => url()->current()]);
            }
        } elseif ($level === 'pin') {
            // Check if PIN is verified in session
            $sessionKey = 'asset_pin_verified_' . $asset->user_id;
            if (!$request->session()->get($sessionKey)) {
                return Inertia::render('Asset::ScanResult', [
                    'needs_pin' => true,
                    'asset_id' => $id,
                    'user_id' => $asset->user_id,
                ]);
            }
        }

        // Return full asset detail for mobile view
        return Inertia::render('Asset::ScanResult', [
            'needs_pin' => false,
            'asset' => $asset,
        ]);
    }

    public function verifyScanPin(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'pin' => 'required',
            'asset_id' => 'required',
        ]);

        $setting = AssetSetting::where('user_id', $request->user_id)->first();
        if ($setting && $setting->qr_global_pin === $request->pin) {
            $sessionKey = 'asset_pin_verified_' . $request->user_id;
            $request->session()->put($sessionKey, true);
            return redirect()->route('asset.scan.result', ['id' => $request->asset_id]);
        }

        return back()->withErrors(['pin' => 'PIN salah!']);
    }
}
