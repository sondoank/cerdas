<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlatformProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $platforms = [
            // OLX Indonesia
            [
                'platform_key' => 'olx',
                'platform_name' => 'OLX Indonesia',
                'icon_class' => 'fas fa-tags',
                'platform_type' => 'marketplace',
                'integration_method' => 'extension',
                'is_active' => true,
                'content_rules' => json_encode([
                    'title_max' => 70,
                    'description_max' => 4096,
                    'description_min' => 50,
                    'tone' => 'casual_local',
                    'exclude' => ['url', 'email'],
                    'required_fields' => ['price', 'location'],
                    'seo_focus' => 'local_keywords'
                ]),
                'field_mapping' => json_encode([
                    'title' => [
                        'selector' => ['input[data-aut-id="itemTitle"]', 'input[name="title"]', 'input[placeholder*="Judul"]'],
                        'type' => 'input'
                    ],
                    'description' => [
                        'selector' => ['textarea[data-aut-id="itemDescription"]', 'textarea[name="description"]'],
                        'type' => 'textarea'
                    ],
                    'price' => [
                        'selector' => ['input[data-aut-id="itemPrice"]', 'input[name="price"]', 'input[placeholder*="Harga"]'],
                        'type' => 'input'
                    ],
                    'images' => [
                        'selector' => 'input[type="file"]',
                        'type' => 'file'
                    ]
                ]),
                'category_mapping' => json_encode([
                    'jasa_website' => [
                        'main_category' => 'Jasa & Lowongan Kerja',
                        'sub_category' => 'Jasa Pembuatan Website'
                    ]
                ]),
                'ai_prompt_template' => "Generate iklan lokal untuk OLX Indonesia.\n\nProduk: {product_name}\nDeskripsi: {product_description}\nHarga: Rp {product_price}\n\nRequirements:\n- Tone: {tone} (friendly, casual, lokal)\n- Judul: max {title_max} karakter, fokus lokasi\n- Deskripsi: {description_min}-{description_max} karakter\n- WAJIB: Tanpa URL atau email\n- Highlight: harga, lokasi, keunggulan\n- Target: pembeli lokal yang cari cepat\n\nReturn JSON:\n{\n  \"title\": \"...\",\n  \"description\": \"...\",\n  \"metadata\": {\"hashtags\": \"...\"}\n}"
            ],
            
            // Kaskus
            [
                'platform_key' => 'kaskus',
                'platform_name' => 'Kaskus Jual Beli',
                'icon_class' => 'fas fa-comments',
                'platform_type' => 'marketplace',
                'integration_method' => 'extension',
                'is_active' => true,
                'content_rules' => json_encode([
                    'title_max' => 100,
                    'description_max' => 5000,
                    'description_min' => 100,
                    'tone' => 'casual_community',
                    'seo_focus' => 'community_keywords'
                ]),
                'field_mapping' => json_encode([
                    'title' => [
                        'selector' => ['input[name="title"]', 'input#thread-title'],
                        'type' => 'input'
                    ],
                    'description' => [
                        'selector' => ['textarea[name="content"]', 'textarea#thread-content'],
                        'type' => 'textarea'
                    ],
                    'price' => [
                        'selector' => ['input[name="price"]'],
                        'type' => 'input'
                    ]
                ]),
                'ai_prompt_template' => "Generate post untuk Kaskus (komunitas Indonesia).\n\nProduk: {product_name}\nDeskripsi: {product_description}\nHarga: Rp {product_price}\n\nRequirements:\n- Tone: {tone} (casual, friendly, community-style)\n- Judul: max {title_max} karakter\n- Deskripsi: {description_min}-{description_max} karakter\n- Style: Seperti posting di forum, bisa pakai emoticon\n- Sapa: \"Gan/Sis\" style\n\nReturn JSON:\n{\n  \"title\": \"...\",\n  \"description\": \"...\",\n  \"metadata\": {}\n}"
            ],
            
            // LinkedIn
            [
                'platform_key' => 'linkedin',
                'platform_name' => 'LinkedIn',
                'icon_class' => 'fab fa-linkedin',
                'platform_type' => 'social',
                'integration_method' => 'extension',
                'is_active' => true,
                'content_rules' => json_encode([
                    'title_max' => 100,
                    'description_max' => 3000,
                    'description_min' => 150,
                    'tone' => 'professional_b2b',
                    'seo_focus' => 'industry_keywords',
                    'hashtags_max' => 5
                ]),
                'field_mapping' => json_encode([
                    'description' => [
                        'selector' => ['div[contenteditable="true"]', 'textarea[name="commentary"]'],
                        'type' => 'textarea'
                    ]
                ]),
                'ai_prompt_template' => "Generate post profesional untuk LinkedIn.\n\nProduk: {product_name}\nDeskripsi: {product_description}\nHarga: Rp {product_price}\n\nRequirements:\n- Tone: {tone} (professional, authoritative, B2B)\n- Deskripsi: {description_min}-{description_max} karakter\n- Focus: ROI, efisiensi, kualitas, business value\n- Hashtags: max 5, industri-related\n- Avoid: Hard selling, terlalu promotional\n\nReturn JSON:\n{\n  \"title\": \"...\",\n  \"description\": \"...\",\n  \"metadata\": {\"hashtags\": \"#WebDevelopment #DigitalMarketing\"}\n}"
            ],
            
            // Facebook Marketplace
            [
                'platform_key' => 'facebook',
                'platform_name' => 'Facebook Marketplace',
                'icon_class' => 'fab fa-facebook',
                'platform_type' => 'marketplace',
                'integration_method' => 'extension',
                'is_active' => true,
                'content_rules' => json_encode([
                    'title_max' => 100,
                    'description_max' => 1000,
                    'description_min' => 50,
                    'tone' => 'friendly_persuasive',
                    'required_fields' => ['price', 'location', 'category'],
                    'add_cta' => true
                ]),
                'field_mapping' => json_encode([
                    'title' => [
                        'selector' => ['input[name="title"]', 'input[aria-label*="Title"]'],
                        'type' => 'input'
                    ],
                    'description' => [
                        'selector' => ['textarea[name="description"]', 'textarea[aria-label*="Description"]'],
                        'type' => 'textarea'
                    ],
                    'price' => [
                        'selector' => ['input[name="price"]'],
                        'type' => 'input'
                    ]
                ]),
                'ai_prompt_template' => "Generate listing untuk Facebook Marketplace.\n\nProduk: {product_name}\nDeskripsi: {product_description}\nHarga: Rp {product_price}\n\nRequirements:\n- Tone: {tone} (friendly, persuasive, social)\n- Judul: max {title_max} karakter, catchy\n- Deskripsi: {description_min}-{description_max} karakter\n- Add CTA: \"Hubungi sekarang!\", \"Chat untuk info!\"\n- Emoji: boleh pakai (tapi jangan berlebihan)\n\nReturn JSON:\n{\n  \"title\": \"...\",\n  \"description\": \"...\",\n  \"metadata\": {}\n}"
            ],
            
            // Jualo
            [
                'platform_key' => 'jualo',
                'platform_name' => 'Jualo',
                'icon_class' => 'fas fa-store',
                'platform_type' => 'marketplace',
                'integration_method' => 'extension',
                'is_active' => true,
                'content_rules' => json_encode([
                    'title_max' => 80,
                    'description_max' => 2000,
                    'description_min' => 50,
                    'tone' => 'casual_local',
                    'seo_focus' => 'local_keywords'
                ]),
                'field_mapping' => json_encode([
                    'title' => [
                        'selector' => ['input[name="title"]', 'input#title'],
                        'type' => 'input'
                    ],
                    'description' => [
                        'selector' => ['textarea[name="description"]', 'textarea#description'],
                        'type' => 'textarea'
                    ],
                    'price' => [
                        'selector' => ['input[name="price"]'],
                        'type' => 'input'
                    ]
                ]),
                'ai_prompt_template' => "Generate iklan untuk Jualo.\n\nProduk: {product_name}\nDeskripsi: {product_description}\nHarga: Rp {product_price}\n\nRequirements:\n- Tone: {tone} (casual, friendly)\n- Judul: max {title_max} karakter\n- Deskripsi: {description_min}-{description_max} karakter\n- Focus: Barang bekas berkualitas, harga terjangkau\n\nReturn JSON:\n{\n  \"title\": \"...\",\n  \"description\": \"...\",\n  \"metadata\": {}\n}"
            ]
        ];
        
        foreach ($platforms as $platform) {
            DB::table('platform_profiles')->updateOrInsert(
                ['platform_key' => $platform['platform_key']],
                $platform
            );
        }
        
        $this->command->info('Platform profiles seeded successfully!');
    }
}
