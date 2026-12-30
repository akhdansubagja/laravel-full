@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="page-link" style="opacity:0.5;cursor:default;">&laquo; Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="page-link">&laquo; Prev</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-link" style="border-color:transparent;background:transparent;">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-link is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="page-link">Next &raquo;</a>
        @else
            <span class="page-link" style="opacity:0.5;cursor:default;">Next &raquo;</span>
        @endif
    </nav>
@endif
