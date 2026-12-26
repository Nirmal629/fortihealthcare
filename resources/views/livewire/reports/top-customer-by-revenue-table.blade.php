@php
  $activeSearch = trim((string) ($search ?? ''));
  $hasSearchFilter = $activeSearch !== '';
  $hasDateFilter = !empty($startDate) && !empty($endDate);
  $hasMinAmountFilter = $minAmount !== '' && $minAmount !== null && is_numeric($minAmount);
  $hasMinOrdersFilter = $minOrders !== '' && $minOrders !== null && is_numeric($minOrders);
  $currentSortKey = ($sortColumn ?? 'total_order_amount') . ':' . strtoupper($sortDirection ?? 'DESC');
  $hasSortFilter = $currentSortKey !== 'total_order_amount:DESC';
  $sortLabels = [
      'total_order_amount:DESC' => 'Highest Revenue',
      'total_order_amount:ASC'  => 'Lowest Revenue',
      'order_count:DESC'        => 'Most Orders',
      'order_count:ASC'         => 'Fewest Orders',
      'user_name:ASC'           => 'Customer Name (A-Z)',
      'user_name:DESC'          => 'Customer Name (Z-A)',
  ];
  $activeFilterCount = ($hasSearchFilter ? 1 : 0)
      + ($hasDateFilter ? 1 : 0)
      + ($hasMinAmountFilter ? 1 : 0)
      + ($hasMinOrdersFilter ? 1 : 0)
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
                            <span>Customer: <strong>{{ $activeSearch }}</strong></span>
                            <button type="button" class="order-summary-chip-clear" wire:click="clearSearchFilter"
                                title="Remove customer search" aria-label="Remove customer search">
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

                    @if ($hasMinAmountFilter)
                        <span class="order-summary-filter-chip">
                            <span>Min Amount: <strong>{{ displayPrice((float) $minAmount) }}</strong></span>
                            <button type="button" class="order-summary-chip-clear" wire:click="clearMinAmountFilter"
                                title="Remove min amount filter" aria-label="Remove min amount filter">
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

        <span class="d-none" id="topCustomerRevenueFilterSync"
            data-count="{{ $activeFilterCount }}"
            data-search="{{ e($activeSearch) }}"
            data-start="{{ $activeStartYmd }}"
            data-end="{{ $activeEndYmd }}"
            data-min-amount="{{ $hasMinAmountFilter ? e($minAmount) : '' }}"
            data-min-orders="{{ $hasMinOrdersFilter ? (int) $minOrders : '' }}"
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
                    @include('livewire.includes.datatable-header-sort', [
                        'colName' => 'user_name',
                        'displayName' => 'Customer Name',
                    ])
                    @include('livewire.includes.datatable-header-sort', [
                        'colName' => 'total_order_amount',
                        'displayName' => 'Order Amount',
                    ])
                    @include('livewire.includes.datatable-header-sort', [
                        'colName' => 'order_count',
                        'displayName' => 'Order Count',
                    ])
                </tr>
            </thead>

            <tbody>
                @if (count($customers) > 0)
                    @foreach ($customers as $customer)
                        <tr id="row_{{ $customer->user_id }}" wire:key="top-customer-{{ $customer->user_id }}">
                            <td>{{ $serialNumber++ }}</td>
                            <td>
                                <a href="{{ route('admin.reports.customer-order-list', ['user_id' => Hashids::encode($customer->user_id)]) }}">{{ $customer->user_name }}</a>
                            </td>
                            <td>{{ displayPrice($customer->total_order_amount) }}</td>
                            <td>{{ $customer->order_count }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr wire:key="no-top-customers-found">
                        <td colspan="4">
                            <div role="alert" class="alert alert-danger text-center text-danger mb-0">
                                No Customers Found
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
                @if ($customers->total() > 0)
                    {{ $customers->links('vendor.livewire.bootstrap', ['scrollTo' => '.dashboard-top-customer-revenue']) }}
                @else
                    <div class="modern-pagination-container">
                        <div class="modern-pagination-info">Showing <strong>0</strong> results</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Top Customer Revenue Filter Modal -->
        <div class="modal fade order-summary-filter-modal modules-filter-modal" id="topCustomerRevenueFilterModal" tabindex="-1"
            aria-labelledby="topCustomerRevenueFilterModalLabel" aria-hidden="true" wire:ignore.self>
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg">
                    <div class="modal-header">
                        <div class="d-flex align-items-center gap-2">
                            <span class="order-summary-modal-icon">
                                <i class="ri-filter-3-line"></i>
                            </span>
                            <div>
                                <h5 class="modal-title mb-0" id="topCustomerRevenueFilterModalLabel">Filter Top Customer Revenue</h5>
                                <!-- <p class="text-muted small mb-0">Filter customers by name, date range, revenue, orders, and sort order</p> -->
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body" wire:ignore>
                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label for="modalTopCustomerSearch" class="form-label fw-semibold small text-secondary mb-0">Search Customer</label>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                                    id="clearModalTopCustomerSearchBtn">
                                    Clear Search
                                </button>
                            </div>
                            <div class="input-group order-summary-modal-date-group modules-modal-search-group">
                                <span class="input-group-text bg-transparent border-end-0 text-muted">
                                    <i class="ri-search-line"></i>
                                </span>
                                <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                                    id="modalTopCustomerSearch" placeholder="Search by customer name..." autocomplete="off">
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <label for="modalTopCustomerDateRange" class="form-label fw-semibold small text-secondary mb-0">Select Date</label>
                                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                                    id="clearModalTopCustomerDateBtn">
                                    Clear Date
                                </button>
                            </div>
                            <div class="input-group order-summary-modal-date-group" id="modalTopCustomerDateRange" role="button" tabindex="0">
                                <span class="input-group-text bg-transparent border-end-0 text-muted">
                                    <i class="mdi mdi-calendar-range"></i>
                                </span>
                                <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                                    id="modalTopCustomerDateDisplay" placeholder="Select date range" readonly style="cursor: pointer;">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label for="modalTopCustomerMinAmount" class="form-label fw-semibold small text-secondary mb-1">Min Order Amount</label>
                                <input type="number" min="0" step="0.01" class="form-control order-summary-modal-input"
                                    id="modalTopCustomerMinAmount" placeholder="e.g. 500">
                            </div>
                            <div class="col-sm-6">
                                <label for="modalTopCustomerMinOrders" class="form-label fw-semibold small text-secondary mb-1">Min Order Count</label>
                                <input type="number" min="1" step="1" class="form-control order-summary-modal-input"
                                    id="modalTopCustomerMinOrders" placeholder="e.g. 2">
                            </div>
                        </div>

                        <div class="mb-1">
                            <label for="modalTopCustomerSort" class="form-label fw-semibold small text-secondary mb-1">Sort By</label>
                            <select class="form-select order-summary-modal-input" id="modalTopCustomerSort">
                                <option value="total_order_amount:DESC">Highest Revenue</option>
                                <option value="total_order_amount:ASC">Lowest Revenue</option>
                                <option value="order_count:DESC">Most Orders</option>
                                <option value="order_count:ASC">Fewest Orders</option>
                                <option value="user_name:ASC">Customer Name (A-Z)</option>
                                <option value="user_name:DESC">Customer Name (Z-A)</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer justify-content-between align-items-center">
                        <button type="button" class="btn order-summary-modal-btn order-summary-modal-reset-btn" id="resetTopCustomerFiltersBtn">
                            <i class="ri-refresh-line"></i>
                            <span>Reset</span>
                        </button>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn order-summary-modal-btn order-summary-modal-cancel-btn" data-bs-dismiss="modal">
                                Cancel
                            </button>
                            <button type="button" class="btn order-summary-modal-btn order-summary-modal-apply-btn" id="applyTopCustomerFiltersBtn">
                                <i class="ri-check-line"></i>
                                <span>Apply Filter</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{ $customers->links('vendor.livewire.bootstrap') }}
    @endif
</div>

@if ($isDashboard)
    @push('component-scripts')
        <script>
            $(document).ready(function() {
                var modalEl = document.getElementById("topCustomerRevenueFilterModal");
                if (!modalEl) return;

                var searchInput = document.getElementById("modalTopCustomerSearch");
                var clearSearchBtn = document.getElementById("clearModalTopCustomerSearchBtn");
                var dateDisplay = document.getElementById("modalTopCustomerDateDisplay");
                var clearDateBtn = document.getElementById("clearModalTopCustomerDateBtn");
                var minAmountInput = document.getElementById("modalTopCustomerMinAmount");
                var minOrdersInput = document.getElementById("modalTopCustomerMinOrders");
                var sortSelect = document.getElementById("modalTopCustomerSort");
                var applyBtn = document.getElementById("applyTopCustomerFiltersBtn");
                var resetBtn = document.getElementById("resetTopCustomerFiltersBtn");
                var $dateWrap = $("#modalTopCustomerDateRange");

                var selectedStart = null;
                var selectedEnd = null;

                function syncHeaderFilterBadge() {
                    var syncEl = document.getElementById("topCustomerRevenueFilterSync");
                    var headerBtn = document.getElementById("openTopCustomerRevenueFilterBtn");
                    var countEl = document.getElementById("topCustomerRevenueFilterCount");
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
                        parentEl: "#topCustomerRevenueFilterModal",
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
                    var syncEl = document.getElementById("topCustomerRevenueFilterSync");
                    var curSearch = syncEl ? (syncEl.dataset.search || "") : "";
                    var curStart = syncEl ? (syncEl.dataset.start || "") : "";
                    var curEnd = syncEl ? (syncEl.dataset.end || "") : "";
                    var curMinAmount = syncEl ? (syncEl.dataset.minAmount || "") : "";
                    var curMinOrders = syncEl ? (syncEl.dataset.minOrders || "") : "";
                    var curSort = syncEl ? (syncEl.dataset.sort || "total_order_amount:DESC") : "total_order_amount:DESC";

                    if (searchInput) searchInput.value = curSearch;
                    if (minAmountInput) minAmountInput.value = curMinAmount;
                    if (minOrdersInput) minOrdersInput.value = curMinOrders;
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
                        var startVal = selectedStart ? selectedStart.format("YYYY-MM-DD 00:00:00") : null;
                        var endVal = selectedEnd ? selectedEnd.format("YYYY-MM-DD 23:59:59") : null;
                        var minAmountVal = minAmountInput ? minAmountInput.value.trim() : "";
                        var minOrdersVal = minOrdersInput ? minOrdersInput.value.trim() : "";
                        var sortVal = sortSelect ? sortSelect.value : "total_order_amount:DESC";

                        var component = getLivewireComponent();
                        if (component) {
                            component.call("applyModalFilters", searchVal, startVal, endVal, minAmountVal, minOrdersVal, sortVal);
                        }
                        hideModal();
                    });
                }

                if (resetBtn) {
                    resetBtn.addEventListener("click", function() {
                        if (searchInput) searchInput.value = "";
                        if (minAmountInput) minAmountInput.value = "";
                        if (minOrdersInput) minOrdersInput.value = "";
                        if (sortSelect) sortSelect.value = "total_order_amount:DESC";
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
