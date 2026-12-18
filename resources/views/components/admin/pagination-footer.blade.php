@props(['paginator'])

<div class="mt-3">
    @if($paginator->hasPages())
        {{ $paginator->links() }}
    @elseif($paginator->total() > 0)
        <div class="small text-muted">
            Showing <span class="fw-semibold">{{ $paginator->firstItem() }}</span>
            to <span class="fw-semibold">{{ $paginator->lastItem() }}</span>
            of <span class="fw-semibold">{{ $paginator->total() }}</span>
            results
        </div>
    @endif
</div>
