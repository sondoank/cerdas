import os
import glob
import re
from bs4 import BeautifulSoup
from deep_translator import GoogleTranslator
import mysql.connector
from dotenv import load_dotenv

# Load env
load_dotenv('.env')

# DB Connection
conn = mysql.connector.connect(
    host=os.getenv('DB_HOST', '127.0.0.1'),
    user=os.getenv('DB_USERNAME', 'root'),
    password=os.getenv('DB_PASSWORD', ''),
    database=os.getenv('DB_DATABASE', 'laravel'),
    port=os.getenv('DB_PORT', '3306')
)
cursor = conn.cursor(dictionary=True)

translator = GoogleTranslator(source='id', target='en')

metaMapping = {
    'ramadhan-otomasi-whatsapp': {'category': 'Trending', 'image': 'blog/ramadhan-ai-automation.png'},
    '5-cara-meningkatkan-penjualan-whatsapp': {'category': 'Marketing', 'image': 'blog/strategi-jualan-whatsapp.jpg'},
    'apa-itu-crm-whatsapp-dan-manfaatnya': {'category': 'Tutorial', 'image': 'pic-1.png'},
    'tips-auto-reply-whatsapp-bisnis': {'category': 'Automasi', 'image': 'pic-2.png'},
    'anti-blokir-whatsapp-bisnis': {'category': 'Keamanan', 'image': 'blog/anti-blokir-whatsapp.png'},
    'psikologi-closing-whatsapp': {'category': 'Copywriting', 'image': 'blog/psikologi-closing-whatsapp.png'},
    'trust-whatsapp-business': {'category': 'Branding', 'image': 'blog/trust-whatsapp-business.png'},
    'apa-itu-reply-status-whatsapp': {'category': 'Fitur Baru', 'image': 'blog/apa-itu-reply-status-whatsapp.png'},
    'fungsi-nomor-dikeculikan-whatsapp': {'category': 'Privasi', 'image': 'blog/fungsi-nomor-dikecualikan-whatsapp.png'},
    'ucapan-idul-fitri-1447h-2026': {'category': 'Event', 'image': 'blog/ucapan-idul-fitri-1447h-2026.png'},
    'ai-customer-service-otomatis': {'category': 'AI Tech', 'image': 'blog/ai-customer-service-otomatis.png'},
    'kesalahan-broadcast-whatsapp': {'category': 'Tips', 'image': 'blog/kesalahan-broadcast-whatsapp.jpg'},
    'rahasia-wa-marketing-anti-blokir': {'category': 'Keamanan', 'image': 'blog/rahasia-wa-marketing-anti-blokir.png'},
    'strategi-follow-up-whatsapp': {'category': 'Sales', 'image': 'blog/strategi-follow-up-whatsapp.jpg'},
    'whatsapp-business-api-vs-biasa': {'category': 'Edukasi', 'image': 'blog/whatsapp-api-comparison.jpg'},
    'melejitkan-omzet-pasca-lebaran-dengan-automasi-whatsapp': {'category': 'Marketing', 'image': 'blog/blog_melejitkan_omzet_premium.png'},
    '5-tanda-bisnis-membutuhkan-chatbot-ai': {'category': 'AI Tech', 'image': 'blog/blog_tanda_butuh_chatbot_premium.png'},
    'cara-elegan-menghadapi-komplain-pelanggan-aiwhat': {'category': 'Customer Service', 'image': 'blog/blog_handle_komplain_premium.png'},
    'rahasia-broadcast-whatsapp-ribuan-tanpa-blokir': {'category': 'Keamanan', 'image': 'blog/blog_broadcast_anti_blokir_premium.png'},
    'membangun-loyalitas-pelanggan-crm-whatsapp': {'category': 'CRM', 'image': 'blog/blog_loyalitas_pelanggan_premium.png'},
    'teknik-copywriting-hypnosell-closing-kilat': {'category': 'Copywriting', 'image': 'blog/blog_copywriting_hypnosell_premium.png'},
    'integrasi-whatsapp-marketplace-sinkronisasi-stok': {'category': 'E-commerce', 'image': 'blog/blog_integrasi_marketplace_premium.png'},
    'tambah-device-dan-rotate-whatsapp': {'category': 'Fitur Utama', 'image': 'blog/whatsapp-api-comparison.jpg'},
    'automasi-whatsapp-akhir-pekan': {'category': 'Strategi', 'image': 'blog/automasi-akhir-pekan.png'},
    'inovasi-ai-customer-service': {'category': 'AI Tech', 'image': 'blog/ai-customer-service-otomatis.png'},
    'cara-mengatasi-whatsapp-terblokir': {'category': 'Keamanan', 'image': 'blog/anti-blokir-whatsapp.png'},
    'maksimalkan-grup-whatsapp-fitur-scrape-blast': {'category': 'Fitur Baru', 'image': 'blog/whatsapp-group-scrape-feature.png'},
    'wa-marketing-umkm': {'category': 'Marketing', 'image': 'blog/wa-marketing-umkm.png'},
    'keamanan-akun-whatsapp': {'category': 'Keamanan', 'image': 'blog/keamanan-wa.png'},
    'fitur-unggulan-aiwhat': {'category': 'Fitur Utama', 'image': 'blog/fitur-aiwhat.png'},
    'peran-ai-customer-experience': {'category': 'AI Tech', 'image': 'blog/ai-experience.png'},
    'personalisasi-pesan-whatsapp': {'category': 'Strategi', 'image': 'blog/personalisasi-wa.png'},
    'etika-broadcast-whatsapp': {'category': 'Edukasi', 'image': 'blog/etika-broadcast.png'},
    'analisis-data-wa-marketing': {'category': 'Tutorial', 'image': 'blog/analisis-data-wa.png'},
    'cara-meningkatkan-penjualan-auto-reply': {'category': 'Sales', 'image': 'blog/blog_penjualan_naik_auto_reply.png'},
    'strategi-chatbot-whatsapp-24-7': {'category': 'Automasi', 'image': 'blog/blog_strategi_chatbot_24_7.png'},
    'ai-kunci-kesuksesan-customer-service': {'category': 'AI Tech', 'image': 'blog/blog_ai_kunci_kesuksesan_cs.png'},
    'panduan-whatsapp-marketing-umkm-2024': {'category': 'Marketing', 'image': 'blog/blog_panduan_wa_marketing_umkm_2024.png'},
    'tips-template-broadcast-soft-selling': {'category': 'Copywriting', 'image': 'blog/blog_tips_template_broadcast_soft_selling.png'},
    'kelola-ribuan-kontak-crm-aiwhat': {'category': 'CRM', 'image': 'blog/blog_kelola_ribuan_kontak_crm_aiwhat.png'},
    'optimalkan-retensi-pelanggan-notifikasi': {'category': 'Strategi', 'image': 'blog/blog_optimalkan_retensi_pelanggan_notifikasi.png'},
    'whatsapp-api-vs-biasa-perbandingan': {'category': 'Edukasi', 'image': 'blog/blog_whatsapp_api_vs_biasa_perbandingan.png'},
    'cara-menghindari-banned-whatsapp-blast': {'category': 'Keamanan', 'image': 'blog/blog_menghindari_banned_wa_blast.png'},
    'inovasi-ai-whatsapp-closing-cepat': {'category': 'AI Tech', 'image': 'blog/blog_inovasi_ai_closing_cepat.png'},
    'aiwhat-builder-landingpage': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_landingpage_1780180952112.png'},
    'aiwhat-social-automator': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_social_1780180969708.png'},
    'whatsapp-blast-crm': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_whatsapp_1780180983686.png'},
    'ai-image-generator': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_aigenerator_1780180995029.png'},
    'whatsapp-auto-reply-chatbot': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_autoreply_1780181008165.png'},
    'data-extractor-lead-scraper': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_extractor_1780181458408.png'},
    'manajemen-pos-kasir': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_pos_1780181469686.png'},
    'digital-product-catalog': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_catalog_1780181482823.png'},
    'manajemen-tim-agen': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_team_1780181495551.png'},
    'broadcast-berkala-terjadwal': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_broadcast_1780181510478.png'},
    'multi-device-whatsapp': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_multidevice_1780181523843.png'},
    'analytics-laporan-lengkap': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_analytics_1780181538336.png'},
    'link-in-bio-biolink': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_biolink_1780181556022.png'},
    'all-in-one-digital-growth-ecosystem': {'category': 'Fitur Utama', 'image': 'ai_images/aiwhat_ecosystem_1780181568483.png'},
    'apa-itu-aiwhat-pengenalan': {'category': 'Pengenalan', 'image': 'ai_images/aiwhat_intro1_1780183780162.png'},
    'mengapa-umkm-wajib-pakai-aiwhat': {'category': 'Pengenalan', 'image': 'ai_images/aiwhat_intro2_1780183798595.png'},
}

viewMapReverse = {
    'blog-5-cara-meningkatkan-penjualan-whatsapp': '5-cara-meningkatkan-penjualan-whatsapp',
    'blog-apa-itu-crm': 'apa-itu-crm-whatsapp-dan-manfaatnya',
    'blog-tips-auto-reply': 'tips-auto-reply-whatsapp-bisnis',
    'blog-anti-blokir-whatsapp': 'anti-blokir-whatsapp-bisnis',
    'blog-psikologi-closing-whatsapp': 'psikologi-closing-whatsapp',
    'blog-trust-whatsapp-business': 'trust-whatsapp-business',
    'blog-template-chat-whatsapp': 'template-chat-whatsapp',
    'blog-kesalahan-broadcast-whatsapp': 'kesalahan-broadcast-whatsapp',
    'blog-strategi-follow-up-whatsapp': 'strategi-follow-up-whatsapp',
    'blog-whatsapp-business-api-vs-biasa': 'whatsapp-business-api-vs-biasa',
    'blog-katalog-produk-whatsapp': 'katalog-produk-whatsapp',
    'blog-integrasi-whatsapp-instagram-facebook': 'integrasi-whatsapp-instagram-facebook',
    'blog-panduan-whatsapp-chatbot': 'panduan-whatsapp-chatbot',
    'blog-copywriting-whatsapp-closing': 'copywriting-whatsapp-closing',
    'blog-ramadhan-otomasi-whatsapp': 'ramadhan-otomasi-whatsapp',
    'blog-rahasia-wa-marketing-anti-blokir': 'rahasia-wa-marketing-anti-blokir',
    'blog-ai-customer-service-otomatis': 'ai-customer-service-otomatis',
    'blog-apa-itu-reply-status-whatsapp': 'apa-itu-reply-status-whatsapp',
    'blog-fungsi-nomor-dikeculikan-whatsapp': 'fungsi-nomor-dikeculikan-whatsapp',
    'blog-ucapan-idul-fitri-1447h-2026': 'ucapan-idul-fitri-1447h-2026',
    'blog-melejitkan-omzet-pasca-lebaran': 'melejitkan-omzet-pasca-lebaran-dengan-automasi-whatsapp',
    'blog-5-tanda-bisnis-membutuhkan-chatbot-ai': '5-tanda-bisnis-membutuhkan-chatbot-ai',
    'blog-cara-elegan-menghadapi-komplain-pelanggan': 'cara-elegan-menghadapi-komplain-pelanggan-aiwhat',
    'blog-rahasia-broadcast-whatsapp-anti-blokir': 'rahasia-broadcast-whatsapp-ribuan-tanpa-blokir',
    'blog-membangun-loyalitas-pelanggan-crm': 'membangun-loyalitas-pelanggan-crm-whatsapp',
    'blog-teknik-copywriting-hypnosell': 'teknik-copywriting-hypnosell-closing-kilat',
    'blog-integrasi-whatsapp-marketplace': 'integrasi-whatsapp-marketplace-sinkronisasi-stok',
    'blog-tambah-device-rotate-whatsapp': 'tambah-device-dan-rotate-whatsapp',
    'blog-automasi-whatsapp-akhir-pekan': 'automasi-whatsapp-akhir-pekan',
    'blog-inovasi-ai-customer-service': 'inovasi-ai-customer-service',
    'blog-cara-mengatasi-wa-terblokir': 'cara-mengatasi-whatsapp-terblokir',
    'blog-maksimalkan-grup-whatsapp': 'maksimalkan-grup-whatsapp-fitur-scrape-blast',
    'blog-wa-marketing-umkm': 'wa-marketing-umkm',
    'blog-keamanan-akun-whatsapp': 'keamanan-akun-whatsapp',
    'blog-fitur-unggulan-aiwhat': 'fitur-unggulan-aiwhat',
    'blog-peran-ai-customer-experience': 'peran-ai-customer-experience',
    'blog-personalisasi-pesan-whatsapp': 'personalisasi-pesan-whatsapp',
    'blog-etika-broadcast-whatsapp': 'etika-broadcast-whatsapp',
    'blog-analisis-data-wa-marketing': 'analisis-data-wa-marketing',
    'blog-cara-meningkatkan-penjualan-auto-reply': 'cara-meningkatkan-penjualan-auto-reply',
    'blog-strategi-chatbot-whatsapp-24-7': 'strategi-chatbot-whatsapp-24-7',
    'blog-ai-kunci-kesuksesan-customer-service': 'ai-kunci-kesuksesan-customer-service',
    'blog-panduan-whatsapp-marketing-umkm-2024': 'panduan-whatsapp-marketing-umkm-2024',
    'blog-tips-template-broadcast-soft-selling': 'tips-template-broadcast-soft-selling',
    'blog-kelola-ribuan-kontak-crm-aiwhat': 'kelola-ribuan-kontak-crm-aiwhat',
    'blog-optimalkan-retensi-pelanggan-notifikasi': 'optimalkan-retensi-pelanggan-notifikasi',
    'blog-whatsapp-api-vs-biasa-perbandingan': 'whatsapp-api-vs-biasa-perbandingan',
    'blog-cara-menghindari-banned-whatsapp-blast': 'cara-menghindari-banned-whatsapp-blast',
    'blog-inovasi-ai-whatsapp-closing-cepat': 'inovasi-ai-whatsapp-closing-cepat',
    'blog-aiwhat-builder-landingpage': 'aiwhat-builder-landingpage',
    'blog-aiwhat-social-automator': 'aiwhat-social-automator',
    'blog-whatsapp-blast-crm': 'whatsapp-blast-crm',
    'blog-ai-image-generator': 'ai-image-generator',
    'blog-whatsapp-auto-reply-chatbot': 'whatsapp-auto-reply-chatbot',
    'blog-data-extractor-lead-scraper': 'data-extractor-lead-scraper',
    'blog-manajemen-pos-kasir': 'manajemen-pos-kasir',
    'blog-digital-product-catalog': 'digital-product-catalog',
    'blog-manajemen-tim-agen': 'manajemen-tim-agen',
    'blog-broadcast-berkala-terjadwal': 'broadcast-berkala-terjadwal',
    'blog-multi-device-whatsapp': 'multi-device-whatsapp',
    'blog-analytics-laporan-lengkap': 'analytics-laporan-lengkap',
    'blog-link-in-bio-biolink': 'link-in-bio-biolink',
    'blog-all-in-one-digital-growth-ecosystem': 'all-in-one-digital-growth-ecosystem',
    'blog-apa-itu-aiwhat-pengenalan': 'apa-itu-aiwhat-pengenalan',
    'blog-mengapa-umkm-wajib-pakai-aiwhat': 'mengapa-umkm-wajib-pakai-aiwhat',
}

def clean_and_translate(text):
    if not text or not text.strip():
        return text
    try:
        # Avoid translating very long texts directly, deep-translator limits 5000 chars
        if len(text) > 4900:
            chunks = [text[i:i+4000] for i in range(0, len(text), 4000)]
            translated = ""
            for c in chunks:
                translated += translator.translate(c)
            return translated
        return translator.translate(text)
    except Exception as e:
        print(f"Translate error: {e}")
        return text

def translate_html(html_content):
    if not html_content:
        return ""
    
    soup = BeautifulSoup(html_content, 'html.parser')
    for tag in soup.find_all(['p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'li', 'span', 'b', 'strong', 'i', 'em']):
        # If tag has no children tags, just string, we translate directly
        if tag.string and tag.string.strip():
            new_text = clean_and_translate(tag.string.strip())
            if new_text is not None:
                tag.string.replace_with(new_text)
        else:
            # We have nested tags, translate textual parts carefully
            for child in tag.children:
                if child.name is None and child.string and child.string.strip():
                    new_text = clean_and_translate(child.string.strip())
                    if new_text is not None:
                        child.string.replace_with(new_text)
                    
    return str(soup)

def extract_content(file_path):
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()

    # Extract Meta
    meta_desc_match = re.search(r"@section\('meta_description',\s*'(.*?)'\)", content)
    meta_desc = meta_desc_match.group(1) if meta_desc_match else ""

    meta_key_match = re.search(r"@section\('meta_keywords',\s*'(.*?)'\)", content)
    meta_key = meta_key_match.group(1) if meta_key_match else ""

    title_match = re.search(r"@section\('title',\s*'(.*?)'\)", content)
    title = title_match.group(1) if title_match else ""

    # Extract H1 Title from body
    h1_match = re.search(r"<h1[^>]*>(.*?)</h1>", content, re.DOTALL)
    h1_title = h1_match.group(1).strip() if h1_match else title.replace(" - AiWhat", "")

    # Extract Content
    # Content is usually inside <div class="prose ..."> ... </div>
    # But since there are divs inside, we can just split by "prose prose-lg" and take until "<!-- FAQ Section -->" or end of div
    soup = BeautifulSoup(content, 'html.parser')
    prose_div = soup.find('div', class_=re.compile(r'prose'))
    if prose_div:
        # Remove script tags or style tags inside prose
        for s in prose_div(["script", "style"]):
            s.extract()
        content_html = "".join([str(c) for c in prose_div.contents]).strip()
    else:
        content_html = ""
        
    return title, h1_title, meta_desc, meta_key, content_html

files = glob.glob('resources/views/blog-*.blade.php')

for file_path in files:
    filename = os.path.basename(file_path)
    view_name = filename.replace('.blade.php', '')
    
    if view_name == 'blog-index' or view_name == 'blog-single':
        continue
        
    slug = viewMapReverse.get(view_name)
    if not slug:
        print(f"Slug not found for {view_name}, skipping.")
        continue
        
    print(f"Processing {view_name} -> {slug}")
    
    # Check if already translated
    cursor.execute("SELECT id, content_en FROM blog_articles WHERE slug = %s", (slug,))
    row = cursor.fetchone()
    
    if row and row['content_en'] and len(row['content_en']) > 50:
        print(f"Already translated {slug}, skipping.")
        continue

    title_meta, title_id, meta_desc_id, meta_key_id, content_id = extract_content(file_path)
    
    # Translate
    title_en = clean_and_translate(title_id)
    meta_desc_en = clean_and_translate(meta_desc_id)
    meta_key_en = clean_and_translate(meta_key_id)
    print(f"Translating HTML content for {slug}...")
    content_en = translate_html(content_id)
    
    # Meta Mapping Data
    meta_info = metaMapping.get(slug, {'category': 'WhatsApp Marketing', 'image': 'blog-1.png'})
    category = meta_info['category']
    thumbnail = meta_info['image']
    
    # Update Database
    cursor.execute("SELECT id FROM blog_articles WHERE slug = %s", (slug,))
    row = cursor.fetchone()
    
    if row:
        sql = """UPDATE blog_articles SET 
                 title = %s, title_en = %s, 
                 content_id = %s, content_en = %s, 
                 meta_description_id = %s, meta_description_en = %s,
                 meta_keywords_id = %s, meta_keywords_en = %s,
                 category = %s, thumbnail = %s
                 WHERE slug = %s"""
        cursor.execute(sql, (title_id, title_en, content_id, content_en, meta_desc_id, meta_desc_en, meta_key_id, meta_key_en, category, thumbnail, slug))
    else:
        sql = """INSERT INTO blog_articles (slug, title, title_en, content_id, content_en, meta_description_id, meta_description_en, meta_keywords_id, meta_keywords_en, category, thumbnail, views)
                 VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, 0)"""
        cursor.execute(sql, (slug, title_id, title_en, content_id, content_en, meta_desc_id, meta_desc_en, meta_key_id, meta_key_en, category, thumbnail))

    conn.commit()
    print(f"Saved {slug} to DB.")

print("All done.")
conn.close()
