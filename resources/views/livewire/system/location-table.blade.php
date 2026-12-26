@php
  $activeSearch = trim((string) $search);
  $hasSearchFilter = $activeSearch !== '';
  $hasCountryFilter = !empty($countryID);
  $hasDateFilter = !empty($startDate) && !empty($endDate);
  $activeFilterCount = ($hasSearchFilter ? 1 : 0) + ($hasCountryFilter ? 1 : 0) + ($hasDateFilter ? 1 : 0);

  $activeCountryHash = $hasCountryFilter ? Hashids::encode((int) $countryID) : '';
  $activeCountryName = $hasCountryFilter
    ? ($countries->firstWhere('id', (int) $countryID)->name ?? 'Selected Country')
    : '';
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
        id="openStatesFilterBtn"
        data-bs-toggle="modal"
        data-bs-target="#statesFilterModal">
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
              <button type="button" class="order-summary-chip-clear" wire:click="clearSearch"
                title="Remove search filter" aria-label="Remove search filter">
                <i class="ri-close-line"></i>
              </button>
            </span>
          @endif

          @if ($hasCountryFilter)
            <span class="order-summary-filter-chip">
              <span>Country: <strong>{{ $activeCountryName }}</strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="clearCountryFilter"
                title="Remove country filter" aria-label="Remove country filter">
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

          <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none px-1 py-0 order-summary-clear-all"
            wire:click="refresh">
            Clear All
          </button>
        </div>
      @endif

      <span class="d-none" id="statesFilterSync"
        data-search="{{ e($activeSearch) }}"
        data-country="{{ $activeCountryHash }}"
        data-start="{{ $activeStartYmd }}"
        data-end="{{ $activeEndYmd }}"></span>
    </div>

    <div class="modules-filter-right">
      <button id="deleteBtn" class="btn btn-sm btn-danger rounded-3" style="display: none;">
        <i class="ri-delete-bin-line me-1"></i> Delete Selected
      </button>

      @if (hasUserPermission('admin.states.create'))
        <a href="{{ route('admin.states.create') }}" id="addBtn" class="modern-btn-primary">
          <i class="ri-add-line"></i> Add New
        </a>
      @else
        <a href="javascript:void(0);" class="modern-btn-primary disabled-link" id="addBtn">
          <i class="ri-add-line"></i> Add New
        </a>
      @endif

      <div class="dropdown modules-more-dropdown" wire:ignore>
        <button type="button" class="modern-btn-outline dropdown-toggle arrow-none" id="modulesMoreActions"
          data-bs-toggle="dropdown" aria-expanded="false" title="More Options">
          <i class="mdi mdi-dots-vertical"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="modulesMoreActions">
          @if (hasUserPermission('admin.states.export'))
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportStatesCSV(true)">
              Export Visible to CSV
            </a>
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportStatesCSV(false)">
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
          <th class="sl-col">
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="maincheck">
              <label class="form-check-label" for="customCheck1"></label>
            </div>
          </th>
          <th class="">Sl.</th>
          <th class="">Action</th>
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'country_id',
              'displayName' => 'Country',
          ])

          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'name',
              'displayName' => 'State Name',
          ])
          {{-- @include('livewire.includes.datatable-header-sort', [
              'colName' => 'status',
              'displayName' => 'Status',
          ]) --}}
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'created_by',
              'displayName' => 'Created By',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'updated_by',
              'displayName' => 'Updated By',
          ])
        </tr>
      </thead>
      <tbody>
        @if ($locations->count() > 0)
          @foreach ($locations as $location)
            @php $hashedID = Hashids::encode($location->id); @endphp
            <tr id="row_{{ $hashedID }}" wire:key="state-{{ $hashedID }}">
              <td>
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" id="check_{{ $hashedID }}">
                  <label class="form-check-label"></label>
                </div>
              </td>
              <td class="">{{ $serialNumber++ }}</td>
              <td class="table-action ">
                <div class="d-flex">
                  <a href="{{ route('admin.states.edit', $hashedID) }}" class="action-icon text-info" title="Edit">
                    <i class="ri-pencil-line"></i></a>
                  <a href="javascript: void(0);" class="action-icon text-danger" title="Remove"
                    onclick="deleteRecord('{{ $hashedID }}')"> <i class="ri-delete-bin-line"></i></a>
                </div>
              </td>
              <td class="">{{ $location->country ? $location->country->name . ' (' . $location->country->code . ')' : 'N/A' }}</td>
              <td class="">{{ $location->name }}</td>
              {{-- <td class="">
                <div class="actinact">
                  <span class="badge badge-{{ $location->status ? 'success' : 'danger' }}-lighten"
                    title="{{ $location->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                    role="button" tabindex="0"
                    onclick="changeStatus('{{ $hashedID }}')">{{ $location->status ? 'Active' : 'Inactive' }}</span>
                </div>
              </td> --}}
              <td class=" updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src={{ userImageById('admin', $location->created_by)['thumbnail'] }} alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ $location->created_by ? userNameById('admin', $location->created_by) : 'N/A' }}
                    <span>{{ convertDateTimeHours($location->created_at) }}</span>
                  </div>
                </div>
              </td>
              <td class=" updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src={{ userImageById('admin', $location->updated_by)['thumbnail'] }} alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ $location->updated_by ? userNameById('admin', $location->updated_by) : 'N/A' }}
                    <span>{{ convertDateTimeHours($location->updated_at) }}</span>
                  </div>
                </div>
              </td>

            </tr>
          @endforeach
        @else
          <tr wire:key="no-states-found">
            <td colspan="8" class="">
              <div role="alert" class="alert alert-danger text-center text-danger mb-0">
                No States Found
                @if ($activeFilterCount > 0)
                  <button type="button" class="btn btn-sm btn-link text-primary fw-semibold p-0 ms-2 align-baseline"
                    wire:click="refresh">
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
      @if ($locations->total() > 0)
        {{ $locations->links('vendor.livewire.bootstrap', ['scrollTo' => '.modules-list-page']) }}
      @else
        <div class="modern-pagination-container">
          <div class="modern-pagination-info">Showing <strong>0</strong> results</div>
        </div>
      @endif
    </div>
  </div>

  <!-- States Filter Modal -->
  <div class="modal fade order-summary-filter-modal modules-filter-modal" id="statesFilterModal" tabindex="-1"
    aria-labelledby="statesFilterModalLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content shadow-lg">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="order-summary-modal-icon">
              <i class="ri-filter-3-line"></i>
            </span>
            <div>
              <h5 class="modal-title mb-0" id="statesFilterModalLabel">Filter States</h5>
              <p class="text-muted small mb-0">Filter states by search keyword, country, and date range</p>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" wire:ignore>
          <div class="mb-3">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalStateSearch" class="form-label fw-semibold small text-secondary mb-0">Search States</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalStateSearchBtn">
                Clear Search
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group modules-modal-search-group">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="ri-search-line"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalStateSearch" placeholder="Search by state name, country name, country code..." autocomplete="off">
            </div>
          </div>

          <div class="mb-3">
            <label for="modalStateCountrySelect" class="form-label fw-semibold small text-secondary">Select Country</label>
            <select class="form-select order-summary-modal-input" id="modalStateCountrySelect">
              <option value="">All Countries</option>
              @foreach ($countries as $country)
                <option value="{{ Hashids::encode($country['id']) }}">
                  {{ $country['name'] }} ({{ $country['code'] }})
                </option>
              @endforeach
            </select>
          </div>

          <div class="mb-1">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalStateDateRange" class="form-label fw-semibold small text-secondary mb-0">Select Date</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalStateDateBtn">
                Clear Date
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group" id="modalStateDateRange" role="button" tabindex="0">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="mdi mdi-calendar-range"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalStateDateDisplay" placeholder="Select date range" readonly style="cursor: pointer;">
            </div>
          </div>
        </div>

        <div class="modal-footer justify-content-between align-items-center">
          <button type="button" class="btn order-summary-modal-btn order-summary-modal-reset-btn" id="resetStatesFiltersBtn">
            <i class="ri-refresh-line"></i>
            <span>Reset</span>
          </button>
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-cancel-btn" data-bs-dismiss="modal">
              Cancel
            </button>
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-apply-btn" id="applyStatesFiltersBtn">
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
    window.addEventListener("locations-table-refreshed", function() {
      var searchInput = document.getElementById("modalStateSearch");
      var clearSearchBtn = document.getElementById("clearModalStateSearchBtn");
      var countrySelect = document.getElementById("modalStateCountrySelect");
      var dateDisplay = document.getElementById("modalStateDateDisplay");
      var clearDateBtn = document.getElementById("clearModalStateDateBtn");

      if (searchInput) searchInput.value = "";
      if (clearSearchBtn) clearSearchBtn.classList.add("d-none");
      if (countrySelect) countrySelect.value = "";
      if (dateDisplay) dateDisplay.value = "";
      if (clearDateBtn) clearDateBtn.classList.add("d-none");

      if (typeof clearCheckbox === "function") {
        clearCheckbox();
      }
      $("#maincheck").prop("checked", false);
      $(".modules-list-page tbody .form-check-input").prop("checked", false);
      $("#deleteBtn").hide();
    });

    $(document).ready(function() {
      var modalEl = document.getElementById("statesFilterModal");
      if (!modalEl) return;

      var searchInput = document.getElementById("modalStateSearch");
      var clearSearchBtn = document.getElementById("clearModalStateSearchBtn");
      var countrySelect = document.getElementById("modalStateCountrySelect");
      var dateDisplay = document.getElementById("modalStateDateDisplay");
      var clearDateBtn = document.getElementById("clearModalStateDateBtn");
      var applyBtn = document.getElementById("applyStatesFiltersBtn");
      var resetBtn = document.getElementById("resetStatesFiltersBtn");
      var $dateWrap = $("#modalStateDateRange");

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

      function applyToLivewire(searchVal, countryVal, startVal, endVal) {
        var rootEl = modalEl.closest("[wire\\:id]");
        if (rootEl && window.Livewire && typeof window.Livewire.find === "function") {
          var component = window.Livewire.find(rootEl.getAttribute("wire:id"));
          if (component) {
            component.call("applyLocationFilters", searchVal, countryVal, startVal, endVal);
            return;
          }
        }
        if (window.Livewire && typeof window.Livewire.dispatch === "function") {
          window.Livewire.dispatch("applyLocationFilters", {
            search: searchVal,
            countryId: countryVal,
            startDate: startVal,
            endDate: endVal
          });
        }
      }

      if (window.jQuery && typeof $.fn.daterangepicker === "function" && $dateWrap.length) {
        $dateWrap.daterangepicker({
          autoUpdateInput: false,
          parentEl: "#statesFilterModal",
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
        var syncEl = document.getElementById("statesFilterSync");
        var curSearch = syncEl ? (syncEl.dataset.search || "") : "";
        var curCountry = syncEl ? (syncEl.dataset.country || "") : "";
        var curStart = syncEl ? (syncEl.dataset.start || "") : "";
        var curEnd = syncEl ? (syncEl.dataset.end || "") : "";

        if (searchInput) searchInput.value = curSearch;
        syncSearchClearVisibility();

        if (countrySelect) {
          countrySelect.value = curCountry;
        }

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
          var countryVal = countrySelect ? countrySelect.value : "";
          var startVal = selectedStart ? selectedStart.format("YYYY-MM-DD") : null;
          var endVal = selectedEnd ? selectedEnd.format("YYYY-MM-DD") : null;
          applyToLivewire(searchVal, countryVal, startVal, endVal);
          hideModal();
        });
      }

      if (resetBtn) {
        resetBtn.addEventListener("click", function() {
          if (searchInput) searchInput.value = "";
          syncSearchClearVisibility();
          if (countrySelect) countrySelect.value = "";
          updateDateUi(null, null);
          applyToLivewire("", "", null, null);
          hideModal();
        });
      }
    });

    function exportStatesCSV(filtered = false) {
      var exportUrl = "{{ route('admin.states.export') }}";
      $.ajax({
        url: exportUrl,
        method: "GET",
        data: {
          _token: "{{ csrf_token() }}"
        },
        success: function() {
          var btn = document.getElementById('modulesMoreActions');
          var rootEl = btn ? btn.closest('[wire\\:id]') : null;
          if (rootEl && window.Livewire && typeof window.Livewire.find === 'function') {
            var component = window.Livewire.find(rootEl.getAttribute('wire:id'));
            if (component) {
              component.call('exportToCSV', filtered);
              return;
            }
          }
          if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
            window.Livewire.dispatch('exportCSVComponent', [filtered]);
          }
        },
        error: function(err) {
          if (403 === err.status) {
            swalNotify("Error!", "You do not have permission to export this data.", "error");
          }
        }
      });
    }

    function changeStatus(id) {
      url = `{{ route('admin.states.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `{{ route('admin.states.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`{{ route('admin.states.delete.multiple') }}`);
    });
  </script>
@endpush
