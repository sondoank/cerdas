import os
import glob
import re

blog_files = glob.glob('resources/views/blog-*.blade.php')

for file_path in blog_files:
    if 'blog-index.blade.php' in file_path:
        continue
    
    with open(file_path, 'r', encoding='utf-8') as f:
        content = f.read()
        
    # Skip if already migrated
    if "@extends('layouts.master')" in content:
        continue

    # Extract meta tags
    title_match = re.search(r'<title>(.*?)</title>', content, re.IGNORECASE | re.DOTALL)
    title = title_match.group(1).strip() if title_match else ""

    desc_match = re.search(r'<meta name="description" content="(.*?)">', content, re.IGNORECASE)
    desc = desc_match.group(1).strip() if desc_match else ""

    keywords_match = re.search(r'<meta name="keywords" content="(.*?)">', content, re.IGNORECASE)
    keywords = keywords_match.group(1).strip() if keywords_match else ""

    og_image_match = re.search(r'<meta property="og:image" content="(.*?)">', content, re.IGNORECASE)
    og_image = og_image_match.group(1).strip() if og_image_match else ""
    
    # Extract blog header H1 and lead
    h1_match = re.search(r'<h1[^>]*>(.*?)</h1>', content, re.IGNORECASE | re.DOTALL)
    h1 = h1_match.group(1).strip() if h1_match else title
    
    lead_match = re.search(r'<p class="lead[^>]*>(.*?)</p>', content, re.IGNORECASE | re.DOTALL)
    lead = lead_match.group(1).strip() if lead_match else ""

    # Extract blog content
    # Find <div class="blog-content"> and everything inside it before the footer or closing tags
    content_start = content.find('class="blog-content"')
    if content_start != -1:
        # Find the actual start of the div
        div_start = content.rfind('<div', 0, content_start)
        # We need to extract until <footer or </body>
        footer_start = content.find('<footer', div_start)
        body_end = content.find('</body>', div_start)
        
        end_idx = footer_start if footer_start != -1 else body_end
        
        inner_content = content[div_start:end_idx]
        
        # Remove the outer <div class="blog-content"> and closing </div> manually or using regex
        inner_content = re.sub(r'<div[^>]*class="[^"]*blog-content[^"]*"[^>]*>', '', inner_content, count=1)
        inner_content = inner_content.rsplit('</div>', 1)[0] # remove last closing div
        
        # Remove "Kembali ke Blog" button
        inner_content = re.sub(r'<a href="\{\{ url\(\'/blog\'\) \}\}".*?</a>', '', inner_content, flags=re.IGNORECASE | re.DOTALL)
    else:
        inner_content = ""

    # Build the new blade file
    new_blade = f"""@extends('layouts.master')
@section('title', '{title}')
@section('meta_description', '{desc}')
@section('meta_keywords', '{keywords}')
@section('og_image', '{og_image}')

@section('schema_markup')
<script type="application/ld+json">
{{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{title}",
  "description": "{desc}",
  "image": "{og_image}",
  "author": {{
    "@type": "Organization",
    "name": "AiWhat"
  }},
  "publisher": {{
    "@type": "Organization",
    "name": "AiWhat",
    "logo": {{
      "@type": "ImageObject",
      "url": "{{{{ asset('assets/img/new-logo-aiwhat.png') }}}}"
    }}
  }}
}}
</script>
@endsection

@section('content')
<div class="pt-32 pb-20 bg-white dark:bg-bgDark2 transition-colors duration-300">
    <div class="content-container">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-12 fade-in">
                <a href="{{{{ url('/blog') }}}}" class="inline-flex items-center gap-2 text-primaryColor font-bold text-sm mb-6 hover:gap-3 transition-all">
                    <i class="fas fa-arrow-left"></i> Kembali ke Blog
                </a>
                <h1 class="text-3xl md:text-5xl font-black mb-6 text-bgDark1 dark:text-white leading-tight">
                    {h1}
                </h1>
                <p class="text-secondaryText text-lg md:text-xl">
                    {lead}
                </p>
            </div>

            <!-- Content -->
            <div class="prose prose-lg dark:prose-invert max-w-none fade-in">
                <style>
                    /* Tailwind Prose Overrides for Blog */
                    .prose img {{ border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; object-fit: cover; margin-bottom: 2rem; }}
                    .prose h2 {{ color: var(--tw-prose-headings); font-weight: 800; font-size: 1.8rem; margin-top: 3rem; margin-bottom: 1.5rem; }}
                    .prose h3 {{ color: var(--tw-prose-headings); font-weight: 700; font-size: 1.4rem; }}
                    .prose p {{ color: var(--tw-prose-body); line-height: 1.8; text-align: justify; margin-bottom: 1.5rem; }}
                    .prose ul, .prose ol {{ margin-bottom: 1.5rem; }}
                    .prose li {{ margin-bottom: 0.5rem; }}
                    .highlight-box {{ background: rgba(251, 191, 36, 0.1); border-left: 4px solid #fbbf24; padding: 1.5rem; border-radius: 0.5rem; margin: 2rem 0; }}
                    .highlight-box h5 {{ color: #d97706; font-weight: 700; margin-bottom: 0.5rem; font-size: 1.1rem; }}
                    .highlight-box p {{ margin: 0; font-size: 0.95rem; text-align: left; }}
                    .card.bg-light {{ background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255,255,255,0.1); padding: 2rem; border-radius: 1rem; margin-top: 3rem; }}
                    .light .card.bg-light {{ background: #f8fafc; border: 1px solid #e2e8f0; }}
                    .card.bg-light h5 {{ color: #6366f1; font-weight: 700; margin-bottom: 1rem; font-size: 1.25rem; }}
                </style>
                {inner_content}
            </div>
            
            <!-- Call to Action -->
            <div class="mt-16 p-8 bg-gradient-to-br from-primaryColor/20 to-blue-500/20 rounded-2xl border border-white/10 text-center fade-in">
                <h3 class="text-2xl font-bold mb-4 text-bgDark1 dark:text-white">Siap Mengotomasi Bisnis Anda?</h3>
                <p class="text-secondaryText mb-6">Mulai gunakan Ekosistem AiWhat hari ini dan nikmati kemudahan mengelola ratusan prospek secara otomatis.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="https://aiwhat.in/register" class="contained-button h-12 px-8 text-sm">Coba Gratis Sekarang</a>
                    <a href="{{{{ url('/aiwhat-crm') }}}}" class="outlined-button h-12 px-8 text-sm">Pelajari AiWhat CRM</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
"""
    
    with open(file_path, 'w', encoding='utf-8') as f:
        f.write(new_blade)
        
print("All blogs migrated successfully!")
