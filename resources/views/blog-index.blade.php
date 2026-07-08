@extends('layouts.master')
@section('title', app()->getLocale() == 'en' ? 'AiWhat Blog - Digital Growth Ecosystem & AI Automation Insights' : 'Blog AiWhat - Insight Ekosistem Pertumbuhan Digital & Automasi AI')
@section('meta_description', app()->getLocale() == 'en' ? 'Collection of articles, tips, and tutorials on how to scale your business using an All-In-One Digital Growth Ecosystem, AI Automation, and CRM.' : 'Kumpulan artikel, tips, dan tutorial strategi eskalasi bisnis menggunakan All-In-One Digital Growth Ecosystem, Automasi AI, dan CRM terintegrasi.')
@section('content')
<!-- Hero Section -->
<section class="relative pt-32 pb-16 overflow-hidden bg-bgDark1 transition-colors duration-500 section-glow-amber">
    <div class="absolute inset-0 opacity-[0.03] dark:opacity-[0.05]"
        style="background-image: radial-gradient(#6366f1 1px, transparent 1px); background-size: 30px 30px;"></div>
    
    <div class="content-container relative z-10 text-center">
        <h1 class="text-4xl md:text-6xl font-black mb-6 text-white tracking-tighter">
            {{ app()->getLocale() == 'en' ? 'AiWhat' : 'Blog' }} <span class="text-primaryColor">{{ app()->getLocale() == 'en' ? 'Blog' : 'AiWhat' }}</span>
        </h1>
        <p class="text-secondaryText text-lg md:text-xl max-w-2xl mx-auto">
            {{ app()->getLocale() == 'en' ? 'Latest insights on Digital Growth Ecosystem, AI Automation, CRM, and cutting-edge business technology.' : 'Wawasan terbaru seputar Ekosistem Pertumbuhan Digital, Automasi AI, CRM, dan teknologi mutakhir untuk eskalasi bisnis.' }}
        </p>
    </div>
</section>

<!-- Blog Grid -->
<section class="py-16 bg-white dark:bg-bgDark2 transition-colors duration-500 min-h-screen">
    <div class="content-container">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $article)
            <div class="card-premium flex flex-col group {{ $article->slug == 'ramadhan-otomasi-whatsapp' ? 'border-primaryColor/50 shadow-[0_0_15px_rgba(251,191,36,0.3)]' : '' }}">
                <a href="{{ url('/blog/' . $article->slug) }}" class="block w-full h-52 relative overflow-hidden rounded-t-[27px]">
                    @php
                        $thumbnailUrl = str_starts_with($article->thumbnail, '/') || str_starts_with($article->thumbnail, 'http') 
                            ? $article->thumbnail 
                            : asset('assets/img/' . $article->thumbnail);
                    @endphp
                    <img loading="lazy" src="{{ $thumbnailUrl }}" alt="{{ $article->title }}"
                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </a>
                
                <div class="p-6 md:p-8 flex flex-col flex-grow bg-white dark:bg-transparent">
                    <span class="inline-block px-3 py-1 bg-primaryColor/10 text-primaryColor font-bold text-xs rounded-full self-start mb-4 uppercase tracking-wider">
                        {{ $article->category }}
                    </span>
                    
                    <a href="{{ url('/blog/' . $article->slug) }}" class="block mb-3">
                        <h2 class="text-xl font-bold text-bgDark1 dark:text-white leading-tight group-hover:text-primaryColor transition-colors line-clamp-2">
                            {{ app()->getLocale() == 'en' && $article->title_en ? $article->title_en : $article->title }}
                        </h2>
                    </a>
                    
                    <p class="text-secondaryText text-sm leading-relaxed mb-6 line-clamp-3">
                        {{ $article->excerpt }}
                    </p>
                    
                    <div class="mt-auto pt-4 border-t border-gray-100 dark:border-white/10">
                        <a href="{{ url('/blog/' . $article->slug) }}" class="text-sm font-bold text-primaryColor flex items-center gap-2 group-hover:gap-3 transition-all">
                            {{ app()->getLocale() == 'en' ? 'Read More' : 'Baca Selengkapnya' }} <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="mt-16 border-t border-gray-100 dark:border-white/10 pt-8">
            {{ $articles->links('components.blog-pagination') }}
        </div>
    </div>
</section>
@endsection
