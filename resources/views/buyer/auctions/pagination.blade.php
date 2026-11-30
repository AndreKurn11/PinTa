@if($paginator->hasPages())
    <div class="pagination">
        @if($paginator->previousPageUrl()) <a class="btn secondary" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a> @else <span></span> @endif
        <span class="muted">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if($paginator->nextPageUrl()) <a class="btn secondary" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a> @else <span></span> @endif
    </div>
@endif
