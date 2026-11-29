@if($pages->hasPages())
    <div class="auction-pages">
        @if($pages->previousPageUrl())
            <a class="btn" href="{{ $pages->previousPageUrl() }}">Sebelumnya</a>
        @else
            <span></span>
        @endif
        <span>Halaman {{ $pages->currentPage() }} / {{ $pages->lastPage() }}</span>
        @if($pages->nextPageUrl())
            <a class="btn" href="{{ $pages->nextPageUrl() }}">Berikutnya</a>
        @else
            <span></span>
        @endif
    </div>
@endif
