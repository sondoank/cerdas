<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SitemapController extends Controller
{
    public function index()
    {
        $products = [
            'aiwhat-social-automator',
            'aiwhat-crm',
            'aiwhat-toko-pintar',
            'aiwhat-local-seo',
            'aiwhat-data-prospek',
            'aiwhat-inventory',
            'aiwhat-pos',
            'aiwhat-akuntansi',
            'aiwhat-absensi',
            'aiwhat-hrd',
            'aiwhat-marketplace-sync',
            'aiwhat-extension',
            'local-seo-booster',
            'whatsapp-automation',
            'api-gateway-otp',
            'landing-page-pro',
            'ai-cs-automator',
            'otp-service',
            'wa-blast-official',
            'digital-marketing-training',
            'pricing-plans'
        ];

        // Fetch dynamic blog posts by reading the files in resources/views
        $blogs = [];
        $files = File::files(resource_path('views'));
        foreach ($files as $file) {
            $filename = $file->getFilename();
            if (str_starts_with($filename, 'blog-') && $filename !== 'blog-index.blade.php') {
                $slug = str_replace(['blog-', '.blade.php'], '', $filename);
                $blogs[] = $slug;
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // Home
        $xml .= '<url>';
        $xml .= '<loc>' . url('/') . '</loc>';
        $xml .= '<changefreq>daily</changefreq>';
        $xml .= '<priority>1.0</priority>';
        $xml .= '</url>';

        // Products
        foreach ($products as $product) {
            $xml .= '<url>';
            $xml .= '<loc>' . url('/' . $product) . '</loc>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.8</priority>';
            $xml .= '</url>';
        }

        // Blogs
        foreach ($blogs as $blog) {
            $xml .= '<url>';
            $xml .= '<loc>' . url('/blog/' . $blog) . '</loc>';
            $xml .= '<changefreq>monthly</changefreq>';
            $xml .= '<priority>0.6</priority>';
            $xml .= '</url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'text/xml');
    }
}
