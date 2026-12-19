@if ($p->hasPages())
<nav class="pagination" aria-label="Pages">
    @if ($p->onFirstPage())<span class="off">← Previous</span>@else<a href="{{ $p->previousPageUrl() }}">← Previous</a>@endif
    <span class="on">{{ $p->currentPage() }} / {{ $p->lastPage() }}</span>
    @if ($p->hasMorePages())<a href="{{ $p->nextPageUrl() }}">Next →</a>@else<span class="off">Next →</span>@endif
</nav>
@endif
