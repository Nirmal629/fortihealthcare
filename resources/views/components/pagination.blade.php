@if ($pages->hasPages() || $pages->total() > 0)
  <div class="modern-pagination-container">
    <div class="modern-pagination-info">
      @if ($pages->total() > 0)
        Showing <strong>{{ $pages->firstItem() }}–{{ $pages->lastItem() }}</strong> of <strong>{{ $pages->total() }}</strong> results
      @else
        Showing <strong>0</strong> results
      @endif
    </div>

    <div class="modern-pagination-right">
      <nav aria-label="Table pagination">
        <ul class="pagination mb-0 align-items-center" style="gap: 4px;">
          {{-- First Page (<<) --}}
          <li class="page-item {{ $pages->onFirstPage() ? 'disabled' : '' }}">
            <a class="page-link modern-page-link" href="{{ $pages->url(1) }}" aria-label="First">
              <span aria-hidden="true">&laquo;</span>
            </a>
          </li>

          {{-- Previous Page (<) --}}
          <li class="page-item {{ $pages->onFirstPage() ? 'disabled' : '' }}">
            <a class="page-link modern-page-link" href="{{ $pages->previousPageUrl() }}" aria-label="Previous">
              <span aria-hidden="true">&lsaquo;</span>
            </a>
          </li>

          {{-- Page Numbers --}}
          @foreach ($pages->links()->elements as $element)
            @if (is_string($element))
              <li class="page-item disabled" aria-disabled="true">
                <span class="page-link modern-page-link">{{ $element }}</span>
              </li>
            @endif

            @if (is_array($element))
              @foreach ($element as $page => $url)
                <li class="page-item {{ $page == $pages->currentPage() ? 'active' : '' }}">
                  <a class="page-link modern-page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
              @endforeach
            @endif
          @endforeach

          {{-- Next Page (>) --}}
          <li class="page-item {{ $pages->hasMorePages() ? '' : 'disabled' }}">
            <a class="page-link modern-page-link" href="{{ $pages->nextPageUrl() }}" aria-label="Next">
              <span aria-hidden="true">&rsaquo;</span>
            </a>
          </li>

          {{-- Last Page (>>) --}}
          <li class="page-item {{ $pages->currentPage() == $pages->lastPage() ? 'disabled' : '' }}">
            <a class="page-link modern-page-link" href="{{ $pages->url($pages->lastPage()) }}" aria-label="Last">
              <span aria-hidden="true">&raquo;</span>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </div>
@endif
