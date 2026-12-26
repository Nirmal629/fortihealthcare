@php
  $activeSearch = trim((string) ($search ?? ''));
  $hasSearchFilter = $activeSearch !== '';
  $hasCategoryFilter = $categoryId !== '' && $categoryId !== null && is_numeric($categoryId);
  $hasDateFilter = !empty($startDate) && !empty($endDate);
  $hasMinOrdersFilter = $minOrders !== '' && $minOrders !== null && is_numeric($minOrders);
  $hasMinSalesFilter = $minSales !== '' && $minSales !== null && is_numeric($minSales);
  $currentSortKey = ($sortColumn ?? 'order_count') . ':' . strtoupper($sortDirection ?? 'DESC');
  $hasSortFilter = $currentSortKey !== 'order_count:DESC';
  $sortLabels = [
      'order_count:DESC' => 'Most Orders',
      'order_count:ASC'  => 'Fewest Orders',
      'total_sales:DESC' => 'Highest Sales',
      'total_sales:ASC'  => 'Lowest Sales',
  ];
  $activeFilterCount = ($hasSearchFilter ? 1 : 0)
      + ($hasCategoryFilter ? 1 : 0)
      + ($hasDateFilter ? 1 : 0)
      + ($hasMinOrdersFilter ? 1 : 0)
      + ($hasMinSalesFilter ? 1 : 0)
      + ($hasSortFilter ? 1 : 0);
  $activeStartYmd = $hasDateFilter ? \Carbon\Carbon::parse($startDate)->format('Y-m-d') : '';
  $activeEndYmd = $hasDateFilter ? \Carbon\Carbon::parse($endDate)->format('Y-m-d') : '';
  $activeDateLabel = $hasDateFilter
      ? \Carbon\Carbon::parse($startDate)->format('M d, Y') . ' - ' . \Carbon\Carbon::parse($endDate)->format('M d, Y')
      : '';
@endphp
<div>
  @if ($isDashboard)
    @if ($activeFilterCount > 0)
      <div class="d-flex filter-small justify-content-between align-items-center mb-2 flex-wrap gap-2 order-summary-toolbar top-customer-active-bar">
        <div class="d-flex align-items-center flex-wrap gap-2 order-summary-active-chips">
          @if ($hasSearchFilter)
            <span class="order-summary-filter-chip">
              <span>Search: <strong>{{ $activeSearch }}</strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="clearSearchFilter"
                title="Remove search filter" aria-label="Remove search filter">
                <i class="ri-close-line"></i>
              </button>
            </span>
          @endif

          @if ($hasCategoryFilter)
            <span class="order-summary-filter-chip">
              <span>Category: <strong>{{ $categories[(int) $categoryId] ?? 'Selected' }}</strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="clearCategoryFilter"
                title="Remove category filter" aria-label="Remove category filter">
                <i class="ri-close-line"></i>
              </button>
            </span>
          @endif

          @if ($hasDateFilter)
            <span class="order-summary-filter-chip">
              <span>Date: <strong>{{ $activeDateLabel }}</strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="clearDateFilter"
                title="Remove date filter" aria-label="Remove date filter">
                <i class="ri-close-line"></i>
              </button>
            </span>
          @endif

          @if ($hasMinOrdersFilter)
            <span class="order-summary-filter-chip">
              <span>Min Orders: <strong>{{ (int) $minOrders }}</strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="clearMinOrdersFilter"
                title="Remove min orders filter" aria-label="Remove min orders filter">
                <i class="ri-close-line"></i>
              </button>
            </span>
          @endif

          @if ($hasMinSalesFilter)
            <span class="order-summary-filter-chip">
              <span>Min Sales: <strong>{{ displayPrice((float) $minSales) }}</strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="clearMinSalesFilter"
                title="Remove min sales filter" aria-label="Remove min sales filter">
                <i class="ri-close-line"></i>
              </button>
            </span>
          @endif

          @if ($hasSortFilter)
            <span class="order-summary-filter-chip">
              <span>Sort: <strong>{{ $sortLabels[$currentSortKey] ?? $currentSortKey }}</strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="clearSortFilter"
                title="Reset sort order" aria-label="Reset sort order">
                <i class="ri-close-line"></i>
              </button>
            </span>
          @endif

          <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none px-1 py-0 order-summary-clear-all"
            wire:click="clearAllFilters">
            Clear All
          </button>
        </div>
      </div>
    @endif

    <span class="d-none" id="topSellingProductsFilterSync"
      data-count="{{ $activeFilterCount }}"
      data-search="{{ e($activeSearch) }}"
      data-category="{{ $hasCategoryFilter ? (int) $categoryId : '' }}"
      data-start="{{ $activeStartYmd }}"
      data-end="{{ $activeEndYmd }}"
      data-min-orders="{{ $hasMinOrdersFilter ? (int) $minOrders : '' }}"
      data-min-sales="{{ $hasMinSalesFilter ? e($minSales) : '' }}"
      data-sort="{{ e($currentSortKey) }}"></span>
  @else
    <div class="d-flex filter-small justify-content-end align-items-center mb-2 gap-2">
      <div class="d-flex me-2">
        <div class="input-group input-group-text font-14 bg-white" id="reportrange" wire:ignore>
          <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
          <span class=""></span>
        </div>
      </div>

      @include('livewire.includes.datatable-search')
    </div>

    @include('livewire.includes.datatable-pagecount')
  @endif

  <div class="table-responsive">
    <table class="table table-centered mb-0">
      <thead>
        <tr>
          <th>Sl.</th>
          <th>Category</th>
          <th>Variant Name</th>
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'sku',
              'displayName' => 'SKU',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'order_count',
              'displayName' => 'Order Count',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'total_sales',
              'displayName' => 'Total Sales',
          ])
        </tr>
      </thead>

      <tbody>
        @if (count($products) > 0)
          @foreach ($products as $product)
            @php
              $variant = $product->variant;
              if (!$variant || $variant == null) {
                  continue;
              }
              $mainProduct = $variant->product ?? null;
              $hashedID = Hashids::encode($variant->id);
            @endphp
            <tr id="row_{{ $hashedID }}" wire:key="top-selling-{{ $hashedID }}">
              <td class="">{{ $serialNumber++ }}</td>
              <td>{{ $mainProduct->category->title ?? 'N/A' }}</td>
              <td>{{ $variant->name }}</td>
              <td>{{ $variant->sku }}</td>
              <td>{{ $product->order_count }}</td>
              <td>{{ displayPrice($product->total_sales) }}</td>
            </tr>
          @endforeach
        @else
          <tr wire:key="no-top-selling-products-found">
            <td colspan="6">
              <div role="alert" class="alert alert-danger text-center text-danger mb-0">
                No Products Found
                @if ($isDashboard && $activeFilterCount > 0)
                  <button type="button" class="btn btn-sm btn-link text-primary fw-semibold p-0 ms-2 align-baseline"
                    wire:click="clearAllFilters">
                    Reset Filters
                  </button>
                @endif
              </div>
            </td>
          </tr>
        @endif
      </tbody>
    </table>
  </div>

  @if ($isDashboard)
    <div class="order-summary-table-footer">
      <div class="rows-per-page-wrap">
        <span>Rows per page</span>
        <select class="form-select rows-per-page-select w-auto" wire:model.live.delay="perPage">
          <option value="10">10</option>
          <option value="20">20</option>
          <option value="50">50</option>
          <option value="100">100</option>
        </select>
      </div>
      <div class="order-summary-pagination-wrap">
        @if ($products->total() > 0)
          {{ $products->links('vendor.livewire.bootstrap', ['scrollTo' => '.dashboard-top-selling-products']) }}
        @else
          <div class="modern-pagination-container">
            <div class="modern-pagination-info">Showing <strong>0</strong> results</div>
          </div>
        @endif
      </div>
    </div>

    <!-- Top Selling Products Filter Modal -->
    <div class="modal fade order-summary-filter-modal modules-filter-modal" id="topSellingProductsFilterModal" tabindex="-1"
      aria-labelledby="topSellingProductsFilterModalLabel" aria-hidden="true" wire:ignore.self>
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
          <div class="modal-header">
            <div class="d-flex align-items-center gap-2">
              <span class="order-summary-modal-icon">
                <i class="ri-filter-3-line"></i>
              </span>
              <div>
                <h5 class="modal-title mb-0" id="topSellingProductsFilterModalLabel">Filter Top Selling Products</h5>

              </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body" wire:ignore>
            <div class="mb-3">
              <div class="d-flex align-items-center justify-content-between mb-1">
                <label for="modalTopSellingSearch" class="form-label fw-semibold small text-secondary mb-0">Search Product / SKU</label>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                  id="clearModalTopSellingSearchBtn">
                  Clear Search
                </button>
              </div>
              <div class="input-group order-summary-modal-date-group modules-modal-search-group">
                <span class="input-group-text bg-transparent border-end-0 text-muted">
                  <i class="ri-search-line"></i>
                </span>
                <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                  id="modalTopSellingSearch" placeholder="Search by variant name, SKU, or category..." autocomplete="off">
              </div>
            </div>

            <div class="mb-3">
              <label for="modalTopSellingCategory" class="form-label fw-semibold small text-secondary mb-1">Category</label>
              <select class="form-select order-summary-modal-input" id="modalTopSellingCategory">
                <option value="">All Categories</option>
                @foreach ($categories as $catId => $catTitle)
                  <option value="{{ $catId }}">{{ $catTitle }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-3">
              <div class="d-flex align-items-center justify-content-between mb-1">
                <label for="modalTopSellingDateRange" class="form-label fw-semibold small text-secondary mb-0">Select Date</label>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                  id="clearModalTopSellingDateBtn">
                  Clear Date
                </button>
              </div>
              <div class="input-group order-summary-modal-date-group" id="modalTopSellingDateRange" role="button" tabindex="0">
                <span class="input-group-text bg-transparent border-end-0 text-muted">
                  <i class="mdi mdi-calendar-range"></i>
                </span>
                <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                  id="modalTopSellingDateDisplay" placeholder="Select date range" readonly style="cursor: pointer;">
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label for="modalTopSellingMinOrders" class="form-label fw-semibold small text-secondary mb-1">Min Order Count</label>
                <input type="number" min="1" step="1" class="form-control order-summary-modal-input"
                  id="modalTopSellingMinOrders" placeholder="e.g. 2">
              </div>
              <div class="col-sm-6">
                <label for="modalTopSellingMinSales" class="form-label fw-semibold small text-secondary mb-1">Min Total Sales</label>
                <input type="number" min="0" step="0.01" class="form-control order-summary-modal-input"
                  id="modalTopSellingMinSales" placeholder="e.g. 500">
              </div>
            </div>

            <div class="mb-1">
              <label for="modalTopSellingSort" class="form-label fw-semibold small text-secondary mb-1">Sort By</label>
              <select class="form-select order-summary-modal-input" id="modalTopSellingSort">
                <option value="order_count:DESC">Most Orders</option>
                <option value="order_count:ASC">Fewest Orders</option>
                <option value="total_sales:DESC">Highest Sales</option>
                <option value="total_sales:ASC">Lowest Sales</option>
              </select>
            </div>
          </div>

          <div class="modal-footer justify-content-between align-items-center">
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-reset-btn" id="resetTopSellingFiltersBtn">
              <i class="ri-refresh-line"></i>
              <span>Reset</span>
            </button>
            <div class="d-flex align-items-center gap-2">
              <button type="button" class="btn order-summary-modal-btn order-summary-modal-cancel-btn" data-bs-dismiss="modal">
                Cancel
              </button>
              <button type="button" class="btn order-summary-modal-btn order-summary-modal-apply-btn" id="applyTopSellingFiltersBtn">
                <i class="ri-check-line"></i>
                <span>Apply Filter</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  @else
    {{ $products->links('vendor.livewire.bootstrap') }}
  @endif
</div>

@if ($isDashboard)
  @push('component-scripts')
    <script>
      $(document).ready(function() {
        var modalEl = document.getElementById("topSellingProductsFilterModal");
        if (!modalEl) return;

        var searchInput = document.getElementById("modalTopSellingSearch");
        var clearSearchBtn = document.getElementById("clearModalTopSellingSearchBtn");
        var categorySelect = document.getElementById("modalTopSellingCategory");
        var dateDisplay = document.getElementById("modalTopSellingDateDisplay");
        var clearDateBtn = document.getElementById("clearModalTopSellingDateBtn");
        var minOrdersInput = document.getElementById("modalTopSellingMinOrders");
        var minSalesInput = document.getElementById("modalTopSellingMinSales");
        var sortSelect = document.getElementById("modalTopSellingSort");
        var applyBtn = document.getElementById("applyTopSellingFiltersBtn");
        var resetBtn = document.getElementById("resetTopSellingFiltersBtn");
        var $dateWrap = $("#modalTopSellingDateRange");

        var selectedStart = null;
        var selectedEnd = null;

        function syncHeaderFilterBadge() {
          var syncEl = document.getElementById("topSellingProductsFilterSync");
          var headerBtn = document.getElementById("openTopSellingProductsFilterBtn");
          var countEl = document.getElementById("topSellingProductsFilterCount");
          if (!syncEl || !headerBtn || !countEl) return;

          var count = parseInt(syncEl.dataset.count || "0", 10) || 0;
          headerBtn.classList.toggle("has-active-filters", count > 0);
          if (count > 0) {
            countEl.textContent = count;
            countEl.classList.remove("d-none");
          } else {
            countEl.textContent = "0";
            countEl.classList.add("d-none");
          }
        }

        function syncSearchClearVisibility() {
          if (!clearSearchBtn || !searchInput) return;
          clearSearchBtn.classList.toggle("d-none", searchInput.value.trim() === "");
        }

        function updateDateUi(start, end) {
          selectedStart = start ? start.clone() : null;
          selectedEnd = end ? end.clone() : null;
          if (selectedStart && selectedEnd) {
            if (dateDisplay) {
              dateDisplay.value = selectedStart.format("MMMM D, YYYY") + " - " + selectedEnd.format("MMMM D, YYYY");
            }
            if (clearDateBtn) clearDateBtn.classList.remove("d-none");
          } else {
            if (dateDisplay) dateDisplay.value = "";
            if (clearDateBtn) clearDateBtn.classList.add("d-none");
          }
        }

        function hideModal() {
          if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
          } else if (window.jQuery && typeof $(modalEl).modal === "function") {
            $(modalEl).modal("hide");
          }
        }

        function getLivewireComponent() {
          var rootEl = modalEl.closest("[wire\\:id]");
          if (rootEl && window.Livewire && typeof window.Livewire.find === "function") {
            return window.Livewire.find(rootEl.getAttribute("wire:id"));
          }
          return null;
        }

        if (window.jQuery && typeof $.fn.daterangepicker === "function" && $dateWrap.length) {
          $dateWrap.daterangepicker({
            autoUpdateInput: false,
            parentEl: "#topSellingProductsFilterModal",
            opens: "center",
            drops: "auto",
            maxDate: moment(),
            locale: {
              format: "YYYY-MM-DD",
              cancelLabel: "Clear"
            },
            ranges: {
              "Today": [moment(), moment()],
              "Yesterday": [moment().subtract(1, "days"), moment().subtract(1, "days")],
              "Last 7 Days": [moment().subtract(6, "days"), moment()],
              "Last 30 Days": [moment().subtract(29, "days"), moment()],
              "This Month": [moment().startOf("month"), moment().endOf("month")],
              "Last Month": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")],
              "This Year": [moment().startOf("year"), moment()]
            }
          }, function(start, end) {
            updateDateUi(start, end);
          });

          $dateWrap.on("apply.daterangepicker", function(ev, picker) {
            updateDateUi(picker.startDate, picker.endDate);
          });

          $dateWrap.on("cancel.daterangepicker", function() {
            updateDateUi(null, null);
          });
        }

        modalEl.addEventListener("show.bs.modal", function() {
          var syncEl = document.getElementById("topSellingProductsFilterSync");
          var curSearch = syncEl ? (syncEl.dataset.search || "") : "";
          var curCategory = syncEl ? (syncEl.dataset.category || "") : "";
          var curStart = syncEl ? (syncEl.dataset.start || "") : "";
          var curEnd = syncEl ? (syncEl.dataset.end || "") : "";
          var curMinOrders = syncEl ? (syncEl.dataset.minOrders || "") : "";
          var curMinSales = syncEl ? (syncEl.dataset.minSales || "") : "";
          var curSort = syncEl ? (syncEl.dataset.sort || "order_count:DESC") : "order_count:DESC";

          if (searchInput) searchInput.value = curSearch;
          if (categorySelect) categorySelect.value = curCategory;
          if (minOrdersInput) minOrdersInput.value = curMinOrders;
          if (minSalesInput) minSalesInput.value = curMinSales;
          if (sortSelect) sortSelect.value = curSort;
          syncSearchClearVisibility();

          if (curStart && curEnd && typeof moment === "function") {
            var s = moment(curStart, "YYYY-MM-DD");
            var e = moment(curEnd, "YYYY-MM-DD");
            updateDateUi(s, e);
            var pickerInst = $dateWrap.data("daterangepicker");
            if (pickerInst) {
              pickerInst.setStartDate(s);
              pickerInst.setEndDate(e);
            }
          } else {
            updateDateUi(null, null);
          }
        });

        modalEl.addEventListener("shown.bs.modal", function() {
          if (searchInput) searchInput.focus();
        });

        if (searchInput) {
          searchInput.addEventListener("input", syncSearchClearVisibility);
          searchInput.addEventListener("keydown", function(e) {
            if (e.key === "Enter") {
              e.preventDefault();
              if (applyBtn) applyBtn.click();
            }
          });
        }

        if (clearSearchBtn) {
          clearSearchBtn.addEventListener("click", function() {
            if (searchInput) {
              searchInput.value = "";
              searchInput.focus();
            }
            syncSearchClearVisibility();
          });
        }

        if (clearDateBtn) {
          clearDateBtn.addEventListener("click", function() {
            updateDateUi(null, null);
          });
        }

        if (applyBtn) {
          applyBtn.addEventListener("click", function() {
            var searchVal = searchInput ? searchInput.value.trim() : "";
            var categoryVal = categorySelect ? categorySelect.value : "";
            var startVal = selectedStart ? selectedStart.format("YYYY-MM-DD 00:00:00") : null;
            var endVal = selectedEnd ? selectedEnd.format("YYYY-MM-DD 23:59:59") : null;
            var minOrdersVal = minOrdersInput ? minOrdersInput.value.trim() : "";
            var minSalesVal = minSalesInput ? minSalesInput.value.trim() : "";
            var sortVal = sortSelect ? sortSelect.value : "order_count:DESC";

            var component = getLivewireComponent();
            if (component) {
              component.call("applyModalFilters", searchVal, categoryVal, startVal, endVal, minOrdersVal, minSalesVal, sortVal);
            }
            hideModal();
          });
        }

        if (resetBtn) {
          resetBtn.addEventListener("click", function() {
            if (searchInput) searchInput.value = "";
            if (categorySelect) categorySelect.value = "";
            if (minOrdersInput) minOrdersInput.value = "";
            if (minSalesInput) minSalesInput.value = "";
            if (sortSelect) sortSelect.value = "order_count:DESC";
            syncSearchClearVisibility();
            updateDateUi(null, null);

            var component = getLivewireComponent();
            if (component) {
              component.call("clearAllFilters");
            }
            hideModal();
          });
        }

        syncHeaderFilterBadge();

        if (window.Livewire && typeof window.Livewire.hook === "function") {
          window.Livewire.hook("morph.updated", function() {
            syncHeaderFilterBadge();
          });
        }

        var rootContainer = modalEl.closest("[wire\\:id]");
        if (rootContainer && typeof MutationObserver === "function") {
          var observer = new MutationObserver(function() {
            syncHeaderFilterBadge();
          });
          observer.observe(rootContainer, { childList: true, subtree: true, attributes: true });
        }
      });
    </script>
  @endpush
@endif
