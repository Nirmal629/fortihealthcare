@php
  $activeSearch = trim((string) $search);
  $hasSearchFilter = $activeSearch !== '';
  $hasDateFilter = !empty($startDate) && !empty($endDate);
  $activeFilterCount = ($hasSearchFilter ? 1 : 0) + ($hasDateFilter ? 1 : 0);
  $activeStartYmd = $hasDateFilter ? \Carbon\Carbon::parse($startDate)->format('Y-m-d') : '';
  $activeEndYmd = $hasDateFilter ? \Carbon\Carbon::parse($endDate)->format('Y-m-d') : '';
  $activeDateLabel = $hasDateFilter
    ? \Carbon\Carbon::parse($startDate)->format('M d, Y') . ' - ' . \Carbon\Carbon::parse($endDate)->format('M d, Y')
    : '';
@endphp
<div>

  <div class="d-flex filter-small justify-content-between align-items-center modules-table-toolbar">
    <div class="modules-filter-left">
      <button type="button"
        class="btn order-summary-filter-btn modules-filter-trigger-btn {{ $activeFilterCount > 0 ? 'has-active-filters' : '' }}"
        id="openReturnRequestsFilterBtn"
        data-bs-toggle="modal"
        data-bs-target="#returnRequestsFilterModal">
        <i class="ri-filter-3-line"></i>
        <span>Filter</span>
        @if ($activeFilterCount > 0)
          <span class="order-summary-filter-count">{{ $activeFilterCount }}</span>
        @endif
      </button>

      @if ($activeFilterCount > 0)
        <div class="d-flex align-items-center flex-wrap gap-2 order-summary-active-chips">
          @if ($hasSearchFilter)
            <span class="order-summary-filter-chip">
              <span>Search: <strong>{{ $activeSearch }}</strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="$set('search', '')"
                title="Remove search filter" aria-label="Remove search filter">
                <i class="ri-close-line"></i>
              </button>
            </span>
          @endif

          @if ($hasDateFilter)
            <span class="order-summary-filter-chip">
              <span>Date: <strong>{{ $activeDateLabel }}</strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="updateDateRange(null, null)"
                title="Remove date filter" aria-label="Remove date filter">
                <i class="ri-close-line"></i>
              </button>
            </span>
          @endif

          <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none px-1 py-0 order-summary-clear-all"
            wire:click="refresh">
            Clear All
          </button>
        </div>
      @endif

      <span class="d-none" id="returnRequestsFilterSync"
        data-search="{{ e($activeSearch) }}"
        data-start="{{ $activeStartYmd }}"
        data-end="{{ $activeEndYmd }}"></span>
    </div>

    <div class="modules-filter-right">
      <div class="dropdown modules-more-dropdown" wire:ignore>
        <button type="button" class="modern-btn-outline dropdown-toggle arrow-none" id="modulesMoreActions"
          data-bs-toggle="dropdown" aria-expanded="false" title="More Options">
          <i class="mdi mdi-dots-vertical"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="modulesMoreActions">
          @if (hasUserPermission('admin.return-requests.export'))
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportReturnRequestsCSV(true)">
              Export Visible to CSV
            </a>
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportReturnRequestsCSV(false)">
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

  <div class="table-responsive">
    <table class="table table-centered mb-0">
      <thead>
        <tr>
          <th class="">Sl.</th>
          <th class="">Action</th>
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'requested_at',
              'displayName' => 'Requested At',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'type',
              'displayName' => 'Request Type',
          ])

          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'order_id',
              'displayName' => 'Order Number',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'user_id',
              'displayName' => 'Customer Email',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'status',
              'displayName' => 'Status',
          ])

          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'reviewed_by',
              'displayName' => 'Reviewed By',
          ])
        </tr>
      </thead>
      <tbody>
        @forelse ($orderReturn as $return)
          @php $hashedID = Hashids::encode($return->id); @endphp
          <tr id="row_{{ $hashedID }}" wire:key="return-request-row-{{ $return->id }}">
            <td class="">{{ $serialNumber++ }}</td>
            <td class="table-action ">
              <div class="d-flex">
                <a href="{{ route('admin.return-requests.edit', $hashedID) }}" class="action-icon text-info"
                  title="Edit">
                  <i class="ri-pencil-line"></i></a>
              </div>
            </td>
            <td class="nowrap">
              {{ convertDateTimeHours($return->requested_at) }}
            </td>
            <td class="nowrap">{{ $return->type ? ucfirst($return->type) : 'N/A' }}
              <i class="ri-information-line ms-1" data-bs-toggle="tooltip" data-bs-placement="bottom"
                data-bs-title='{{ truncateNoWordBreak($return->reason ?? 'No Info', 250) }}'></i>
            </td>
            <td class="nowrap">{{ $return->order->order_number ?? 'N/A' }}</td>
            <td class="nowrap">{{ $return->user->email ?? 'N/A' }}</td>
            <td class="">
              <span
                class="badge badge-{{ $return->status === 'pending' ? 'warning' : ($return->status === 'approved' ? 'success' : 'danger') }}-lighten"
                title="{{ $return->status }}" id="status_{{ $hashedID }}"
                tabindex="0">{{ ucfirst($return->status) }}</span>
            </td>
            <td class=" updatedby">
              <div class="thumb">
                <span class="account-user-avatar">
                  <img src={{ userImageById('admin', $return->reviewed_by)['thumbnail'] }} alt="user-image"
                    width="32" class="rounded-circle">
                </span>
                <div class="inf">
                  {{ $return->reviewed_by ? userNameById('admin', $return->reviewed_by) : 'N/A' }}
                  <span>{{ convertDateTimeHours($return->reviewed_at) }}</span>
                </div>
              </div>
            </td>
          </tr>
        @empty
          <tr wire:key="return-requests-empty-row">
            <td colspan="8" class="">
              <div role="alert" class="alert alert-danger text-center text-danger mb-0">
                No Return Request Found
                @if ($activeFilterCount > 0)
                  <button type="button" class="btn btn-sm btn-link text-primary fw-semibold p-0 ms-2 align-baseline"
                    wire:click="refresh">
                    Reset Filters
                  </button>
                @endif
              </div>
            </td>
          </tr>
        @endforelse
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
      @if ($orderReturn->total() > 0)
        {{ $orderReturn->links('vendor.livewire.bootstrap', ['scrollTo' => '.modules-list-page']) }}
      @else
        <div class="modern-pagination-container">
          <div class="modern-pagination-info">Showing <strong>0</strong> results</div>
        </div>
      @endif
    </div>
  </div>

  <!-- Return Requests Filter Modal -->
  <div class="modal fade order-summary-filter-modal modules-filter-modal" id="returnRequestsFilterModal" tabindex="-1"
    aria-labelledby="returnRequestsFilterModalLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content shadow-lg">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="order-summary-modal-icon">
              <i class="ri-filter-3-line"></i>
            </span>
            <div>
              <h5 class="modal-title mb-0" id="returnRequestsFilterModalLabel">Filter Return Requests</h5>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" wire:ignore>
          <div class="mb-3">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalReturnRequestSearch" class="form-label fw-semibold small text-secondary mb-0">Search Return Requests</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalReturnRequestSearchBtn">
                Clear Search
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group modules-modal-search-group">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="ri-search-line"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalReturnRequestSearch" placeholder="Search by order number, email, type..." autocomplete="off">
            </div>
          </div>

          <div class="mb-1">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalReturnRequestDateRange" class="form-label fw-semibold small text-secondary mb-0">Select Date</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalReturnRequestDateBtn">
                Clear Date
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group" id="modalReturnRequestDateRange" role="button" tabindex="0">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="mdi mdi-calendar-range"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalReturnRequestDateDisplay" placeholder="Select date range" readonly style="cursor: pointer;">
            </div>
          </div>
        </div>

        <div class="modal-footer justify-content-between align-items-center" wire:ignore>
          <button type="button" class="btn order-summary-modal-btn order-summary-modal-reset-btn" id="resetReturnRequestsFiltersBtn">
            <i class="ri-refresh-line"></i>
            <span>Reset</span>
          </button>
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-cancel-btn" data-bs-dismiss="modal">
              Cancel
            </button>
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-apply-btn" id="applyReturnRequestsFiltersBtn">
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
  <script>
    function exportReturnRequestsCSV(filtered = false) {
      var exportUrl = "{{ route('admin.return-requests.export') }}";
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

    $(document).ready(function() {
      var modalEl = document.getElementById("returnRequestsFilterModal");
      if (!modalEl) return;

      var searchInput = document.getElementById("modalReturnRequestSearch");
      var clearSearchBtn = document.getElementById("clearModalReturnRequestSearchBtn");
      var dateDisplay = document.getElementById("modalReturnRequestDateDisplay");
      var clearDateBtn = document.getElementById("clearModalReturnRequestDateBtn");
      var $dateWrap = $("#modalReturnRequestDateRange");

      var selectedStart = null;
      var selectedEnd = null;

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

      function applyToLivewire(searchVal, startFormatted, endFormatted) {
        var rootEl = modalEl.closest("[wire\\:id]");
        if (rootEl && window.Livewire && typeof window.Livewire.find === "function") {
          var component = window.Livewire.find(rootEl.getAttribute("wire:id"));
          if (component) {
            component.set("search", searchVal, false);
            component.call("updateDateRange", startFormatted, endFormatted);
            return;
          }
        }
        if (window.Livewire && typeof window.Livewire.dispatch === "function") {
          window.Livewire.dispatch("updateDateRangeComponent", {
            start: startFormatted,
            end: endFormatted
          });
        }
      }

      if (window.jQuery && typeof $.fn.daterangepicker === "function" && $dateWrap.length) {
        $dateWrap.daterangepicker({
          autoUpdateInput: false,
          parentEl: "#returnRequestsFilterModal",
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
        var syncEl = document.getElementById("returnRequestsFilterSync");
        var curSearch = syncEl ? (syncEl.dataset.search || "") : "";
        var curStart = syncEl ? (syncEl.dataset.start || "") : "";
        var curEnd = syncEl ? (syncEl.dataset.end || "") : "";

        if (searchInput) searchInput.value = curSearch;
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
            $("#applyReturnRequestsFiltersBtn").trigger("click");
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

      $(document).off("click.returnRequestsApply").on("click.returnRequestsApply", "#applyReturnRequestsFiltersBtn", function() {
        var searchVal = searchInput ? searchInput.value.trim() : "";
        var startVal = selectedStart ? selectedStart.format("YYYY-MM-DD 00:00:00") : null;
        var endVal = selectedEnd ? selectedEnd.format("YYYY-MM-DD 23:59:59") : null;
        hideModal();
        applyToLivewire(searchVal, startVal, endVal);
      });

      $(document).off("click.returnRequestsReset").on("click.returnRequestsReset", "#resetReturnRequestsFiltersBtn", function() {
        if (searchInput) searchInput.value = "";
        syncSearchClearVisibility();
        updateDateUi(null, null);
        hideModal();
        var rootEl = modalEl.closest("[wire\\:id]");
        if (rootEl && window.Livewire && typeof window.Livewire.find === "function") {
          var component = window.Livewire.find(rootEl.getAttribute("wire:id"));
          if (component) {
            component.call("refresh");
            return;
          }
        }
        applyToLivewire("", null, null);
      });
    });
  </script>
@endpush
