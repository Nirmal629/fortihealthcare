@php
  $activeSearch = trim((string) ($search ?? ''));
  $hasSearchFilter = $activeSearch !== '';
  $hasStatusFilter = $status !== '' && $status !== null && is_numeric($status) && isset($orderStatus[(int) $status]);
  $hasDateFilter = !empty($startDate) && !empty($endDate);
  $currentSortKey = ($sortColumn ?? 'order_number') . ':' . strtoupper($sortDirection ?? 'DESC');
  $hasSortFilter = $currentSortKey !== 'order_number:DESC';
  $sortLabels = [
      'order_number:DESC'  => 'Order Number (Newest)',
      'order_number:ASC'   => 'Order Number (Oldest)',
      'created_at:DESC'    => 'Delivery Date (Newest)',
      'created_at:ASC'     => 'Delivery Date (Oldest)',
      'customer_name:ASC'  => 'Customer Name (A-Z)',
      'customer_name:DESC' => 'Customer Name (Z-A)',
      'order_status:ASC'   => 'Shipping Status',
  ];
  $activeFilterCount = ($hasSearchFilter ? 1 : 0)
      + ($hasStatusFilter ? 1 : 0)
      + ($hasDateFilter ? 1 : 0)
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

          @if ($hasStatusFilter)
            <span class="order-summary-filter-chip">
              <span>Status: <strong>{{ $orderStatus[(int) $status] }}</strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="clearStatusFilter"
                title="Remove status filter" aria-label="Remove status filter">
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

    <span class="d-none" id="shippingDeliveryFilterSync"
      data-count="{{ $activeFilterCount }}"
      data-search="{{ e($activeSearch) }}"
      data-status="{{ $hasStatusFilter ? (int) $status : '' }}"
      data-start="{{ $activeStartYmd }}"
      data-end="{{ $activeEndYmd }}"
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
      @php
        $canEdit = hasUserPermission('admin.orders.edit');
        $canDelete = hasUserPermission('admin.orders.delete');
      @endphp
      <thead>
        <tr>
          <th class="">Sl.</th>
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'customer_name',
              'displayName' => 'Customer Name',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'order_number',
              'displayName' => 'Order Number',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'order_status',
              'displayName' => 'Shipping Status',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'created_at',
              'displayName' => 'Delivery Date',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'shipping_address',
              'displayName' => 'Shipping Address',
          ])
        </tr>
      </thead>
      <tbody>
        @if (count($orders) > 0)
          @foreach ($orders as $order)
            @php $hashedID = Hashids::encode($order->id); @endphp
            <tr id="row_{{ $hashedID }}" wire:key="shipping-order-{{ $hashedID }}">
              <td class="">{{ $serialNumber++ }}</td>
              <td class="updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src="{{ userImageById('user', $order->user_id)['thumbnail'] }}" alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ userNameById('', $order->user_id) }}
                  </div>
                </div>
              </td>
              <td class="nowrap">
                <div class="d-flex justify-content-start align-items-center">
                  {{ $order->order_number }}
                </div>
              </td>
              <td class="">
                <div class="d-flex justify-content-start align-items-center">
                  <span class="badge {{ $statusColor[$order->order_status] ?? 'bg-secondary' }} text-white">
                    {{ $orderStatus[$order->order_status] ?? 'Unknown' }}
                  </span>
                </div>
              </td>
              <td class="updatedby">
                <span>{{ convertDateTimeHours($order->created_at) }}</span>
              </td>
              <td>
                @php
                  $shipping_address = json_decode($order->shipping_address);
                  $shipping_name    = data_get($shipping_address, 'name');
                  $shipping_addr    = data_get($shipping_address, 'address');
                  $shipping_phone   = data_get($shipping_address, 'phone');
                @endphp
                {{ $shipping_name }} <br>{{ $shipping_addr }} <br>{{ $shipping_phone }}
              </td>
            </tr>
          @endforeach
        @else
          <tr wire:key="no-shipping-orders-found">
            <td colspan="6" class="">
              <div role="alert" class="alert alert-danger text-center text-danger mb-0">
                No orders Found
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
        @if ($orders->total() > 0)
          {{ $orders->links('vendor.livewire.bootstrap', ['scrollTo' => '.dashboard-shipping-delivery']) }}
        @else
          <div class="modern-pagination-container">
            <div class="modern-pagination-info">Showing <strong>0</strong> results</div>
          </div>
        @endif
      </div>
    </div>

    <!-- Shipping & Delivery Filter Modal -->
    <div class="modal fade order-summary-filter-modal modules-filter-modal" id="shippingDeliveryFilterModal" tabindex="-1"
      aria-labelledby="shippingDeliveryFilterModalLabel" aria-hidden="true" wire:ignore.self>
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
          <div class="modal-header">
            <div class="d-flex align-items-center gap-2">
              <span class="order-summary-modal-icon">
                <i class="ri-filter-3-line"></i>
              </span>
              <div>
                <h5 class="modal-title mb-0" id="shippingDeliveryFilterModalLabel">Filter Shipping &amp; Delivery</h5>

              </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body" wire:ignore>
            <div class="mb-3">
              <div class="d-flex align-items-center justify-content-between mb-1">
                <label for="modalShippingSearch" class="form-label fw-semibold small text-secondary mb-0">Search Customer / Order</label>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                  id="clearModalShippingSearchBtn">
                  Clear Search
                </button>
              </div>
              <div class="input-group order-summary-modal-date-group modules-modal-search-group">
                <span class="input-group-text bg-transparent border-end-0 text-muted">
                  <i class="ri-search-line"></i>
                </span>
                <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                  id="modalShippingSearch" placeholder="Search by customer, order number, address..." autocomplete="off">
              </div>
            </div>

            <div class="mb-3">
              <label for="modalShippingStatus" class="form-label fw-semibold small text-secondary mb-1">Shipping Status</label>
              <select class="form-select order-summary-modal-input" id="modalShippingStatus">
                <option value="">All Statuses</option>
                @foreach ($orderStatus as $statusCode => $statusLabel)
                  <option value="{{ $statusCode }}">{{ $statusLabel }}</option>
                @endforeach
              </select>
            </div>

            <div class="mb-3">
              <div class="d-flex align-items-center justify-content-between mb-1">
                <label for="modalShippingDateRange" class="form-label fw-semibold small text-secondary mb-0">Select Date</label>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                  id="clearModalShippingDateBtn">
                  Clear Date
                </button>
              </div>
              <div class="input-group order-summary-modal-date-group" id="modalShippingDateRange" role="button" tabindex="0">
                <span class="input-group-text bg-transparent border-end-0 text-muted">
                  <i class="mdi mdi-calendar-range"></i>
                </span>
                <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                  id="modalShippingDateDisplay" placeholder="Select date range" readonly style="cursor: pointer;">
              </div>
            </div>

            <div class="mb-1">
              <label for="modalShippingSort" class="form-label fw-semibold small text-secondary mb-1">Sort By</label>
              <select class="form-select order-summary-modal-input" id="modalShippingSort">
                <option value="order_number:DESC">Order Number (Newest)</option>
                <option value="order_number:ASC">Order Number (Oldest)</option>
                <option value="created_at:DESC">Delivery Date (Newest)</option>
                <option value="created_at:ASC">Delivery Date (Oldest)</option>
                <option value="customer_name:ASC">Customer Name (A-Z)</option>
                <option value="customer_name:DESC">Customer Name (Z-A)</option>
                <option value="order_status:ASC">Shipping Status</option>
              </select>
            </div>
          </div>

          <div class="modal-footer justify-content-between align-items-center">
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-reset-btn" id="resetShippingFiltersBtn">
              <i class="ri-refresh-line"></i>
              <span>Reset</span>
            </button>
            <div class="d-flex align-items-center gap-2">
              <button type="button" class="btn order-summary-modal-btn order-summary-modal-cancel-btn" data-bs-dismiss="modal">
                Cancel
              </button>
              <button type="button" class="btn order-summary-modal-btn order-summary-modal-apply-btn" id="applyShippingFiltersBtn">
                <i class="ri-check-line"></i>
                <span>Apply Filter</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  @else
    {{ $orders->links('vendor.livewire.bootstrap') }}
  @endif
</div>

@if ($isDashboard)
  @push('component-scripts')
    <script>
      $(document).ready(function() {
        var modalEl = document.getElementById("shippingDeliveryFilterModal");
        if (!modalEl) return;

        var searchInput = document.getElementById("modalShippingSearch");
        var clearSearchBtn = document.getElementById("clearModalShippingSearchBtn");
        var statusSelect = document.getElementById("modalShippingStatus");
        var dateDisplay = document.getElementById("modalShippingDateDisplay");
        var clearDateBtn = document.getElementById("clearModalShippingDateBtn");
        var sortSelect = document.getElementById("modalShippingSort");
        var applyBtn = document.getElementById("applyShippingFiltersBtn");
        var resetBtn = document.getElementById("resetShippingFiltersBtn");
        var $dateWrap = $("#modalShippingDateRange");

        var selectedStart = null;
        var selectedEnd = null;

        function syncHeaderFilterBadge() {
          var syncEl = document.getElementById("shippingDeliveryFilterSync");
          var headerBtn = document.getElementById("openShippingDeliveryFilterBtn");
          var countEl = document.getElementById("shippingDeliveryFilterCount");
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
            parentEl: "#shippingDeliveryFilterModal",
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
          var syncEl = document.getElementById("shippingDeliveryFilterSync");
          var curSearch = syncEl ? (syncEl.dataset.search || "") : "";
          var curStatus = syncEl ? (syncEl.dataset.status || "") : "";
          var curStart = syncEl ? (syncEl.dataset.start || "") : "";
          var curEnd = syncEl ? (syncEl.dataset.end || "") : "";
          var curSort = syncEl ? (syncEl.dataset.sort || "order_number:DESC") : "order_number:DESC";

          if (searchInput) searchInput.value = curSearch;
          if (statusSelect) statusSelect.value = curStatus;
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
            var statusVal = statusSelect ? statusSelect.value : "";
            var startVal = selectedStart ? selectedStart.format("YYYY-MM-DD 00:00:00") : null;
            var endVal = selectedEnd ? selectedEnd.format("YYYY-MM-DD 23:59:59") : null;
            var sortVal = sortSelect ? sortSelect.value : "order_number:DESC";

            var component = getLivewireComponent();
            if (component) {
              component.call("applyModalFilters", searchVal, statusVal, startVal, endVal, sortVal);
            }
            hideModal();
          });
        }

        if (resetBtn) {
          resetBtn.addEventListener("click", function() {
            if (searchInput) searchInput.value = "";
            if (statusSelect) statusSelect.value = "";
            if (sortSelect) sortSelect.value = "order_number:DESC";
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
