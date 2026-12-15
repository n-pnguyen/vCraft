@if ($items->hasPages() || $items->currentPage() > 1)
    <nav class="workshop-directory__pagination" aria-label="Phân trang {{ $label }}">
        @if ($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">← Trang trước</a>@endif
        Trang {{ $items->currentPage() }} / {{ $items->lastPage() }}
        @if ($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Trang sau →</a>@endif
    </nav>
@endif
