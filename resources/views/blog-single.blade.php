@extends('layouts.master')

@section('title', app()->getLocale() == 'en' && $article->title_en ? $article->title_en . ' - AiWhat' : $article->title . ' - AiWhat')
@section('meta_description', app()->getLocale() == 'en' && $article->meta_description_en ? $article->meta_description_en : $article->meta_description_id)
@section('meta_keywords', app()->getLocale() == 'en' && $article->meta_keywords_en ? $article->meta_keywords_en : $article->meta_keywords_id)
@section('og_image', url('/') . '/' . ($article->thumbnail ?? 'blog-1.png'))

@section('schema_markup')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ app()->getLocale() == 'en' && $article->title_en ? $article->title_en : $article->title }}",
  "description": "{{ app()->getLocale() == 'en' && $article->meta_description_en ? $article->meta_description_en : $article->meta_description_id }}",
  "image": "{{ url('/') }}/{{ $article->thumbnail ?? 'blog-1.png' }}",
  "author": {
    "@type": "Organization",
    "name": "AiWhat"
  },
  "publisher": {
    "@type": "Organization",
    "name": "AiWhat",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ url('/') }}/logonew.png"
    }
  },
  "datePublished": "{{ $article->published_at ? $article->published_at->toIso8601String() : now()->toIso8601String() }}"
}
</script>
@endsection

@section('content')
<div class="pt-32 pb-20 bg-white dark:bg-bgDark2 transition-colors duration-300">
    <div class="content-container">
        <div class="max-w-4xl mx-auto">
            
            <!-- Header -->
            <div class="text-center mb-12">
                <a href="{{ url('/blog') }}" class="inline-flex items-center gap-2 text-primaryColor font-bold text-sm mb-6 hover:gap-3 transition-all">
                    <i class="fas fa-arrow-left"></i> {{ __('Kembali ke Blog') }}
                </a>
                <h1 class="text-3xl md:text-5xl font-black mb-6 text-bgDark1 dark:text-white leading-tight">
                    {{ app()->getLocale() == 'en' && $article->title_en ? $article->title_en : $article->title }}
                </h1>
                
                @if(app()->getLocale() == 'en' && $article->meta_description_en)
                <p class="text-secondaryText text-lg md:text-xl">
                    {{ $article->meta_description_en }}
                </p>
                @elseif($article->meta_description_id)
                <p class="text-secondaryText text-lg md:text-xl">
                    {{ $article->meta_description_id }}
                </p>
                @endif
                
                @php
                    $wordCount = str_word_count(strip_tags($article->content_id ?? $article->content_en ?? ''));
                    $readingTime = ceil($wordCount / 200);
                    if($readingTime < 1) $readingTime = 1;
                @endphp
                <div class="mt-6 flex flex-wrap items-center justify-center gap-4 text-sm text-secondaryText">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-calendar"></i>
                        {{ $article->published_at ? $article->published_at->format('d M Y') : '' }}
                    </span>
                    <span class="flex items-center gap-2">
                        <i class="fas fa-tag"></i>
                        {{ $article->category ?? 'Blog' }}
                    </span>
                    <span class="flex items-center gap-2">
                        <i class="fas fa-eye"></i>
                        {{ $article->views }} Views
                    </span>
                    <span class="flex items-center gap-2 text-primaryColor font-medium" title="Estimasi Waktu Baca">
                        <i class="fas fa-clock"></i>
                        {{ $readingTime }} Menit baca
                    </span>
                </div>
            </div>

            <!-- Image Cover -->
            @if($article->thumbnail)
            <div class="mb-12 flex justify-center">
                <div class="rounded-3xl overflow-hidden shadow-2xl relative max-w-2xl w-full">
                    <img src="{{ url('/') }}/{{ $article->thumbnail }}" alt="{{ $article->title }}" class="w-full h-auto object-cover relative z-0">
                </div>
            </div>
            @endif

            <!-- Table of Contents -->
            <div id="toc-container" class="hidden mb-10 p-6 bg-gray-50 dark:bg-bgDark1 rounded-2xl border border-gray-100 dark:border-white/5 shadow-sm">
                <h3 class="text-xl font-bold mb-4 text-bgDark1 dark:text-white"><i class="fas fa-list-ul text-primaryColor mr-2"></i> Daftar Isi</h3>
                <ul id="toc-list" class="space-y-2 text-secondaryText m-0 p-0 list-none"></ul>
            </div>

            <!-- Content -->
            <div class="prose prose-lg dark:prose-invert max-w-none">
                <style>
                    /* Tailwind Prose Overrides for Blog */
                    .prose img { border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; object-fit: cover; margin-bottom: 2rem; }
                    .prose h2 { color: var(--tw-prose-headings); font-weight: 800; font-size: 1.8rem; margin-top: 3rem; margin-bottom: 1.5rem; }
                    .prose h3 { color: var(--tw-prose-headings); font-weight: 700; font-size: 1.5rem; margin-top: 2rem; margin-bottom: 1rem; }
                    .prose p { color: var(--tw-prose-body); line-height: 1.8; margin-bottom: 1.5rem; text-align: justify; }
                    .prose ul, .prose ol { margin-top: 1rem; margin-bottom: 1.5rem; padding-left: 1.5rem; }
                    .prose li { margin-bottom: 0.5rem; }
                    .prose a { color: #0284c7; text-decoration: none; font-weight: 600; border-bottom: 2px solid transparent; transition: all 0.3s; }
                    .prose a:hover { color: #0369a1; border-bottom-color: #0369a1; }
                    .prose strong { color: var(--tw-prose-bold); font-weight: 700; }
                    .prose blockquote { border-left-color: #10b981; background-color: rgba(16, 185, 129, 0.05); padding: 1.5rem; border-radius: 0 1rem 1rem 0; font-style: italic; color: var(--tw-prose-quotes); margin: 2rem 0; }
                    .dark .prose a { color: #38bdf8; }
                    .dark .prose a:hover { color: #7dd3fc; border-bottom-color: #7dd3fc; }
                    .dark .prose blockquote { background-color: rgba(16, 185, 129, 0.1); }
                </style>
                
                {!! app()->getLocale() == 'en' && $article->content_en ? $article->content_en : $article->content_id !!}
                
            </div>
            
            <!-- Share Buttons -->
            <div class="mt-12 flex flex-wrap items-center gap-4 pt-8 border-t border-gray-100 dark:border-white/10">
                <span class="font-bold text-bgDark1 dark:text-white">Bagikan artikel ini:</span>
                <a href="https://api.whatsapp.com/send?text={{ urlencode(url()->current()) }}" target="_blank" class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center hover:scale-110 transition-transform" title="Bagikan ke WhatsApp"><i class="fab fa-whatsapp text-lg"></i></a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:scale-110 transition-transform" title="Bagikan ke Facebook"><i class="fab fa-facebook-f text-lg"></i></a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}" target="_blank" class="w-10 h-10 rounded-full bg-sky-500 text-white flex items-center justify-center hover:scale-110 transition-transform" title="Bagikan ke Twitter/X"><i class="fab fa-twitter text-lg"></i></a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}" target="_blank" class="w-10 h-10 rounded-full bg-blue-700 text-white flex items-center justify-center hover:scale-110 transition-transform" title="Bagikan ke LinkedIn"><i class="fab fa-linkedin-in text-lg"></i></a>
            </div>

            <!-- Author Box -->
            <div class="mt-8 p-6 bg-gradient-to-r from-gray-50 to-white dark:from-bgDark1 dark:to-bgDark2 rounded-2xl border border-gray-100 dark:border-white/5 flex flex-col md:flex-row gap-6 items-center md:items-start shadow-sm">
                <div class="w-20 h-20 rounded-full overflow-hidden shrink-0 border-2 border-primaryColor/20 p-1">
                    <img src="{{ asset('assets/img/fotosony.png') }}" alt="SonyCRM" class="w-full h-full object-cover rounded-full bg-white">
                </div>
                <div class="text-center md:text-left">
                    <h4 class="text-lg font-bold text-bgDark1 dark:text-white mb-1">Ditulis oleh <a href="https://sonycrm.com" target="_blank" class="text-primaryColor hover:underline">SonyCRM</a></h4>
                    <p class="text-secondaryText text-sm leading-relaxed mb-3">SonyCRM membantu UMKM dan perusahaan mengelola layanan pelanggan serta WhatsApp marketing secara efektif. Tingkatkan loyalitas dan retensi pelanggan Anda tanpa harus menambah karyawan.</p>
                    <a href="https://sonycrm.com" target="_blank" class="inline-block text-xs font-semibold text-white bg-primaryColor px-4 py-2 rounded-lg hover:bg-green-600 transition-colors shadow-sm">Kunjungi Website Kami</a>
                </div>
            </div>

            <!-- Internal Links (SEO) -->
            @php
                $relatedArticles = \App\Models\BlogArticle::where('id', '!=', $article->id)
                                    ->inRandomOrder()
                                    ->limit(2)
                                    ->get();
            @endphp
            @if($relatedArticles->count() > 0)
            <div class="mt-12 p-6 bg-gray-50 dark:bg-bgDark1 rounded-2xl border border-gray-100 dark:border-white/5 shadow-sm">
                <h3 class="text-xl font-bold mb-4 text-bgDark1 dark:text-white"><i class="fas fa-link text-primaryColor mr-2"></i> {{ __('Baca Juga Terkait Topik Ini:') }}</h3>
                <ul class="space-y-3 m-0 p-0 list-none">
                    @foreach($relatedArticles as $related)
                    <li class="p-0">
                        <a href="{{ url('/blog/' . $related->slug) }}" class="text-primaryColor hover:text-green-600 font-semibold transition-colors flex items-start gap-2 no-underline border-b-0">
                            <i class="fas fa-check-circle mt-1 text-sm opacity-70 text-green-500"></i>
                            <span>{{ app()->getLocale() == 'en' && $related->title_en ? $related->title_en : $related->title }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <!-- Call to Action Banner -->
            <div class="mt-16 bg-gradient-to-br from-bgDark1 to-bgDark2 p-8 md:p-12 rounded-3xl text-center relative overflow-hidden shadow-2xl border border-white/10 group">
                <div class="absolute inset-0 bg-[url('/grid-pattern.svg')] opacity-20"></div>
                
                <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-r from-primaryColor/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <div class="relative z-10 max-w-2xl mx-auto">
                    <div class="w-16 h-16 bg-gradient-to-br from-primaryColor to-green-400 rounded-2xl flex items-center justify-center mx-auto mb-6 transform -rotate-6 shadow-lg">
                        <i class="fas fa-rocket text-2xl text-white"></i>
                    </div>
                    <h3 class="text-2xl md:text-3xl font-black text-white mb-4" style="color: #ffffff !important;">Siap Melesatkan Bisnis Anda?</h3>
                    <p class="text-white/80 mb-8 text-lg" style="color: #f8f9fa !important;">Bergabunglah dengan ratusan pengusaha sukses yang telah membuktikan kekuatan AiWhat. Mulai otomatisasi, kelola data, dan tingkatkan omzet Anda sekarang.</p>
                    <a href="https://aiwhat.in/login" class="inline-flex items-center gap-3 bg-gradient-to-r from-primaryColor to-green-500 text-white px-8 py-4 rounded-xl font-bold hover:scale-105 transition-all shadow-lg hover:shadow-primaryColor/30">
                        Coba Gratis Sekarang
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const content = document.querySelector('.prose');
        if(!content) return;
        const headings = content.querySelectorAll('h2, h3');
        const tocContainer = document.getElementById('toc-container');
        const tocList = document.getElementById('toc-list');
        
        if (headings.length > 0 && tocContainer && tocList) {
            tocContainer.classList.remove('hidden');
            headings.forEach((heading, index) => {
                // Ensure heading has an ID
                if (!heading.id) {
                    heading.id = 'heading-' + index;
                }
                
                const li = document.createElement('li');
                const a = document.createElement('a');
                a.href = '#' + heading.id;
                a.className = 'hover:text-primaryColor transition-colors flex items-center gap-2';
                a.innerHTML = '<i class="fas fa-chevron-right text-xs opacity-50"></i> <span>' + heading.textContent + '</span>';
                
                if (heading.tagName.toLowerCase() === 'h3') {
                    li.className = 'ml-5 pl-2 border-l border-gray-200 dark:border-white/10';
                    a.classList.replace('text-secondaryText', 'text-sm');
                }
                
                li.appendChild(a);
                tocList.appendChild(li);
            });
        }
    });
</script>
@endpush
@endsection
