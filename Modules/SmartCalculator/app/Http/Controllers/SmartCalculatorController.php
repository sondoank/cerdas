<?php

namespace Modules\SmartCalculator\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Modules\SmartCalculator\Models\HppProject;
use Modules\SmartCalculator\Models\HppCost;
use App\Models\IndustryCategory;
use App\Helpers\Gemini;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SmartCalculatorController extends Controller
{
    public function index()
    {
        $projects = HppProject::with('industryCategory')
            ->where('user_id', Auth::id())
            ->orderBy('id', 'desc')
            ->get();

        return Inertia::render('SmartCalculator::Index', [
            'projects' => $projects
        ]);
    }

    public function create()
    {
        $categories = IndustryCategory::all();
        
        return Inertia::render('SmartCalculator::Form', [
            'project' => null,
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'industry_category_id' => 'nullable|exists:industry_categories,id',
            'ai_prompt' => 'nullable|string',
            'target_production' => 'required|integer|min:1',
            'target_margin_percent' => 'required|numeric|min:0',
            'competitor_price' => 'nullable|numeric|min:0',
            'result_total_variable' => 'required|numeric',
            'result_total_fixed' => 'required|numeric',
            'result_hpp' => 'required|numeric',
            'costs' => 'array',
        ]);

        DB::beginTransaction();
        try {
            $project = HppProject::create([
                'user_id' => Auth::id(),
                'name' => $validated['name'],
                'industry_category_id' => $validated['industry_category_id'],
                'ai_prompt' => $validated['ai_prompt'] ?? null,
                'target_production' => $validated['target_production'],
                'target_margin_percent' => $validated['target_margin_percent'],
                'competitor_price' => $validated['competitor_price'] ?? null,
                'result_total_variable' => $validated['result_total_variable'],
                'result_total_fixed' => $validated['result_total_fixed'],
                'result_hpp' => $validated['result_hpp'],
            ]);

            if (!empty($validated['costs'])) {
                foreach ($validated['costs'] as $cost) {
                    $project->costs()->create([
                        'cost_type' => $cost['cost_type'],
                        'name' => $cost['name'],
                        'unit' => $cost['unit'] ?? null,
                        'price' => $cost['price'],
                        'usage_per_product' => $cost['usage_per_product'] ?? null,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('smart-calculator.index')->with('success', 'Kalkulasi HPP berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $project = HppProject::with('costs')->where('user_id', Auth::id())->findOrFail($id);
        $categories = IndustryCategory::all();

        return Inertia::render('SmartCalculator::Form', [
            'project' => $project,
            'categories' => $categories
        ]);
    }

    public function update(Request $request, $id)
    {
        $project = HppProject::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'industry_category_id' => 'nullable|exists:industry_categories,id',
            'ai_prompt' => 'nullable|string',
            'target_production' => 'required|integer|min:1',
            'target_margin_percent' => 'required|numeric|min:0',
            'competitor_price' => 'nullable|numeric|min:0',
            'result_total_variable' => 'required|numeric',
            'result_total_fixed' => 'required|numeric',
            'result_hpp' => 'required|numeric',
            'costs' => 'array',
        ]);

        DB::beginTransaction();
        try {
            $project->update([
                'name' => $validated['name'],
                'industry_category_id' => $validated['industry_category_id'],
                'ai_prompt' => $validated['ai_prompt'] ?? null,
                'target_production' => $validated['target_production'],
                'target_margin_percent' => $validated['target_margin_percent'],
                'competitor_price' => $validated['competitor_price'] ?? null,
                'result_total_variable' => $validated['result_total_variable'],
                'result_total_fixed' => $validated['result_total_fixed'],
                'result_hpp' => $validated['result_hpp'],
            ]);

            // Sync costs
            $project->costs()->delete();
            if (!empty($validated['costs'])) {
                foreach ($validated['costs'] as $cost) {
                    $project->costs()->create([
                        'cost_type' => $cost['cost_type'],
                        'name' => $cost['name'],
                        'unit' => $cost['unit'] ?? null,
                        'price' => $cost['price'],
                        'usage_per_product' => $cost['usage_per_product'] ?? null,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('smart-calculator.index')->with('success', 'Kalkulasi HPP berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $project = HppProject::where('user_id', Auth::id())->findOrFail($id);
        $project->delete();

        return redirect()->route('smart-calculator.index')->with('success', 'Kalkulasi berhasil dihapus.');
    }

    public function duplicate($id)
    {
        DB::beginTransaction();
        try {
            $original = HppProject::with('costs')->where('user_id', Auth::id())->findOrFail($id);
            
            $newProject = $original->replicate();
            $newProject->name = $original->name . ' (Copy)';
            $newProject->save();

            foreach ($original->costs as $cost) {
                $newCost = $cost->replicate();
                $newCost->hpp_project_id = $newProject->id;
                $newCost->save();
            }

            DB::commit();
            return redirect()->route('smart-calculator.index')->with('success', __('Berhasil menduplikat kalkulasi.'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function generateAiTemplate(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string',
            'category_name' => 'nullable|string'
        ]);

        $prompt = "Buatkan template perhitungan Harga Pokok Produksi (HPP) untuk bisnis/produk berikut: " . $request->prompt;
        if ($request->category_name) {
            $prompt .= "\nKategori Bisnis: " . $request->category_name;
        }

        $prompt .= "\nBerikan respons DALAM FORMAT JSON SAJA (tanpa markdown ```json ... ```). Formatnya harus seperti ini:
        {
            \"variable_costs\": [
                {\"name\": \"Nama Bahan\", \"unit\": \"Kg\", \"price\": 10000, \"usage_per_product\": 0.2}
            ],
            \"fixed_costs\": [
                {\"name\": \"Sewa/Gaji/Listrik\", \"price\": 500000}
            ],
            \"insight\": \"Berikan sedikit insight/saran mengenai standar biaya atau margin untuk bisnis ini.\"
        }
        Tolong berikan harga perkiraan (price) yang masuk akal di Indonesia saat ini dalam Rupiah.";

        try {
            $aiResponse = Gemini::generateContent(
                auth()->id(), 
                "Anda adalah asisten cerdas pembuat template Harga Pokok Produksi (HPP).", 
                $prompt
            );
            $response = $aiResponse['choices'][0]['message']['content'] ?? '';
            
            // Clean markdown if AI still adds it
            $response = str_replace('```json', '', $response);
            $response = str_replace('```', '', $response);
            
            \Illuminate\Support\Facades\Log::info("Gemini Raw Response: " . $response);
            
            $json = json_decode(trim($response), true);

            if (!$json) {
                return response()->json(['error' => 'Gagal memproses respon AI (Format tidak valid).'], 500);
            }

            return response()->json($json);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal menghubungi AI: ' . $e->getMessage()], 500);
        }
    }
}

