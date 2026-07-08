@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col md:flex-row items-center justify-between gap-6">
        
        <div class="text-sm text-secondaryText dark:text-gray-400">
            {!! __('Showing') !!}
            @if ($paginator->firstItem())
                <span class="font-bold text-bgDark1 dark:text-white">{{ $paginator->firstItem() }}</span>
                {!! __('to') !!}
                <span class="font-bold text-bgDark1 dark:text-white">{{ $paginator->lastItem() }}</span>
            @else
                {{ $paginator->count() }}
            @endif
            {!! __('of') !!}
            <span class="font-bold text-bgDark1 dark:text-white">{{ $paginator->total() }}</span>
            {!! __('results') !!}
        </div>

        <div class="flex items-center gap-2">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 dark:bg-white/5 text-gray-400 dark:text-gray-600 cursor-not-allowed">
                    <i class="fas fa-chevron-left text-sm"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-full bg-white dark:bg-bgDark1 shadow-[0_4px_10px_rgba(0,0,0,0.05)] text-bgDark1 dark:text-white hover:bg-primaryColor hover:text-white transition-all duration-300">
                    <i class="fas fa-chevron-left text-sm"></i>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="w-10 h-10 flex items-center justify-center text-gray-500">
                        {{ $element }}
                    </span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="w-10 h-10 flex items-center justify-center rounded-full bg-primaryColor text-white font-bold shadow-[0_4px_15px_rgba(251,191,36,0.3)]">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}" class="w-10 h-10 flex items-center justify-center rounded-full bg-white dark:bg-bgDark1 shadow-[0_4px_10px_rgba(0,0,0,0.05)] text-bgDark1 dark:text-white hover:bg-primaryColor hover:text-white font-medium transition-all duration-300">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="w-10 h-10 flex items-center justify-center rounded-full bg-white dark:bg-bgDark1 shadow-[0_4px_10px_rgba(0,0,0,0.05)] text-bgDark1 dark:text-white hover:bg-primaryColor hover:text-white transition-all duration-300">
                    <i class="fas fa-chevron-right text-sm"></i>
                </a>
            @else
                <span class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-100 dark:bg-white/5 text-gray-400 dark:text-gray-600 cursor-not-allowed">
                    <i class="fas fa-chevron-right text-sm"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
