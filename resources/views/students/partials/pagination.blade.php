@if ($paginator->hasPages())
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-gray-600">
            {{ __('Showing :first – :last of :total students', ['first' => $paginator->firstItem(), 'last' => $paginator->lastItem(), 'total' => $paginator->total()]) }}
        </p>

        @php
            $start = max($paginator->currentPage() - 2, 1);
            $end = min($start + 4, $paginator->lastPage());
            $start = max($end - 4, 1);
        @endphp

        <nav class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-300">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.75 19.5 12 12.75 18.75 6M11.25 19.5 4.5 12.75 11.25 6" /></svg>
                </span>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-300">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                </span>
            @else
                <a href="{{ $paginator->url(1) }}" class="flex h-9 w-9 items-center justify-center rounded-lg ring-1 ring-gray-300 text-gray-600 hover:bg-gray-50 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.75 19.5 12 12.75 18.75 6M11.25 19.5 4.5 12.75 11.25 6" /></svg>
                </a>
                <a href="{{ $paginator->previousPageUrl() }}" class="flex h-9 w-9 items-center justify-center rounded-lg ring-1 ring-gray-300 text-gray-600 hover:bg-gray-50 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
                </a>
            @endif

            @if ($start > 1)
                <a href="{{ $paginator->url(1) }}" class="flex h-9 w-9 items-center justify-center rounded-lg ring-1 ring-gray-300 text-gray-600 hover:bg-gray-50 transition">1</a>
                @if ($start > 2)
                    <span class="px-1 text-gray-400">&hellip;</span>
                @endif
            @endif

            @for ($page = $start; $page <= $end; $page++)
                @if ($page === $paginator->currentPage())
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-navy text-white text-sm font-semibold">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="flex h-9 w-9 items-center justify-center rounded-lg ring-1 ring-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">{{ $page }}</a>
                @endif
            @endfor

            @if ($end < $paginator->lastPage())
                @if ($end < $paginator->lastPage() - 1)
                    <span class="px-1 text-gray-400">&hellip;</span>
                @endif
                <a href="{{ $paginator->url($paginator->lastPage()) }}" class="flex h-9 w-9 items-center justify-center rounded-lg ring-1 ring-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">{{ $paginator->lastPage() }}</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="flex h-9 w-9 items-center justify-center rounded-lg ring-1 ring-gray-300 text-gray-600 hover:bg-gray-50 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </a>
                <a href="{{ $paginator->url($paginator->lastPage()) }}" class="flex h-9 w-9 items-center justify-center rounded-lg ring-1 ring-gray-300 text-gray-600 hover:bg-gray-50 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 4.5l7.5 7.5-7.5 7.5M12.75 4.5l7.5 7.5-7.5 7.5" /></svg>
                </a>
            @else
                <span class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-300">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </span>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-300">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 4.5l7.5 7.5-7.5 7.5M12.75 4.5l7.5 7.5-7.5 7.5" /></svg>
                </span>
            @endif
        </nav>
    </div>
@endif
