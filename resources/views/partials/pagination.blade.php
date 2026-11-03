@if($paginator->hasPages())
<style>
    .pager{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding:16px 18px;font-size:13px;color:#52665f}
    .pager a,.pager .pg-off{padding:8px 14px;border:1px solid #e3e9ee;border-radius:9px;background:#fff;color:#075b46;font-weight:700;text-decoration:none}
    .pager .pg-off{color:#a0aaba;background:#f7f9fc}
    .pager a:hover{background:#e9fbf3}
    .pager-nav{display:flex;gap:8px;align-items:center}
</style>
<nav class="pager" aria-label="Pagination">
    <span>Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ number_format($paginator->total()) }}</span>
    <span class="pager-nav">
        @if($paginator->onFirstPage())<span class="pg-off">← Previous</span>@else<a href="{{ $paginator->previousPageUrl() }}">← Previous</a>@endif
        <span>Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
        @if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">Next →</a>@else<span class="pg-off">Next →</span>@endif
    </span>
</nav>
@endif