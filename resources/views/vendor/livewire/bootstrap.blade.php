@php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
    JS
    : '';

$currentPage = (int) $paginator->currentPage();
$lastPage = (int) $paginator->lastPage();
$maxVisiblePages = 5;

if ($lastPage <= $maxVisiblePages) {
    $startPage = 1;
    $endPage = $lastPage;
} else {
    $startPage = max(1, min($currentPage - 3, $lastPage - ($maxVisiblePages - 1)));
    $endPage = min($lastPage, $startPage + ($maxVisiblePages - 1));
}
@endphp

<div>
  @if ($paginator->total() > 0)
    <div class="modern-pagination-container">
      <div class="modern-pagination-info">
        Showing <strong>{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</strong> of <strong>{{ $paginator->total() }}</strong> results
      </div>

      <div class="modern-pagination-right">
        <nav aria-label="Table pagination">
          <ul class="pagination mb-0 align-items-center" style="gap: 4px;">
            {{-- First Page Link (<<) --}}
            <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
              <button type="button" class="page-link modern-page-link" wire:click="gotoPage(1, '{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" {{ $paginator->onFirstPage() ? 'disabled' : '' }} aria-label="First">
                <span aria-hidden="true">&laquo;</span>
              </button>
            </li>

            {{-- Previous Page Link (<) --}}
            <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
              <button type="button" class="page-link modern-page-link" wire:click="previousPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" {{ $paginator->onFirstPage() ? 'disabled' : '' }} aria-label="Previous">
                <span aria-hidden="true">&lsaquo;</span>
              </button>
            </li>

            {{-- Pagination Elements (max 5 visible pages, sliding window) --}}
            @for ($page = $startPage; $page <= $endPage; $page++)
              <li class="page-item {{ $page == $currentPage ? 'active' : '' }}" wire:key="paginator-{{ $paginator->getPageName() }}-page-{{ $page }}">
                <button type="button" class="page-link modern-page-link" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}">
                  {{ $page }}
                </button>
              </li>
            @endfor

            {{-- Next Page Link (>) --}}
            <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
              <button type="button" class="page-link modern-page-link" wire:click="nextPage('{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" {{ $paginator->hasMorePages() ? '' : 'disabled' }} aria-label="Next">
                <span aria-hidden="true">&rsaquo;</span>
              </button>
            </li>

            {{-- Last Page Link (>>) --}}
            <li class="page-item {{ $paginator->currentPage() == $paginator->lastPage() ? 'disabled' : '' }}">
              <button type="button" class="page-link modern-page-link" wire:click="gotoPage({{ $paginator->lastPage() }}, '{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}" {{ $paginator->currentPage() == $paginator->lastPage() ? 'disabled' : '' }} aria-label="Last">
                <span aria-hidden="true">&raquo;</span>
              </button>
            </li>
          </ul>
        </nav>
      </div>
    </div>
  @endif
</div>
