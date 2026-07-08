<?php

namespace Modules\AiDataSource\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Modules\AiDataSource\Models\AiDataSource;
use PhpOffice\PhpSpreadsheet\IOFactory;

class AiDataSourceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role_id == 1) {
            // Admin sees all
            $dataSources = AiDataSource::with('user')->latest()->get();
        } else {
            // Only allow users with lp=1 or active members
            $isActive = $user->exp_date ? \Carbon\Carbon::parse($user->exp_date)->isFuture() : false;
            if (!$isActive && $user->lp != 1) {
                return redirect()->route('dashboard');
            }
            // User sees only their own
            $dataSources = AiDataSource::where('user_id', $user->id)->latest()->get();
        }

        return Inertia::render('AiDataSource::Index', [
            'dataSources' => ['data' => $dataSources],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('AiDataSource::Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'business_context' => 'nullable|string',
            'source_type' => 'nullable|string|in:file,google_sheet,inventory',
            'data_file' => 'nullable|file|mimes:xlsx,xls,csv|max:10240',
            'google_sheet_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $filePath = null;
        $promptAdditional = null;

        // Handle File Upload
        if ($request->hasFile('data_file')) {
            $file = $request->file('data_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('ai-data-sources', $fileName, 'public');
            $promptAdditional = $this->parseExcelFile($filePath);
        } 
        // Handle Google Sheet
        elseif ($request->filled('google_sheet_url')) {
            $promptAdditional = $this->parseGoogleSheet($request->google_sheet_url);
        }

        AiDataSource::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'ai_model' => 'gpt-4o-mini',
            'business_context' => $validated['business_context'] ?? null,
            'source_type' => $validated['source_type'] ?? 'file',
            'file_path' => $filePath,
            'google_sheet_url' => $validated['google_sheet_url'] ?? null,
            'prompt_additional' => $promptAdditional,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('aidatasource.index')->with('success', 'AI Data Source berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $dataSource = AiDataSource::findOrFail($id);
        
        // Check permission
        if (Auth::user()->role_id != 1 && $dataSource->user_id != Auth::id()) {
            abort(403);
        }

        return Inertia::render('AiDataSource::Edit', [
            'dataSource' => $dataSource,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $dataSource = AiDataSource::findOrFail($id);
        
        // Check permission
        if (Auth::user()->role_id != 1 && $dataSource->user_id != Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'business_context' => 'nullable|string',
            'data_file' => 'nullable|file|mimes:xlsx,xls,csv|max:10240',
            'google_sheet_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $updateData = [
            'title' => $validated['title'],
            'business_context' => $validated['business_context'] ?? $dataSource->business_context,
            'google_sheet_url' => $validated['google_sheet_url'] ?? $dataSource->google_sheet_url,
            'is_active' => $validated['is_active'] ?? $dataSource->is_active,
        ];

        // Handle new file upload
        if ($request->hasFile('data_file')) {
            if ($dataSource->file_path && Storage::disk('public')->exists($dataSource->file_path)) {
                Storage::disk('public')->delete($dataSource->file_path);
            }

            $file = $request->file('data_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('ai-data-sources', $fileName, 'public');

            $updateData['file_path'] = $filePath;
            $updateData['google_sheet_url'] = null; // Clear URL if file uploaded
            $updateData['prompt_additional'] = $this->parseExcelFile($filePath);
        } 
        // Handle Google Sheet URL update
        elseif ($request->filled('google_sheet_url')) {
            // Delete old file if switching to GSheet
            if ($dataSource->file_path && Storage::disk('public')->exists($dataSource->file_path)) {
                Storage::disk('public')->delete($dataSource->file_path);
                $updateData['file_path'] = null;
            }
            $updateData['prompt_additional'] = $this->parseGoogleSheet($request->google_sheet_url);
        }

        $dataSource->update($updateData);

        return redirect()->route('aidatasource.index')
            ->with('success', 'AI Data Source berhasil diperbarui');
    }

    private function parseExcelFile($filePath)
    {
        try {
            $fullPath = storage_path('app/public/' . $filePath);
            $spreadsheet = IOFactory::load($fullPath);
            $sheet = $spreadsheet->getActiveSheet();
            
            $data = [];
            foreach ($sheet->getRowIterator() as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false);
                $rowData = [];
                foreach ($cellIterator as $cell) {
                    $rowData[] = $cell->getValue();
                }
                $data[] = implode(' | ', $rowData);
            }
            
            return "Data Produk:\n" . implode("\n", $data);
        } catch (\Exception $e) {
            return null;
        }
    }

    private function parseGoogleSheet($url)
    {
        try {
            // Convert to export URL
            if (preg_match('/\/d\/(.*?)(\/|$)/', $url, $matches)) {
                $spreadsheetId = $matches[1];
                $exportUrl = "https://docs.google.com/spreadsheets/d/{$spreadsheetId}/export?format=csv";
                
                $csvData = file_get_contents($exportUrl);
                if ($csvData === false) return null;

                $lines = explode("\n", $csvData);
                $data = [];
                foreach ($lines as $line) {
                    $cells = str_getcsv($line);
                    $data[] = implode(' | ', $cells);
                }

                return "Data Produk (Google Sheets):\n" . implode("\n", $data);
            }
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Handle incoming sync from Inventory module
     */
    public function syncFromInventory(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
        ]);

        $dataSource = AiDataSource::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'source_type' => 'inventory'
            ],
            [
                'title' => $validated['title'],
                'ai_model' => 'gpt-4o-mini',
                'prompt_additional' => $validated['content'],
                'is_active' => true,
                'business_context' => "Data otomatis tersinkronisasi dari modul Inventory. Ini adalah katalog stok produk terbaru. Kamu HARUS menggunakan data harga dan stok dari sini setiap kali menjawab pelanggan yang menanyakan ketersediaan produk.",
                'last_synced_at' => now()
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Sync successful',
            'data' => $dataSource
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $dataSource = AiDataSource::findOrFail($id);
        
        // Check permission
        if (Auth::user()->role_id != 1 && $dataSource->user_id != Auth::id()) {
            abort(403);
        }

        // Delete file if exists
        if ($dataSource->file_path && Storage::disk('public')->exists($dataSource->file_path)) {
            Storage::disk('public')->delete($dataSource->file_path);
        }

        $dataSource->delete();

        return redirect()->route('aidatasource.index');
    }
}
