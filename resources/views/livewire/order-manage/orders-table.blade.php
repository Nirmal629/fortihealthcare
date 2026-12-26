@php
  $activeSearch = trim((string) ($search ?? ''));
  $hasSearchFilter = $activeSearch !== '';
  $hasStatusFilter = $status !== null && $status !== '';
  $hasDateFilter = !empty($startDate) && !empty($endDate);
  $currentSortKey = ($sortColumn ?? 'created_at') . ':' . strtoupper($sortDirection ?? 'DESC');
  $hasSortFilter = $currentSortKey !== 'created_at:DESC';
  $sortLabels = [
      'created_at:DESC'   => 'Purchase Date (Newest)',
      'created_at:ASC'    => 'Purchase Date (Oldest)',
      'net_total:DESC'    => 'Amount (Highest)',
      'net_total:ASC'     => 'Amount (Lowest)',
      'order_number:DESC' => 'Order Number (DESC)',
      'order_number:ASC'  => 'Order Number (ASC)',
  ];
  $activeFilterCount = ($hasSearchFilter ? 1 : 0)
      + ($hasStatusFilter ? 1 : 0)
      + ($hasDateFilter ? 1 : 0)
      + ($hasSortFilter ? 1 : 0);
  $activeStatusHash = $hasStatusFilter ? Hashids::encode((int) $status) : '';
  $activeStartYmd = $hasDateFilter ? \Carbon\Carbon::parse($startDate)->format('Y-m-d') : '';
  $activeEndYmd = $hasDateFilter ? \Carbon\Carbon::parse($endDate)->format('Y-m-d') : '';
  $activeDateLabel = $hasDateFilter
    ? \Carbon\Carbon::parse($startDate)->format('M d, Y') . ' - ' . \Carbon\Carbon::parse($endDate)->format('M d, Y')
    : '';
@endphp
<div>
  @if (!$isDashboard)
    <div class="d-flex filter-small justify-content-between align-items-center modules-table-toolbar">
      <div class="modules-filter-left">
        <button type="button"
          class="btn order-summary-filter-btn modules-filter-trigger-btn {{ $activeFilterCount > 0 ? 'has-active-filters' : '' }}"
          id="openOrderSummaryFilterBtn"
          data-bs-toggle="modal"
          data-bs-target="#orderSummaryFilterModal">
          <i class="ri-filter-3-line"></i>
          <span>Filter</span>
          @if ($activeFilterCount > 0)
            <span class="order-summary-filter-count">{{ $activeFilterCount }}</span>
          @endif
        </button>
  @endif
  @if ($activeFilterCount > 0)
    <div class="{{ $isDashboard ? 'd-flex filter-small justify-content-between align-items-center mb-2 flex-wrap gap-2 order-summary-toolbar top-customer-active-bar' : '' }}">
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
            <span>Status: <strong>{{ $orderStatus[(int) $status] ?? 'Unknown' }}</strong></span>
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

  <span class="d-none" id="orderSummaryFilterSync"
    data-count="{{ $activeFilterCount }}"
    data-search="{{ e($activeSearch) }}"
    data-status="{{ $activeStatusHash }}"
    data-start="{{ $activeStartYmd }}"
    data-end="{{ $activeEndYmd }}"
    data-sort="{{ e($currentSortKey) }}"></span>
  @if (!$isDashboard)
      </div>

      <div class="modules-filter-right">
        <div class="dropdown modules-more-dropdown" wire:ignore>
          <button type="button" class="modern-btn-outline dropdown-toggle arrow-none" id="modulesMoreActions"
            data-bs-toggle="dropdown" aria-expanded="false" title="More Options">
            <i class="mdi mdi-dots-vertical"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="modulesMoreActions">
            @if (hasUserPermission('admin.orders.export'))
              <a href="javascript:void(0);" class="dropdown-item" onclick="exportOrdersCSV(true)">
                Export Visible to CSV
              </a>
              <a href="javascript:void(0);" class="dropdown-item" onclick="exportOrdersCSV(false)">
                Export All to CSV
              </a>
            @else
              <a href="javascript:void(0);" class="dropdown-item disabled-link">Export Visible to CSV</a>
              <a href="javascript:void(0);" class="dropdown-item disabled-link">Export All to CSV</a>
            @endif
          </div>
        </div>
      </div>
    </div>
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
          <th class="">Action</th>
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'created_at',
              'displayName' => 'Purchase Date',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'order_number',
              'displayName' => 'Order Number',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'order_status',
              'displayName' => 'Status',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'order_total',
              'displayName' => 'Amount',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'user_id',
              'displayName' => 'Customer',
          ])
          <th class="">Email</th>

          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'payment_method',
              'displayName' => 'Payment Method',
          ])

        </tr>
      </thead>
      <tbody>
        @php $sl = 1; @endphp
        @if (count($orders) > 0)
          @foreach ($orders as $order)
            @php $hashedID = Hashids::encode($order->id); @endphp
            <tr id="row_{{ $hashedID }}">
              <td class="">{{ $serialNumber++ }}</td>
              <td class="table-action ">
                <div class="d-flex">
                  <a href="{{ $canEdit ? route('admin.orders.edit', $hashedID) : 'javascript:void(0);' }}"
                    class="action-icon text-info {{ $canEdit ? '' : 'disabled-link' }}" title="Edit">
                    <i class="ri-pencil-line"></i>
                  </a>
                </div>
              </td>
              <td class="">{{ convertDate($order->created_at) }}</td>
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
              <td class="">{{ displayPrice($order->net_total) }}</td>
              <td class="nowrap">{{ userNameById('', $order->user_id) }}</td>
              <td class="">{{ $order->user->email ?? (optional(userDetailById('', $order->user_id))->email ?? 'N/A') }}</td>
              <td class="">{{ $order->payment_method_display }}</td>
            </tr>
          @endforeach
        @else
          <tr wire:key="orders-empty-row">
            <td colspan="9" class="">
              <div role="alert" class="alert alert-danger text-center text-danger mb-0">
                No orders Found
                @if ($activeFilterCount > 0)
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
        {{ $orders->links('vendor.livewire.bootstrap', ['scrollTo' => $isDashboard ? '.dashboard-order-summary' : '.modules-list-page']) }}
      @else
        <div class="modern-pagination-container">
          <div class="modern-pagination-info">Showing <strong>0</strong> results</div>
        </div>
      @endif
    </div>
  </div>

  <div class="modal fade order-summary-filter-modal modules-filter-modal" id="orderSummaryFilterModal" tabindex="-1"
    aria-labelledby="orderSummaryFilterModalLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content shadow-lg">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="order-summary-modal-icon">
              <i class="ri-filter-3-line"></i>
            </span>
            <div>
              <h5 class="modal-title mb-0" id="orderSummaryFilterModalLabel">{{ $isDashboard ? 'Filter Order Summary' : 'Filter Orders' }}</h5>

            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" wire:ignore>
          <div class="mb-3">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalOrderSearch" class="form-label fw-semibold small text-secondary mb-0">Search Order / Customer</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalOrderSearchBtn">
                Clear Search
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group modules-modal-search-group">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="ri-search-line"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalOrderSearch" placeholder="Search by order number, customer, email..." autocomplete="off">
            </div>
          </div>

          <div class="mb-3">
            <label for="modalOrderStatus" class="form-label fw-semibold small text-secondary mb-1">Filter by Status</label>
            <select class="form-select order-summary-modal-input" id="modalOrderStatus">
              <option value="">All Statuses</option>
              @foreach ($orderStatus as $key => $statusLabel)
                <option value="{{ Hashids::encode($key) }}">
                  {{ $statusLabel }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalOrderDateRange" class="form-label fw-semibold small text-secondary mb-0">Select Date</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalOrderDateBtn">
                Clear Date
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group" id="modalOrderDateRange" role="button" tabindex="0">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="mdi mdi-calendar-range"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalOrderDateDisplay" placeholder="Select date range" readonly style="cursor: pointer;">
            </div>
          </div>

          <div class="mb-1">
            <label for="modalOrderSort" class="form-label fw-semibold small text-secondary mb-1">Sort By</label>
            <select class="form-select order-summary-modal-input" id="modalOrderSort">
              <option value="created_at:DESC">Purchase Date (Newest)</option>
              <option value="created_at:ASC">Purchase Date (Oldest)</option>
              <option value="net_total:DESC">Amount (Highest)</option>
              <option value="net_total:ASC">Amount (Lowest)</option>
              <option value="order_number:DESC">Order Number (DESC)</option>
              <option value="order_number:ASC">Order Number (ASC)</option>
            </select>
          </div>
        </div>

        <div class="modal-footer justify-content-between align-items-center" wire:ignore>
          <button type="button" class="btn order-summary-modal-btn order-summary-modal-reset-btn" id="resetOrderSummaryFiltersBtn">
            <i class="ri-refresh-line"></i>
            <span>Reset</span>
          </button>
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-cancel-btn" data-bs-dismiss="modal">
              Cancel
            </button>
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-apply-btn" id="applyOrderSummaryFiltersBtn">
              <i class="ri-check-line"></i>
              <span>Apply Filter</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script src="{{ asset('/public/backend/assetss/select2/select2.min.js') }}"></script>
  <script>
    function exportOrdersCSV(filtered = false) {
      var exportUrl = "{{ route('admin.orders.export') }}";
      $.ajax({
        url: exportUrl,
        method: "GET",
        data: {
          _token: "{{ csrf_token() }}"
        },
        success: function() {
          var btn = document.getElementById("modulesMoreActions");
          var rootEl = btn ? btn.closest("[wire\\:id]") : null;
          if (rootEl && window.Livewire && typeof window.Livewire.find === "function") {
            var component = window.Livewire.find(rootEl.getAttribute("wire:id"));
            if (component) {
              component.call("exportToCSV", filtered);
              return;
            }
          }
          if (window.Livewire && typeof window.Livewire.dispatch === "function") {
            window.Livewire.dispatch("exportCSVComponent", [filtered]);
          }
        },
        error: function(err) {
          if (403 === err.status) {
            swalNotify("Error!", "You do not have permission to export this data.", "error");
          }
        }
      });
    }
  </script>
  <script>
    $(document).ready(function() {
      var $statusSelect = $('#order_status');

      if ($statusSelect.length) {
        if ($statusSelect.hasClass('select2-hidden-accessible')) {
          $statusSelect.select2('destroy');
        }

        $statusSelect.select2({
          placeholder: 'Filter by Status',
          allowClear: true,
          width: '100%',
          minimumResultsForSearch: Infinity
        });

        $statusSelect.off('change.orderStatus').on('change.orderStatus', function() {
          var orderStatus = $(this).val() || '';
          Livewire.dispatch('updateValue', [orderStatus]);
        });
      }

      var modalEl = document.getElementById('orderSummaryFilterModal');
      if (modalEl) {
        var modalSearchEl = document.getElementById('modalOrderSearch');
        var clearSearchBtn = document.getElementById('clearModalOrderSearchBtn');
        var modalStatusEl = document.getElementById('modalOrderStatus');
        var modalDateDisplayEl = document.getElementById('modalOrderDateDisplay');
        var clearDateBtn = document.getElementById('clearModalOrderDateBtn');
        var modalSortEl = document.getElementById('modalOrderSort');
        var applyBtn = document.getElementById('applyOrderSummaryFiltersBtn');
        var resetBtn = document.getElementById('resetOrderSummaryFiltersBtn');
        var $modalDateWrap = $('#modalOrderDateRange');

        var selectedStart = null;
        var selectedEnd = null;

        var syncHeaderFilterBadge = function() {
          var syncEl = document.getElementById('orderSummaryFilterSync');
          var headerBtn = document.getElementById('openOrderSummaryFilterBtn');
          var countEl = document.getElementById('orderSummaryFilterCount');
          if (!syncEl || !headerBtn || !countEl) return;

          var count = parseInt(syncEl.dataset.count || '0', 10) || 0;
          headerBtn.classList.toggle('has-active-filters', count > 0);
          if (count > 0) {
            countEl.textContent = count;
            countEl.classList.remove('d-none');
          } else {
            countEl.textContent = '0';
            countEl.classList.add('d-none');
          }
        };

        var syncSearchClearVisibility = function() {
          if (!clearSearchBtn || !modalSearchEl) return;
          clearSearchBtn.classList.toggle('d-none', modalSearchEl.value.trim() === '');
        };

        var updateModalDateUi = function(start, end) {
          selectedStart = start ? start.clone() : null;
          selectedEnd = end ? end.clone() : null;
          if (selectedStart && selectedEnd) {
            if (modalDateDisplayEl) {
              modalDateDisplayEl.value = selectedStart.format('MMMM D, YYYY') + ' - ' + selectedEnd.format('MMMM D, YYYY');
            }
            if (clearDateBtn) clearDateBtn.classList.remove('d-none');
          } else {
            if (modalDateDisplayEl) modalDateDisplayEl.value = '';
            if (clearDateBtn) clearDateBtn.classList.add('d-none');
          }
        };

        var hideModal = function() {
          if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
          } else if (window.jQuery && typeof $(modalEl).modal === 'function') {
            $(modalEl).modal('hide');
          }
        };

        var getLivewireComponent = function() {
          var rootEl = modalEl.closest('[wire\\:id]');
          if (rootEl && window.Livewire && typeof window.Livewire.find === 'function') {
            return window.Livewire.find(rootEl.getAttribute('wire:id'));
          }
          return null;
        };

        if (window.jQuery && typeof $.fn.daterangepicker === 'function' && $modalDateWrap.length) {
          $modalDateWrap.daterangepicker({
            autoUpdateInput: false,
            parentEl: '#orderSummaryFilterModal',
            opens: 'center',
            drops: 'auto',
            maxDate: moment(),
            locale: {
              format: 'YYYY-MM-DD',
              cancelLabel: 'Clear'
            },
            ranges: {
              'Today': [moment(), moment()],
              'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
              'Last 7 Days': [moment().subtract(6, 'days'), moment()],
              'Last 30 Days': [moment().subtract(29, 'days'), moment()],
              'This Month': [moment().startOf('month'), moment().endOf('month')],
              'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
              'This Year': [moment().startOf('year'), moment()]
            }
          }, function(start, end) {
            updateModalDateUi(start, end);
          });

          $modalDateWrap.on('apply.daterangepicker', function(ev, picker) {
            updateModalDateUi(picker.startDate, picker.endDate);
          });

          $modalDateWrap.on('cancel.daterangepicker', function() {
            updateModalDateUi(null, null);
          });
        }

        modalEl.addEventListener('show.bs.modal', function() {
          var syncEl = document.getElementById('orderSummaryFilterSync');
          var currentSearch = syncEl ? (syncEl.dataset.search || '') : '';
          var currentStatus = syncEl ? (syncEl.dataset.status || '') : '';
          var currentStart = syncEl ? (syncEl.dataset.start || '') : '';
          var currentEnd = syncEl ? (syncEl.dataset.end || '') : '';
          var currentSort = syncEl ? (syncEl.dataset.sort || 'created_at:DESC') : 'created_at:DESC';

          if (modalSearchEl) modalSearchEl.value = currentSearch;
          if (modalStatusEl) modalStatusEl.value = currentStatus;
          if (modalSortEl) modalSortEl.value = currentSort;
          syncSearchClearVisibility();

          if (currentStart && currentEnd && typeof moment === 'function') {
            var s = moment(currentStart, 'YYYY-MM-DD');
            var e = moment(currentEnd, 'YYYY-MM-DD');
            updateModalDateUi(s, e);
            var pickerInst = $modalDateWrap.data('daterangepicker');
            if (pickerInst) {
              pickerInst.setStartDate(s);
              pickerInst.setEndDate(e);
            }
          } else {
            updateModalDateUi(null, null);
          }
        });

        modalEl.addEventListener('shown.bs.modal', function() {
          if (modalSearchEl) modalSearchEl.focus();
        });

        if (modalSearchEl) {
          modalSearchEl.addEventListener('input', syncSearchClearVisibility);
          modalSearchEl.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
              e.preventDefault();
              if (applyBtn) applyBtn.click();
            }
          });
        }

        if (clearSearchBtn) {
          clearSearchBtn.addEventListener('click', function() {
            if (modalSearchEl) {
              modalSearchEl.value = '';
              modalSearchEl.focus();
            }
            syncSearchClearVisibility();
          });
        }

        if (clearDateBtn) {
          clearDateBtn.addEventListener('click', function() {
            updateModalDateUi(null, null);
          });
        }

        $(document).off('click.orderSummaryApply').on('click.orderSummaryApply', '#applyOrderSummaryFiltersBtn', function() {
          var searchEl = document.getElementById('modalOrderSearch');
          var statusEl = document.getElementById('modalOrderStatus');
          var sortEl = document.getElementById('modalOrderSort');
          var searchVal = searchEl ? searchEl.value.trim() : '';
          var statusVal = statusEl ? statusEl.value : '';
          var startVal = selectedStart ? selectedStart.format('YYYY-MM-DD') : null;
          var endVal = selectedEnd ? selectedEnd.format('YYYY-MM-DD') : null;
          var sortVal = sortEl ? sortEl.value : 'created_at:DESC';

          hideModal();

          var component = getLivewireComponent();
          if (component) {
            component.call('applyOrderSummaryFilters', statusVal, startVal, endVal, searchVal, sortVal);
          } else if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
            window.Livewire.dispatch('applyOrderSummaryFilters', {
              status: statusVal,
              startDate: startVal,
              endDate: endVal,
              search: searchVal,
              sortBy: sortVal
            });
          }
        });

        $(document).off('click.orderSummaryReset').on('click.orderSummaryReset', '#resetOrderSummaryFiltersBtn', function() {
          var searchEl = document.getElementById('modalOrderSearch');
          var statusEl = document.getElementById('modalOrderStatus');
          var sortEl = document.getElementById('modalOrderSort');
          if (searchEl) searchEl.value = '';
          if (statusEl) statusEl.value = '';
          if (sortEl) sortEl.value = 'created_at:DESC';
          syncSearchClearVisibility();
          updateModalDateUi(null, null);

          hideModal();

          var component = getLivewireComponent();
          if (component) {
            component.call('clearAllFilters');
          } else if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
            window.Livewire.dispatch('applyOrderSummaryFilters', {
              status: '',
              startDate: null,
              endDate: null,
              search: '',
              sortBy: 'created_at:DESC'
            });
          }
        });

        syncHeaderFilterBadge();

        if (window.Livewire && typeof window.Livewire.hook === 'function') {
          window.Livewire.hook('morph.updated', function() {
            syncHeaderFilterBadge();
          });
        }

        var rootContainer = modalEl.closest('[wire\\:id]');
        if (rootContainer && typeof MutationObserver === 'function') {
          var observer = new MutationObserver(function() {
            syncHeaderFilterBadge();
          });
          observer.observe(rootContainer, { childList: true, subtree: true, attributes: true });
        }
      }

      $(document).on('click', '#refresh', function() {
        if ($statusSelect.length) {
          $statusSelect.val('').trigger('change.select2');
        }
        var modalStatus = document.getElementById('modalOrderStatus');
        var modalDateDisplay = document.getElementById('modalOrderDateDisplay');
        var clearDateBtn = document.getElementById('clearModalOrderDateBtn');
        if (modalStatus) modalStatus.value = '';
        if (modalDateDisplay) modalDateDisplay.value = '';
        if (clearDateBtn) clearDateBtn.classList.add('d-none');
      });

      function changeStatus(id) {
        url = `{{ route('admin.orders.edit.status', ':id') }}`.replace(':id', id);
        changeStatusAjax(url, id);
      }

      function deleteRecord(id) {
        url = `{{ route('admin.orders.delete', ':id') }}`.replace(':id', id);
        deleteAjax(url);
      }

      $("#deleteBtn").on("click", function() {
        deleteMultipleAjax(`{{ route('admin.orders.delete.multiple') }}`);
      });
    });
  </script>
@endpush
