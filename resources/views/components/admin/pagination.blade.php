@props(['paginator'])

@if ($paginator->total() > 0)
    @php
        $current = $paginator->currentPage();
        $pages = $paginator->getUrlRange(max(1, $current - 2), min($paginator->lastPage(), $current + 2));
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-4 py-3 text-sm text-gray-600">
        <p>
            Menampilkan <span class="font-medium text-gray-900">{{ $paginator->firstItem() }}</span>
            &ndash; <span class="font-medium text-gray-900">{{ $paginator->lastItem() }}</span>
            dari <span class="font-medium text-gray-900">{{ $paginator->total() }}</span>
        </p>

        @if ($paginator->hasPages())
            <nav class="flex items-center gap-1" aria-label="Halaman">
                @if ($paginator->onFirstPage())
                    <span class="rounded-lg px-2.5 py-1.5 text-gray-300" aria-hidden="true">
                        <x-heroicon-o-chevron-left class="h-4 w-4" />
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
                        class="rounded-lg px-2.5 py-1.5 hover:bg-gray-100">
                        <x-heroicon-o-chevron-left class="h-4 w-4" />
                    </a>
                @endif

                @foreach ($pages as $page => $url)
                    <a href="{{ $url }}" @if ($page === $current) aria-current="page" @endif @class([
                        'rounded-lg px-3 py-1.5 font-medium',
                        'bg-brand-600 text-white' => $page === $current,
                        'hover:bg-gray-100' => $page !== $current,
                    ])>{{ $page }}</a>
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"
                        class="rounded-lg px-2.5 py-1.5 hover:bg-gray-100">
                        <x-heroicon-o-chevron-right class="h-4 w-4" />
                    </a>
                @else
                    <span class="rounded-lg px-2.5 py-1.5 text-gray-300" aria-hidden="true">
                        <x-heroicon-o-chevron-right class="h-4 w-4" />
                    </span>
                @endif
            </nav>
        @endif
    </div>
@endif