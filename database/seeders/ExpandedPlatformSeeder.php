<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpandedPlatformSeeder extends Seeder
{
    /**
     * Seed additional platforms
     */
    public function run(): void
    {
        $platforms = [
            // Medium
            [
                'platform_key' => 'medium',
                'platform_name' => 'Medium',
                'icon_class' => 'fab fa-medium',
                'platform_type' => 'blog',
                'integration_method' => 'hybrid', // Can use both API and extension
                'is_active' => true,
                'content_rules' => json_encode([
                    'title_max' => 100,
                    'description_min' => 300,
                    'description_max' => 10000,
                    'tone' => 'professional_informative',
                    'format' => 'markdown',
                    'seo_focus' => 'long_tail_keywords',
                    'add_sections' => ['introduction', 'benefits', 'conclusion']
                ]),
                'field_mapping' => json_encode([
                    'title' => [
                        'selector' => ['input[name="title"]', 'input[placeholder*="Title"]'],
                        'type' => 'input'
                    ],
                    'description' => [
                        'selector' => ['div[contenteditable="true"]', 'textarea[name="content"]'],
                        'type' => 'textarea'
                    ]
                ]),
                'ai_prompt_template' => "Generate artikel blog SEO untuk Medium.\n\nProduk: {product_name}\nDeskripsi: {product_description}\nHarga: Rp {product_price}\n\nRequirements:\n- Tone: {tone} (professional, informative)\n- Judul: 60-100 karakter, menarik\n- Intro: 2-3 paragraf (hook pembaca)\n- Body: jelaskan manfaat, fitur, use case\n- Conclusion: CTA soft\n- Min 300 kata, ideal 500-800 kata\n- Format: Markdown\n\nReturn JSON:\n{\n  \"title\": \"...\",\n  \"description\": \"...\",\n  \"metadata\": {\"tags\": \"...\"}\n}"
            ],
            
            // Tokopedia
            [
                'platform_key' => 'tokopedia',
                'platform_name' => 'Tokopedia',
                'icon_class' => 'fas fa-shopping-bag',
                'platform_type' => 'marketplace',
                'integration_method' => 'extension',
                'is_active' => true,
                'content_rules' => json_encode([
                    'title_max' => 70,
                    'description_max' => 3000,
                    'description_min' => 100,
                    'tone' => 'friendly_professional',
                    'seo_focus' => 'product_keywords',
                    'required_fields' => ['price', 'stock', 'weight']
                ]),
                'field_mapping' => json_encode([
                    'title' => [
                        'selector' => ['input[name="productName"]', 'input[data-testid="product-name"]'],
                        'type' => 'input'
                    ],
                    'description' => [
                        'selector' => ['textarea[name="description"]', 'div[contenteditable="true"]'],
                        'type' => 'textarea'
                    ],
                    'price' => [
                        'selector' => ['input[name="price"]'],
                        'type' => 'input'
                    ]
                ]),
                'ai_prompt_template' => "Generate deskripsi produk untuk Tokopedia.\n\nProduk: {product_name}\nDeskripsi: {product_description}\nHarga: Rp {product_price}\n\nRequirements:\n- Tone: {tone} (friendly, professional)\n- Judul: max 70 karakter, SEO-friendly\n- Deskripsi: 100-3000 karakter\n- Highlight: spesifikasi, benefit, keunggulan\n- Format: Bullet points untuk fitur\n\nReturn JSON:\n{\n  \"title\": \"...\",\n  \"description\": \"...\",\n  \"metadata\": {}\n}"
            ],
            
            // Shopee
            [
                'platform_key' => 'shopee',
                'platform_name' => 'Shopee',
                'icon_class' => 'fas fa-shopping-cart',
                'platform_type' => 'marketplace',
                'integration_method' => 'extension',
                'is_active' => true,
                'content_rules' => json_encode([
                    'title_max' => 60,
                    'description_max' => 3000,
                    'description_min' => 50,
                    'tone' => 'casual_friendly',
                    'seo_focus' => 'product_keywords',
                    'emoji_allowed' => true
                ]),
                'field_mapping' => json_encode([
                    'title' => [
                        'selector' => ['input[name="name"]', 'input[placeholder*="Nama Produk"]'],
                        'type' => 'input'
                    ],
                    'description' => [
                        'selector' => ['textarea[name="description"]'],
                        'type' => 'textarea'
                    ],
                    'price' => [
                        'selector' => ['input[name="price"]'],
                        'type' => 'input'
                    ]
                ]),
                'ai_prompt_template' => "Generate deskripsi produk untuk Shopee.\n\nProduk: {product_name}\nDeskripsi: {product_description}\nHarga: Rp {product_price}\n\nRequirements:\n- Tone: {tone} (casual, friendly, engaging)\n- Judul: max 60 karakter\n- Deskripsi: 50-3000 karakter\n- Emoji: boleh pakai (tapi jangan berlebihan)\n- Highlight: promo, gratis ongkir, cashback\n\nReturn JSON:\n{\n  \"title\": \"...\",\n  \"description\": \"...\",\n  \"metadata\": {}\n}"
            ],
            
            // Bukalapak
            [
                'platform_key' => 'bukalapak',
                'platform_name' => 'Bukalapak',
                'icon_class' => 'fas fa-store-alt',
                'platform_type' => 'marketplace',
                'integration_method' => 'extension',
                'is_active' => true,
                'content_rules' => json_encode([
                    'title_max' => 70,
                    'description_max' => 2000,
                    'description_min' => 50,
                    'tone' => 'friendly_local',
                    'seo_focus' => 'local_keywords'
                ]),
                'field_mapping' => json_encode([
                    'title' => [
                        'selector' => ['input[name="name"]'],
                        'type' => 'input'
                    ],
                    'description' => [
                        'selector' => ['textarea[name="description"]'],
                        'type' => 'textarea'
                    ],
                    'price' => [
                        'selector' => ['input[name="price"]'],
                        'type' => 'input'
                    ]
                ]),
                'ai_prompt_template' => "Generate deskripsi produk untuk Bukalapak.\n\nProduk: {product_name}\nDeskripsi: {product_description}\nHarga: Rp {product_price}\n\nRequirements:\n- Tone: {tone} (friendly, lokal)\n- Judul: max 70 karakter\n- Deskripsi: 50-2000 karakter\n- Focus: value for money, kualitas\n\nReturn JSON:\n{\n  \"title\": \"...\",\n  \"description\": \"...\",\n  \"metadata\": {}\n}"
            ],
            
            // Instagram
            [
                'platform_key' => 'instagram',
                'platform_name' => 'Instagram',
                'icon_class' => 'fab fa-instagram',
                'platform_type' => 'social',
                'integration_method' => 'extension',
                'is_active' => true,
                'content_rules' => json_encode([
                    'description_max' => 2200,
                    'description_min' => 50,
                    'tone' => 'visual_engaging',
                    'hashtags_max' => 30,
                    'emoji_required' => true
                ]),
                'field_mapping' => json_encode([
                    'description' => [
                        'selector' => ['textarea[aria-label*="caption"]', 'div[contenteditable="true"]'],
                        'type' => 'textarea'
                    ]
                ]),
                'ai_prompt_template' => "Generate caption untuk Instagram.\n\nProduk: {product_name}\nDeskripsi: {product_description}\nHarga: Rp {product_price}\n\nRequirements:\n- Tone: {tone} (visual, engaging, storytelling)\n- Caption: 50-2200 karakter\n- Emoji: WAJIB pakai (sesuai konteks)\n- Hashtags: 15-30 hashtags relevan\n- Hook: Kalimat pertama harus menarik\n- CTA: Ajak interaksi (comment, DM, share)\n\nReturn JSON:\n{\n  \"title\": \"\",\n  \"description\": \"...\",\n  \"metadata\": {\"hashtags\": \"#WebDesign #Semarang #JasaWebsite\"}\n}"
            ],
            
            // Twitter/X
            [
                'platform_key' => 'twitter',
                'platform_name' => 'Twitter (X)',
                'icon_class' => 'fab fa-twitter',
                'platform_type' => 'social',
                'integration_method' => 'extension',
                'is_active' => true,
                'content_rules' => json_encode([
                    'description_max' => 280,
                    'tone' => 'concise_engaging',
                    'hashtags_max' => 3
                ]),
                'field_mapping' => json_encode([
                    'description' => [
                        'selector' => ['div[contenteditable="true"]', 'textarea[aria-label*="Tweet"]'],
                        'type' => 'textarea'
                    ]
                ]),
                'ai_prompt_template' => "Generate tweet untuk Twitter/X.\n\nProduk: {product_name}\nDeskripsi: {product_description}\nHarga: Rp {product_price}\n\nRequirements:\n- Tone: {tone} (concise, engaging, punchy)\n- Max: 280 karakter (STRICT)\n- Hashtags: max 3\n- Hook: Langsung to the point\n- CTA: Short & clear\n\nReturn JSON:\n{\n  \"title\": \"\",\n  \"description\": \"...\",\n  \"metadata\": {\"hashtags\": \"#WebDev #Semarang\"}\n}"
            ]
        ];
        
        foreach ($platforms as $platform) {
            DB::table('platform_profiles')->updateOrInsert(
                ['platform_key' => $platform['platform_key']],
                $platform
            );
        }
        
        $this->command->info('Expanded platform profiles seeded successfully!');
        $this->command->info('Total platforms: ' . count($platforms));
    }
}
