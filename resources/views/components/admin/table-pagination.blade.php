@props(['paginator'])

<div class="mt-3">
    <p class="small fw-semibold text-muted mb-2">Halaman {{ $paginator->currentPage() }}/{{ $paginator->lastPage() }}</p>
    {{ $paginator->links() }}
</div>
