<?php

namespace App\Http\Controllers;

use App\Models\PlatformProduct;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class PlatformWorkspaceController extends Controller
{
    /**
     * OLX Workspace
     */
    public function olx()
    {
        // Mock data untuk demo (nanti akan ambil dari database)
        $products = [
            [
                'id' => 1,
                'product_id' => 123,
                'title' => 'Jasa Website Profesional Semarang',
                'category' => 'Jasa & Lowongan Kerja',
                'subcategory' => 'Jasa Pembuatan Website',
                'location' => 'Semarang, Jawa Tengah',
                'price' => 5000000,
                'condition' => 'Baru',
                'status' => 'published',
                'platform_url' => 'https://olx.co.id/item/12345678',
                'published_at' => '2026-01-20 10:00:00',
                'stats' => [
                    'views' => 1234,
                    'chats' => 45,
                    'favorites' => 12
                ]
            ],
            [
                'id' => 2,
                'product_id' => 124,
                'title' => 'Jasa SEO Lokal - Optimasi Google Maps',
                'category' => 'Jasa & Lowongan Kerja',
                'subcategory' => 'Jasa Digital Marketing',
                'location' => 'Semarang, Jawa Tengah',
                'price' => 3000000,
                'condition' => 'Baru',
                'status' => 'draft',
                'platform_url' => null,
                'published_at' => null,
                'stats' => null
            ]
        ];
        
        return Inertia::render('Marketplace/Platforms/OlxWorkspace', [
            'products' => $products,
            'stats' => [
                'total_products' => 2,
                'published' => 1,
                'draft' => 1,
                'total_views' => 1234,
                'total_chats' => 45
            ]
        ]);
    }
    
    /**
     * Kaskus Workspace
     */
    public function kaskus()
    {
        $threads = [
            [
                'id' => 1,
                'title' => '[JUAL] Website Profesional untuk Bisnis Anda',
                'forum' => 'FJB Jasa',
                'status' => 'published',
                'platform_url' => 'https://kaskus.co.id/thread/12345',
                'stats' => [
                    'views' => 2345,
                    'replies' => 67,
                    'last_sundul' => '2026-01-21 07:00:00'
                ]
            ]
        ];
        
        return Inertia::render('Marketplace/Platforms/KaskusWorkspace', [
            'threads' => $threads
        ]);
    }
    
    /**
     * Tokopedia Workspace
     */
    public function tokopedia()
    {
        $products = [
            [
                'id' => 1,
                'title' => 'Jasa Website Toko Online',
                'price' => 7500000,
                'stock' => 999,
                'weight' => 1000,
                'sold' => 12,
                'rating' => 4.9,
                'status' => 'published'
            ]
        ];
        
        return Inertia::render('Marketplace/Platforms/TokopediaWorkspace', [
            'products' => $products
        ]);
    }
}
