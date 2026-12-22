@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="inline-flex items-center gap-2">
        {{-- Tombol Sebelumnya (<) --}}
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}"
                  class="w-9 h-9 rounded-full border border-outline-variant bg-white text-outline-variant/70 inline-flex items-center justify-center cursor-not-allowed select-none">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('pagination.previous') }}"
               class="w-9 h-9 rounded-full border border-outline-variant bg-white text-outline hover:text-primary hover:border-secondary hover:bg-surface-container inline-flex items-center justify-center transition duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
        @endif

        {{-- Nomor Halaman --}}
        @foreach ($elements as $element)
            {{-- Tanda titik-titik (...) --}}
            @if (is_string($element))
                <span aria-disabled="true"
                      class="w-9 h-9 rounded-full text-outline inline-flex items-center justify-center text-sm font-semibold cursor-default select-none">
                    {{ $element }}
                </span>
            @endif

            {{-- Daftar Nomor Halaman --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page"
                              class="w-9 h-9 rounded-full bg-secondary-container text-primary font-bold text-sm inline-flex items-center justify-center select-none">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           class="w-9 h-9 rounded-full border border-transparent text-slate-500 hover:border-outline-variant hover:bg-surface-container hover:text-primary font-semibold text-sm inline-flex items-center justify-center transition duration-150"
                           aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Tombol Selanjutnya (>) --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('pagination.next') }}"
               class="w-9 h-9 rounded-full border border-outline-variant bg-white text-outline hover:text-primary hover:border-secondary hover:bg-surface-container inline-flex items-center justify-center transition duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        @else
            <span aria-disabled="true" aria-label="{{ __('pagination.next') }}"
                  class="w-9 h-9 rounded-full border border-outline-variant bg-white text-outline-variant/70 inline-flex items-center justify-center cursor-not-allowed select-none">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </span>
        @endif
    </nav>
@endif