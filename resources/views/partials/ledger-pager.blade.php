<div class="ledger-pager">
    @if($page->total())
        <span>Showing {{ $page->firstItem() ?? 0 }} to {{ $page->lastItem() ?? 0 }} of {{ $page->total() }}</span>
    @endif
    {{ $page->links('pagination::bootstrap-5') }}
</div>
