<?php
namespace Modules\SettingAi\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Http;

class AMSController extends Controller
{
    public function index()
    {
        if (!(Auth::user()?->role_id === 1 || Auth::user()?->produk === 'Office' || Auth::user()?->produk === 'Corporate' || Auth::user()?->email === 'training@gmail.com')) {
            return redirect()->route('dashboard')->with('error', 'Fitur ini hanya tersedia untuk paket Office dan Corporate.');
        }

        return Inertia::render('SettingAi::AMS');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:1000',
            'engine' => 'nullable|string' // 'dalle' or 'imagen'
        ]);

        $engine = $request->engine ?? 'imagen'; // Default to Imagen for natural look

        if ($engine === 'imagen') {
            return $this->generateWithImagen($request->prompt);
        }

        return $this->generateWithDalle($request->prompt);
    }

    private function generateWithDalle($prompt)
    {
        $apiKey = env('OPENAI_API_KEY');
        if (!$apiKey) {
            return response()->json(['error' => 'OpenAI API Key tidak dikonfigurasi.'], 500);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/images/generations', [
                'model' => 'dall-e-3',
                'prompt' => $prompt,
                'n' => 1,
                'size' => '1024x1024',
                'quality' => 'standard',
            ]);

            $result = $response->json();
            if (isset($result['data'][0]['url'])) {
                return response()->json([
                    'url' => $result['data'][0]['url'],
                    'revised_prompt' => $result['data'][0]['revised_prompt'] ?? null,
                    'engine' => 'dalle'
                ]);
            }
            return response()->json(['error' => $result['error']['message'] ?? 'Gagal membuat gambar.'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function generateWithImagen($prompt)
    {
        $apiKey = env('GEMINI_API_KEY');
        if (!$apiKey) {
            return $this->generateWithDalle($prompt); // Fallback to Dalle
        }

        try {
            // Using Imagen 3 via Vertex AI / Generative Language API
            $response = Http::post('https://generativelanguage.googleapis.com/v1beta/models/imagen-3.0-generate-001:predict?key=' . $apiKey, [
                'instances' => [
                    ['prompt' => $prompt]
                ],
                'parameters' => [
                    'sampleCount' => 1,
                    'aspectRatio' => '1:1',
                    'outputMimeType' => 'image/png'
                ]
            ]);

            $result = $response->json();

            // Handle Vertex AI output format (usually base64)
            if (isset($result['predictions'][0]['bytesBase64Encoded'])) {
                $base64Data = $result['predictions'][0]['bytesBase64Encoded'];
                $imageUrl = 'data:image/png;base64,' . $base64Data;
                
                return response()->json([
                    'url' => $imageUrl,
                    'revised_prompt' => null,
                    'engine' => 'imagen'
                ]);
            }

            // If Imagen fails or not accessible, fallback to Dalle automatically
            return $this->generateWithDalle($prompt);

        } catch (\Exception $e) {
            return $this->generateWithDalle($prompt);
        }
    }
}
