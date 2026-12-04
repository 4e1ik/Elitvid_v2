@props(['paginator'])

{{-- Пагинация по кадру «растения»: стрелки, номера, «…» --}}
@if ($paginator->hasPages())
    @php
        $last = $paginator->lastPage();
        $current = $paginator->currentPage();
        $pages = collect([1, $current - 1, $current, $current + 1, $last])
            ->filter(fn ($page) => $page >= 1 && $page <= $last)->unique()->sort()->values();
    @endphp
    <nav class="rd-pagination" aria-label="Страницы">
        @if ($paginator->onFirstPage())
            <span class="rd-pagination__arrow" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M13.3333 7.33333H5.22L8.94667 3.60667L8 2.66667L2.66667 8L8 13.3333L8.94 12.3933L5.22 8.66667H13.3333V7.33333Z" fill="currentColor"/></svg></span>
        @else
            <a class="rd-pagination__arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Предыдущая страница"><svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M13.3333 7.33333H5.22L8.94667 3.60667L8 2.66667L2.66667 8L8 13.3333L8.94 12.3933L5.22 8.66667H13.3333V7.33333Z" fill="currentColor"/></svg></a>
        @endif
        @foreach ($pages as $i => $page)
            @if ($i > 0 && $page - $pages[$i - 1] > 1)
                <span class="rd-pagination__gap" aria-hidden="true"><img src="{{ asset('/elitvid_assets/redesign/images/more-horiz.svg') }}" alt="" width="24" height="24"></span>
            @endif
            @if ($page === $current)
                <span class="rd-pagination__page is-current" aria-current="page">{{ $page }}</span>
            @else
                <a class="rd-pagination__page" href="{{ $paginator->url($page) }}">{{ $page }}</a>
            @endif
        @endforeach
        @if ($paginator->hasMorePages())
            <a class="rd-pagination__arrow" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Следующая страница"><svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 2.66667L7.06 3.60667L10.78 7.33333H2.66667V8.66667H10.78L7.06 12.3933L8 13.3333L13.3333 8L8 2.66667Z" fill="currentColor"/></svg></a>
        @else
            <span class="rd-pagination__arrow" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 2.66667L7.06 3.60667L10.78 7.33333H2.66667V8.66667H10.78L7.06 12.3933L8 13.3333L13.3333 8L8 2.66667Z" fill="currentColor"/></svg></span>
        @endif
    </nav>
@endif
