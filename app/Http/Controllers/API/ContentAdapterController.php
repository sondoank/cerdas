<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\ContentAdapterService;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContentAdapterController extends Controller
{
    protected $contentAdapter;
    
    public function __construct(ContentAdapterService $contentAdapter)
    {
        $this->contentAdapter = $contentAdapter;
    }
    
    /**
     * Adapt product content for a specific platform
     * 
     * POST /api/content/adapt
     */
    public function adapt(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'platform' => 'required|string|max:50'
        ]);
        
        try {
            $product = Product::findOrFail($validated['product_id']);
            
            // Check if user owns this product
            if ($product->user_id !== auth()->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }
            
            $adaptedContent = $this->contentAdapter->adaptContent(
                $product, 
                $validated['platform']
            );
            
            Log::info("Content adapted for product {$product->id} on {$validated['platform']}");
            
            return response()->json([
                'success' => true,
                'data' => $adaptedContent
            ]);
            
        } catch (\Exception $e) {
            Log::error("Content adaptation error: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to adapt content',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}
