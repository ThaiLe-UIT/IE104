@if ($paginator->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $paginator->links() }}
    </div>
@endif
