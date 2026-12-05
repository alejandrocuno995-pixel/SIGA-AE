@if ($paginator->hasPages())
    <div class="pagination-wrap">
        <nav role="navigation" aria-label="Paginación">
            <div>
                Mostrando {{ $paginator->firstItem() }} a {{ $paginator->lastItem() }}
                de {{ $paginator->total() }} registros
            </div>

            <div>
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true">&lsaquo;</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Anterior">&lsaquo;</a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Siguiente">&rsaquo;</a>
                @else
                    <span aria-disabled="true">&rsaquo;</span>
                @endif
            </div>
        </nav>
    </div>
@endif
