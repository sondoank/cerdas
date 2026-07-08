<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AiContentService;
use Illuminate\Support\Facades\Log;

class AiContentController extends Controller
{
    protected $aiContentService;

    public function __construct(AiContentService $aiContentService)
    {
        $this->aiContentService = $aiContentService;
    }

    /**
     * Generate product content using AI
     */
    public function generateContent(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_type' => 'required|in:physical,digital,service',
            'additional_context' => 'nullable|string'
        ]);

        try {
            $content = $this->aiContentService->generateProductContent(
                $request->product_name,
                $request->product_type,
                $request->additional_context ?? ''
            );

            if ($content) {
                return response()->json([
                    'success' => true,
                    'data' => $content
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal generate konten. Silakan coba lagi.'
            ], 500);

        } catch (\Exception $e) {
            Log::error('AI Content Generation Error', [
                'error' => $e->getMessage(),
                'product_name' => $request->product_name
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * Generate multi-platform content
     */
    public function generateMultiPlatform(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_type' => 'required|in:physical,digital,service',
            'description' => 'required|string'
        ]);

        try {
            $content = $this->aiContentService->generateMultiPlatformContent(
                $request->product_name,
                $request->product_type,
                $request->description
            );

            if ($content) {
                return response()->json([
                    'success' => true,
                    'data' => $content
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal generate konten multi-platform.'
            ], 500);

        } catch (\Exception $e) {
            Log::error('Multi-Platform Content Generation Error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan.'
            ], 500);
        }
    }

    /**
     * Analyze SEO score
     */
    public function analyzeSeo(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string'
        ]);

        try {
            $analysis = $this->aiContentService->analyzeSeoScore(
                $request->title,
                $request->description
            );

            return response()->json([
                'success' => true,
                'data' => $analysis
            ]);

        } catch (\Exception $e) {
            Log::error('SEO Analysis Error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal analisis SEO.'
            ], 500);
        }
    }

    /**
     * Optimize content for SEO
     */
    public function optimize(Request $request)
    {
        Log::info('SEO Optimization Request Received', $request->all());
        
        $request->validate([
            'product_name' => 'required|string',
            'description' => 'required|string',
            'suggestions' => 'nullable|array'
        ]);

        try {
            $content = $this->aiContentService->optimizeProductContent(
                $request->product_name,
                $request->description,
                $request->suggestions ?? []
            );

            if ($content) {
                return response()->json([
                    'success' => true,
                    'data' => $content
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbaiki skor SEO.'
            ], 500);

        } catch (\Exception $e) {
            Log::error('SEO Optimization Error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat optimasi.'
            ], 500);
        }
    }
}
