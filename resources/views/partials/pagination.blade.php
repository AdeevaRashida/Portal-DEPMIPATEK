@if($paginator->hasPages())
<nav class="admin-pagination" aria-label="Navigasi halaman">
    @if($paginator->onFirstPage())
    <span class="admin-page-link" aria-disabled="true">Sebelumnya</span>
    @else
    <a href="{{ $paginator->previousPageUrl() }}" class="admin-page-link" rel="prev">Sebelumnya</a>
    @endif

    <span>Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

    @if($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" class="admin-page-link" rel="next">Berikutnya</a>
    @else
    <span class="admin-page-link" aria-disabled="true">Berikutnya</span>
    @endif
</nav>
@endif
