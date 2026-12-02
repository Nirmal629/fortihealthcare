@php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
    JS
    : '';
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

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled"><span class="page-link modern-page-link">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li class="page-item {{ $page == $paginator->currentPage() ? 'active' : '' }}">
                          <button type="button" class="page-link modern-page-link" wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')" x-on:click="{{ $scrollIntoViewJsSnippet }}">
                            {{ $page }}
                          </button>
                        </li>
                    @endforeach
                @endif
            @endforeach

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
