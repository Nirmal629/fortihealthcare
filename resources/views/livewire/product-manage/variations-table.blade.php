@php
  $activeSearch = trim((string) $search);
  $hasSearchFilter = $activeSearch !== '';
  $activeProductId = (string) ($productID ?? '');
  $hasProductFilter = $dropdown && $activeProductId !== '' && $activeProductId !== '0';
  $activeProductName = '';
  if ($hasProductFilter && !empty($products)) {
    foreach ($products as $prod) {
      if (Hashids::encode($prod['id']) === $activeProductId) {
        $activeProductName = $prod['name'];
        break;
      }
    }
  }
  $hasDateFilter = !empty($startDate) && !empty($endDate);
  $activeFilterCount = ($hasSearchFilter ? 1 : 0) + ($hasProductFilter ? 1 : 0) + ($hasDateFilter ? 1 : 0);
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
        id="openProductVariationsFilterBtn"
        data-bs-toggle="modal"
        data-bs-target="#productVariationsFilterModal">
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

          @if ($hasProductFilter)
            <span class="order-summary-filter-chip">
              <span>Product: <strong>{{ $activeProductName ?: 'Selected' }}</strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="setValues('')"
                title="Remove product filter" aria-label="Remove product filter">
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
            onclick="resetProductVariationsAllFilters()">
            Clear All
          </button>
        </div>
      @endif

      <span class="d-none" id="productVariationsFilterSync"
        data-search="{{ e($activeSearch) }}"
        data-product="{{ e($activeProductId) }}"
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
          @if (hasUserPermission('admin.product-variations.export'))
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportProductVariationsCSV(true)">
              Export Visible to CSV
            </a>
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportProductVariationsCSV(false)">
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
        $canEdit = hasUserPermission('admin.products.edit');
        $canDelete = hasUserPermission('admin.products.delete');
      @endphp
      <thead>
        <tr>
          <th class="">Sl.</th>
          <th class="">Action</th>
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'name',
              'displayName' => 'Name',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'sku',
              'displayName' => 'SKU',
          ])
          @include('livewire.includes.datatable-header-sort', [
              'colName' => 'regular_price',
              'displayName' => 'Price',
          ])
          <th class="">Images</th>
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
        @php $sl = 1; @endphp
        @if (count($productVariants) > 0)
          @foreach ($productVariants as $product)
            @php $hashedID = Hashids::encode($product->id); @endphp
            <tr id="row_{{ $hashedID }}" wire:key="product-variant-row-{{ $product->id }}">
              <td class="">{{ $serialNumber++ }}</td>
              <td class="table-action ">
                <div class="d-flex">
                  @if ($canEdit)
                    <a href="javascript:void(0);" onclick="fetchVariant('{{ $hashedID }}')"
                      class="action-icon text-info" title="Edit"><i class="ri-pencil-line"></i></a>
                  @else
                    <a href="javascript:void(0);" class="action-icon text-info disabled-link" title="Edit"><i
                        class="ri-pencil-line"></i></a>
                  @endif
                  @if ($canDelete)
                    <a href="javascript:void(0);" onclick="deleteRecord('{{ $hashedID }}')"
                      class="action-icon text-danger" title="Delete"><i class="ri-delete-bin-line"></i></a>
                  @else
                    <a href="javascript:void(0);" class="action-icon text-danger disabled-link" title="Delete"><i
                        class="ri-delete-bin-line"></i></a>
                  @endif
                </div>
              </td>
              <td class="nowrap">
                <div class="d-flex justify-content-start align-items-center">
                  <i class="{{ $product->icon }} font-24 me-1"></i> {{ $product->name }}
                </div>
              </td>
              <td class="nowrap">{{ $product->sku }}</td>
              <td class="nowrap">
                <span> {{ displayPrice($product->regular_price) }}</span>
              </td>
              <td class="">
                <div class="product_media_stack">
                  @if ($product->images->isEmpty())
                    <div class="imgblk">
                      <img src="{{ asset('public/backend/assetss/images/products/product_thumb.jpg') }}"
                        alt="Product Placeholder">
                    </div>
                    <div class="icn">0</div>
                  @else
                    <div class="imgblk">
                      @php
                        $firstImage = $product->images->first();
                        $mediaPath =
                            $basePath .
                            ($firstImage->gallery->file_type === 'video/mp4' ? '/videos/' : '/images/') .
                            $firstImage->gallery->file_name;
                      @endphp
                      @if ($firstImage->gallery->file_type === 'video/mp4')
                        <video src="{{ $mediaPath }}" width="78px" />
                      @else
                        <img src="{{ $mediaPath }}" alt="{{ $product->name ?? 'Product Image' }}" />
                      @endif
                    </div>
                    <div class="icn">{{ $product->images->count() }}</div>
                  @endif
                </div>
              </td>
              <td class="">
                <span class="badge badge-{{ $product->status ? 'success' : 'danger' }}-lighten"
                  title="{{ $product->status ? 'Active' : 'Inactive' }}" id="status_{{ $hashedID }}"
                  {{ $canEdit ? 'role=button tabindex=0 onclick=changeStatus("' . $hashedID . '")' : '' }}>
                  {{ $product->status ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td class=" updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src={{ userImageById('admin', $product->created_by)['thumbnail'] }} alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ $product->created_by ? userNameById('admin', $product->created_by) : 'N/A' }}
                    <span>{{ convertDateTimeHours($product->created_at) }}</span>
                  </div>
                </div>
              </td>
              <td class=" updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src={{ userImageById('admin', $product->updated_by)['thumbnail'] }} alt="user-image"
                      width="32" class="rounded-circle">
                  </span>
                  <div class="inf">
                    {{ $product->updated_by ? userNameById('admin', $product->updated_by) : 'N/A' }}
                    <span>{{ convertDateTimeHours($product->updated_at) }}</span>
                  </div>
                </div>
              </td>
            </tr>
          @endforeach
        @else
          <tr wire:key="product-variations-empty-row">
            <td colspan="9" class="">
              <div role="alert" class="alert alert-danger text-center text-danger mb-0">
                No Product Variants Found
                @if ($activeFilterCount > 0)
                  <button type="button" class="btn btn-sm btn-link text-primary fw-semibold p-0 ms-2 align-baseline"
                    onclick="resetProductVariationsAllFilters()">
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
      @if ($productVariants->total() > 0)
        {{ $productVariants->links('vendor.livewire.bootstrap', ['scrollTo' => '.modules-list-page']) }}
      @else
        <div class="modern-pagination-container">
          <div class="modern-pagination-info">Showing <strong>0</strong> results</div>
        </div>
      @endif
    </div>
  </div>

  <!-- Product Variations Filter Modal -->
  <div class="modal fade order-summary-filter-modal modules-filter-modal" id="productVariationsFilterModal" tabindex="-1"
    aria-labelledby="productVariationsFilterModalLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content shadow-lg">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="order-summary-modal-icon">
              <i class="ri-filter-3-line"></i>
            </span>
            <div>
              <h5 class="modal-title mb-0" id="productVariationsFilterModalLabel">Filter Product Variations</h5>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" wire:ignore>
          <div class="mb-3">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalVariationSearch" class="form-label fw-semibold small text-secondary mb-0">Search Variations</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalVariationSearchBtn">
                Clear Search
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group modules-modal-search-group">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="ri-search-line"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalVariationSearch" placeholder="Search by variant name, SKU..." autocomplete="off">
            </div>
          </div>

          @if ($dropdown)
            <div class="mb-3">
              <label for="modalVariationProduct" class="form-label fw-semibold small text-secondary mb-1">Select Product</label>
              <select class="form-select order-summary-modal-input" id="modalVariationProduct">
                <option value="">All Products</option>
                @foreach ($products as $product)
                  <option value="{{ Hashids::encode($product['id']) }}">{{ $product['name'] }}</option>
                @endforeach
              </select>
            </div>
          @endif

          <div class="mb-1">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalVariationDateRange" class="form-label fw-semibold small text-secondary mb-0">Select Date</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalVariationDateBtn">
                Clear Date
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group" id="modalVariationDateRange" role="button" tabindex="0">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="mdi mdi-calendar-range"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalVariationDateDisplay" placeholder="Select date range" readonly style="cursor: pointer;">
            </div>
          </div>
        </div>

        <div class="modal-footer justify-content-between align-items-center">
          <button type="button" class="btn order-summary-modal-btn order-summary-modal-reset-btn" id="resetProductVariationsFiltersBtn">
            <i class="ri-refresh-line"></i>
            <span>Reset</span>
          </button>
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-cancel-btn" data-bs-dismiss="modal">
              Cancel
            </button>
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-apply-btn" id="applyProductVariationsFiltersBtn">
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
    function exportProductVariationsCSV(filtered = false) {
      var exportUrl = "{{ route('admin.product-variations.export') }}";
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

    function resetProductVariationsAllFilters() {
      var modalEl = document.getElementById("productVariationsFilterModal");
      var rootEl = modalEl ? modalEl.closest("[wire\\:id]") : null;
      if (rootEl && window.Livewire && typeof window.Livewire.find === "function") {
        var component = window.Livewire.find(rootEl.getAttribute("wire:id"));
        if (component) {
          component.set("productID", "", false);
          component.call("refresh");
          return;
        }
      }
      if (window.Livewire && typeof window.Livewire.dispatch === "function") {
        window.Livewire.dispatch("updateValue", [""]);
        window.Livewire.dispatch("refreshComponent");
      }
    }

    function changeStatus(id) {
      url = `{{ route('admin.product-variations.edit.status', ':id') }}`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      url = `{{ route('admin.product-variations.delete', ':id') }}`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`{{ route('admin.product-variations.delete.multiple') }}`);
    });

    $(document).ready(function() {
      var modalEl = document.getElementById("productVariationsFilterModal");
      if (!modalEl) return;

      var searchInput = document.getElementById("modalVariationSearch");
      var clearSearchBtn = document.getElementById("clearModalVariationSearchBtn");
      var productSelect = document.getElementById("modalVariationProduct");
      var dateDisplay = document.getElementById("modalVariationDateDisplay");
      var clearDateBtn = document.getElementById("clearModalVariationDateBtn");
      var applyBtn = document.getElementById("applyProductVariationsFiltersBtn");
      var resetBtn = document.getElementById("resetProductVariationsFiltersBtn");
      var $dateWrap = $("#modalVariationDateRange");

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

      function applyToLivewire(searchVal, productVal, startFormatted, endFormatted) {
        var rootEl = modalEl.closest("[wire\\:id]");
        if (rootEl && window.Livewire && typeof window.Livewire.find === "function") {
          var component = window.Livewire.find(rootEl.getAttribute("wire:id"));
          if (component) {
            component.set("search", searchVal, false);
            if (productSelect) {
              component.set("productID", productVal, false);
            }
            component.call("updateDateRange", startFormatted, endFormatted);
            return;
          }
        }
        if (window.Livewire && typeof window.Livewire.dispatch === "function") {
          if (productSelect) {
            window.Livewire.dispatch("updateValue", [productVal]);
          }
          window.Livewire.dispatch("updateDateRangeComponent", {
            start: startFormatted,
            end: endFormatted
          });
        }
      }

      if (window.jQuery && typeof $.fn.daterangepicker === "function" && $dateWrap.length) {
        $dateWrap.daterangepicker({
          autoUpdateInput: false,
          parentEl: "#productVariationsFilterModal",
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
        var syncEl = document.getElementById("productVariationsFilterSync");
        var curSearch = syncEl ? (syncEl.dataset.search || "") : "";
        var curProduct = syncEl ? (syncEl.dataset.product || "") : "";
        var curStart = syncEl ? (syncEl.dataset.start || "") : "";
        var curEnd = syncEl ? (syncEl.dataset.end || "") : "";

        if (searchInput) searchInput.value = curSearch;
        if (productSelect) productSelect.value = curProduct;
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
          var productVal = productSelect ? productSelect.value : "";
          var startVal = selectedStart ? selectedStart.format("YYYY-MM-DD 00:00:00") : null;
          var endVal = selectedEnd ? selectedEnd.format("YYYY-MM-DD 23:59:59") : null;
          applyToLivewire(searchVal, productVal, startVal, endVal);
          hideModal();
        });
      }

      if (resetBtn) {
        resetBtn.addEventListener("click", function() {
          if (searchInput) searchInput.value = "";
          if (productSelect) productSelect.value = "";
          syncSearchClearVisibility();
          updateDateUi(null, null);
          resetProductVariationsAllFilters();
          hideModal();
        });
      }
    });
  </script>
@endpush
