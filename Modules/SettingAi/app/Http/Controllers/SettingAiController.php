<?php

namespace Modules\SettingAi\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use Inertia\Inertia;
use Modules\SettingAi\Models\SettingAi;

class SettingAiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (Auth::user()->role_id == 1) {
            $settings = SettingAi::paginate(1000);
            return Inertia::render('SettingAi::Index', [
                'settings' => $settings,
            ]);
        } else {
            $settings = SettingAi::where('user_id', Auth::id())->paginate();
            // $setting = SettingAi::findOrFail($settings->id);
            return Inertia::render('SettingAi::Index', [
                'settings' => $settings,
            ]);
            // dd(Auth::id());
            // return Inertia::render('SettingAi::Edit', [
            //     'setting' => $setting,
            // ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all(); // Misalnya User adalah model yang menyimpan data user
        return Inertia::render('SettingAi::Create', [
            'users' => $users,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    // Menyimpan Setting AI yang baru dibuat
    public function store(Request $request)
    {
        // Validasi data yang diterima
        // $validated = $request->validate([
        //     'name' => 'required|string|max:255',
        //     'user_id' => 'required|integer',
        //     'device_id' => 'required|integer',
        //     'apikey' => 'required|string|max:255',
        //     'prompt_ai' => 'required|string',
        //     'model_ai' => 'required|string|in:Model 1,Model 2,Model 3',
        // ]);

        try {
            // Simpan data ke database
            // SettingAi::create([
            //     'name' => $validated['name'],
            //     'user_id' => $validated['user_id'],
            //     'device_id' => $validated['device_id'],
            //     'apikey' => $validated['apikey'],
            //     'prompt_ai' => $validated['prompt_ai'],
            //     'model_ai' => $validated['model_ai'],
            // ]);

            SettingAi::create([
                'title'         => $request->title,
                'user_id'       => Auth::user()->id, // 20.22 29'11'24 edit ini
                'prompt_ai'     => $request->prompt_ai,
            ]);

            // Redirect ke halaman index setting-ai dengan pesan sukses
            return redirect()->route('settingai.index')
                ->with('success', 'Setting AI berhasil disimpan');
        } catch (\Exception $e) {
            // Redirect ke halaman index setting-ai dengan pesan error
            return redirect()->route('settingai.index')
                ->with('error', 'Gagal menyimpan Setting AI. ' . $e->getMessage());
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('settingai::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Cari data berdasarkan ID
        $setting = SettingAi::findOrFail($id);

        return Inertia::render('SettingAi::Edit', [
            'setting' => $setting,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $setting = SettingAi::findOrFail($id);

        try {
            // Update data
            $setting->update([
                'title'      => $request->title,
                'prompt_ai' => $request->prompt_ai,
            ]);
            // delete all Redis 'chat_session_' $token . '_*'
            try {
                Redis::del('chat_session_*');
            } catch (\Exception $e) {
                // do nothing
            }


            // Redirect ke halaman index setting-ai dengan pesan sukses
            return redirect()->route('settingai.index')
                ->with('success', 'Setting AI berhasil diperbarui');
        } catch (\Exception $e) {
            // Redirect ke halaman index setting-ai dengan pesan error
            return redirect()->route('settingai.index')
                ->with('error', 'Gagal memperbarui Setting AI. ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Temukan data berdasarkan ID
        $settingAi = SettingAi::findOrFail($id);

        // Hapus data
        $settingAi->delete();

        // Kembalikan respons Inertia setelah penghapusan
        return redirect()->route('settingai.index');
    }

    /**
     * Optimize raw text into a professional AI Prompt
     */
    public function optimize(Request $request)
    {
        $rawText = $request->raw_text;
        if (empty($rawText)) {
            return response()->json(['error' => 'Teks referensi tidak boleh kosong.'], 400);
        }

        $apiKey = env('OPENAI_API_KEY');
        if (!$apiKey) {
            return response()->json(['error' => 'API Key tidak dikonfigurasi.'], 500);
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "Anda adalah pakar pembuat Prompt AI. Tugas Anda adalah merapikan catatan kasar/berantakan dari user mengenai bisnis mereka menjadi sebuah 'Prompt AI' yang terstruktur, hemat token, namun tetap informatif dan memiliki kepribadian (tone) yang ramah (human-like). Gunakan format poin-poin. Sertakan bagian: IDENTITAS & TONE, TENTANG PRODUK, LOGIK KHUSUS, dan DATA TEKNIS jika ada."
                    ],
                    [
                        'role' => 'user',
                        'content' => "Rapikan teks berikut menjadi prompt AI yang profesional dan powerful:\n\n" . $rawText
                    ]
                ],
                'temperature' => 0.7,
            ]);

            $result = $response->json();
            $optimizedPrompt = $result['choices'][0]['message']['content'] ?? null;

            if (!$optimizedPrompt) {
                return response()->json(['error' => 'Gagal mengoptimasi prompt.'], 500);
            }

            return response()->json(['optimized_prompt' => $optimizedPrompt]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
