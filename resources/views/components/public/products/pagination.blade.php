@if ($paginator->hasPages())
    <nav class="product-pagination" aria-label="Navigasi halaman produk">
        @if ($paginator->onFirstPage())
            <span class="pagination-arrow" aria-disabled="true">&lt; Sebelumnya</span>
        @else
            <a class="pagination-arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                &lt; Sebelumnya
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pagination-ellipsis" aria-hidden="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span class="pagination-number active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="pagination-number" href="{{ $url }}" aria-label="Halaman {{ $page }}">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pagination-arrow" href="{{ $paginator->nextPageUrl() }}" rel="next">
                Selanjutnya &gt;
            </a>
        @else
            <span class="pagination-arrow" aria-disabled="true">Selanjutnya &gt;</span>
        @endif
    </nav>
@endif
