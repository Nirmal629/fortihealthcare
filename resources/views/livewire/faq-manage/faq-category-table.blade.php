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
        id="openFaqCategoriesFilterBtn"
        data-bs-toggle="modal"
        data-bs-target="#faqCategoriesFilterModal">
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

      <span class="d-none" id="faqCategoriesFilterSync"
        data-search="{{ e($activeSearch) }}"
        data-start="{{ $activeStartYmd }}"
        data-end="{{ $activeEndYmd }}"></span>
    </div>

    <div class="modules-filter-right">
      <a href="{{ route('admin.faq-categories.create') }}" id="addBtn" class="modern-btn-primary">
        <i class="ri-add-line"></i> Add New
      </a>

      <div class="dropdown modules-more-dropdown" wire:ignore>
        <button type="button" class="modern-btn-outline dropdown-toggle arrow-none" id="modulesMoreActions"
          data-bs-toggle="dropdown" aria-expanded="false" title="More Options">
          <i class="mdi mdi-dots-vertical"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="modulesMoreActions">
          @if (hasUserPermission('admin.faq-categories.export'))
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportFaqCategoriesCSV(true)">
              Export Visible to CSV
            </a>
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportFaqCategoriesCSV(false)">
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
      @php
        $canEdit   = hasUserPermission('admin.faq.edit');
        $canDelete = hasUserPermission('admin.faq.delete');
      @endphp
      <thead>
        <tr>
          <th class="sl-col">Sl.</th>
          <th class="">Action</th>
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'name',
              'displayName' => 'Name',
          ])
          <th class="">Button Text</th>
          <th class="">Button Url</th>
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'status',
              'displayName' => 'Status',
          ])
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
        @if (count($faqCategories) > 0)
          @foreach ($faqCategories as $faqCategory)
            @php $hashedID = Hashids::encode($faqCategory->id); @endphp
            <tr id="row_{{ $hashedID }}" wire:key="faq-category-{{ $hashedID }}">
              <td class="">{{ $serialNumber++ }}</td>
              <td class="table-action">
                <div class="d-flex">
                  <a href="{{ $canEdit ? route('admin.faq-categories.edit', $hashedID) : 'javascript:void(0);' }}"
                    class="action-icon text-info {{ $canEdit ? '' : 'disabled-link' }}" title="Edit">
                    <i class="ri-pencil-line"></i>
                  </a>
                  <a href="javascript:void(0);" class="action-icon text-danger {{ $canDelete ? '' : 'disabled-link' }}"
                    title="Remove" onclick="{{ $canDelete ? 'deleteRecord(' . json_encode($hashedID) . ')' : '' }}">
                    <i class="ri-delete-bin-line"></i>
                  </a>
                </div>
              </td>
              <td class="fw-medium text-dark">{{ $faqCategory->name }}</td>
              <td class="">{{ $faqCategory->btn_text ?: '—' }}</td>
              <td class="">
                @if (!empty($faqCategory->btn_url))
                  <a href="{{ $faqCategory->btn_url }}" target="_blank" rel="noopener noreferrer" class="text-primary text-decoration-none">
                    {{ $faqCategory->btn_url }}
                  </a>
                @else
                  <span class="text-muted">—</span>
                @endif
              </td>
              <td class="">
                <div class="actinact">
                  <span class="badge badge-{{ $faqCategory->status ? 'success' : 'danger' }}-lighten"
                    title="{{ $faqCategory->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                    @if ($canEdit) role="button" tabindex="0" onclick="changeStatus('{{ $hashedID }}')" @endif>
                    {{ $faqCategory->status ? 'Active' : 'Inactive' }}
                  </span>
                </div>
              </td>
              <td class="updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src="{{ userImageById('admin', $faqCategory->created_by)['thumbnail'] }}" alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ $faqCategory->created_by ? userNameById('admin', $faqCategory->created_by) : 'N/A' }}
                    <span>{{ convertDateTimeHours($faqCategory->created_at) }}</span>
                  </div>
                </div>
              </td>
              <td class="updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src="{{ userImageById('admin', $faqCategory->updated_by)['thumbnail'] }}" alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ $faqCategory->updated_by ? userNameById('admin', $faqCategory->updated_by) : 'N/A' }}
                    <span>{{ convertDateTimeHours($faqCategory->updated_at) }}</span>
                  </div>
                </div>
              </td>
            </tr>
          @endforeach
        @else
          <tr wire:key="no-faq-categories-found">
            <td colspan="8" class="">
              <div role="alert" class="alert alert-danger text-center text-danger mb-0">
                No FAQ Categories Found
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
      @if ($faqCategories->total() > 0)
        {{ $faqCategories->links('vendor.livewire.bootstrap', ['scrollTo' => '.modules-list-page']) }}
      @else
        <div class="modern-pagination-container">
          <div class="modern-pagination-info">Showing <strong>0</strong> results</div>
        </div>
      @endif
    </div>
  </div>

  <!-- FAQ Categories Filter Modal -->
  <div class="modal fade order-summary-filter-modal modules-filter-modal" id="faqCategoriesFilterModal" tabindex="-1"
    aria-labelledby="faqCategoriesFilterModalLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content shadow-lg">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="order-summary-modal-icon">
              <i class="ri-filter-3-line"></i>
            </span>
            <div>
              <h5 class="modal-title mb-0" id="faqCategoriesFilterModalLabel">Filter FAQ Categories</h5>
              <p class="text-muted small mb-0">Find categories by keyword search and date range</p>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" wire:ignore>
          <div class="mb-3">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalFaqCategorySearch" class="form-label fw-semibold small text-secondary mb-0">Search Categories</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalFaqCategorySearchBtn">
                Clear Search
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group modules-modal-search-group">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="ri-search-line"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalFaqCategorySearch" placeholder="Search by category name..." autocomplete="off">
            </div>
          </div>

          <div class="mb-1">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalFaqCategoryDateRange" class="form-label fw-semibold small text-secondary mb-0">Select Date</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalFaqCategoryDateBtn">
                Clear Date
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group" id="modalFaqCategoryDateRange" role="button" tabindex="0">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="mdi mdi-calendar-range"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalFaqCategoryDateDisplay" placeholder="Select date range" readonly style="cursor: pointer;">
            </div>
          </div>
        </div>

        <div class="modal-footer justify-content-between align-items-center">
          <button type="button" class="btn order-summary-modal-btn order-summary-modal-reset-btn" id="resetFaqCategoriesFiltersBtn">
            <i class="ri-refresh-line"></i>
            <span>Reset</span>
          </button>
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-cancel-btn" data-bs-dismiss="modal">
              Cancel
            </button>
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-apply-btn" id="applyFaqCategoriesFiltersBtn">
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
  <script src="{{ asset('/public/common/js/ajax.js?v=3' . time()) }}"></script>
  <script>
    $(document).ready(function() {
      var modalEl = document.getElementById("faqCategoriesFilterModal");
      if (!modalEl) return;

      var searchInput = document.getElementById("modalFaqCategorySearch");
      var clearSearchBtn = document.getElementById("clearModalFaqCategorySearchBtn");
      var dateDisplay = document.getElementById("modalFaqCategoryDateDisplay");
      var clearDateBtn = document.getElementById("clearModalFaqCategoryDateBtn");
      var applyBtn = document.getElementById("applyFaqCategoriesFiltersBtn");
      var resetBtn = document.getElementById("resetFaqCategoriesFiltersBtn");
      var $dateWrap = $("#modalFaqCategoryDateRange");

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
          parentEl: "#faqCategoriesFilterModal",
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
        var syncEl = document.getElementById("faqCategoriesFilterSync");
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
          applyToLivewire(searchVal, startVal, endVal);
          hideModal();
        });
      }

      if (resetBtn) {
        resetBtn.addEventListener("click", function() {
          if (searchInput) searchInput.value = "";
          syncSearchClearVisibility();
          updateDateUi(null, null);
          var rootEl = modalEl.closest("[wire\\:id]");
          if (rootEl && window.Livewire && typeof window.Livewire.find === "function") {
            var component = window.Livewire.find(rootEl.getAttribute("wire:id"));
            if (component) {
              component.call("refresh");
              hideModal();
              return;
            }
          }
          applyToLivewire("", null, null);
          hideModal();
        });
      }
    });

    function exportFaqCategoriesCSV(filtered = false) {
      var exportUrl = "{{ route('admin.faq-categories.export') }}";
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

    function changeStatus(id) {
      url = `{{ route('admin.faq-categories.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `{{ route('admin.faq-categories.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    function updateBadgeStatus(id, t) {
      const isActive = t == true || t == 1;
      const status = (t == 2) ? "Revoked" : (isActive) ? "Active" : "Inactive";
      const addClass = (isActive) ? "badge-success-lighten" : "badge-danger-lighten";
      const removeClass = (isActive) ? "badge-danger-lighten" : "badge-success-lighten";

      $("#status_" + id).removeClass(removeClass).addClass(addClass).text(status);
    }
  </script>
@endpush
