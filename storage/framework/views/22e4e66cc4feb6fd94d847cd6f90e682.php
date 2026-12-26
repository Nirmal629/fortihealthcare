<?php
  $activeSearch = trim((string) $search);
  $hasSearchFilter = $activeSearch !== '';
  $hasDateFilter = !empty($startDate) && !empty($endDate);
  $activeFilterCount = ($hasSearchFilter ? 1 : 0) + ($hasDateFilter ? 1 : 0);
  $activeStartYmd = $hasDateFilter ? \Carbon\Carbon::parse($startDate)->format('Y-m-d') : '';
  $activeEndYmd = $hasDateFilter ? \Carbon\Carbon::parse($endDate)->format('Y-m-d') : '';
  $activeDateLabel = $hasDateFilter
    ? \Carbon\Carbon::parse($startDate)->format('M d, Y') . ' - ' . \Carbon\Carbon::parse($endDate)->format('M d, Y')
    : '';
?>
<div>

  <div class="d-flex filter-small justify-content-between align-items-center modules-table-toolbar">
    <div class="modules-filter-left">
      <button type="button"
        class="btn order-summary-filter-btn modules-filter-trigger-btn <?php echo e($activeFilterCount > 0 ? 'has-active-filters' : ''); ?>"
        id="openCustomersFilterBtn"
        data-bs-toggle="modal"
        data-bs-target="#customersFilterModal">
        <i class="ri-filter-3-line"></i>
        <span>Filter</span>
        <!--[if BLOCK]><![endif]--><?php if($activeFilterCount > 0): ?>
          <span class="order-summary-filter-count"><?php echo e($activeFilterCount); ?></span>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
      </button>

      <!--[if BLOCK]><![endif]--><?php if($activeFilterCount > 0): ?>
        <div class="d-flex align-items-center flex-wrap gap-2 order-summary-active-chips">
          <!--[if BLOCK]><![endif]--><?php if($hasSearchFilter): ?>
            <span class="order-summary-filter-chip">
              <span>Search: <strong><?php echo e($activeSearch); ?></strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="$set('search', '')"
                title="Remove search filter" aria-label="Remove search filter">
                <i class="ri-close-line"></i>
              </button>
            </span>
          <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

          <!--[if BLOCK]><![endif]--><?php if($hasDateFilter): ?>
            <span class="order-summary-filter-chip">
              <span>Date: <strong><?php echo e($activeDateLabel); ?></strong></span>
              <button type="button" class="order-summary-chip-clear" wire:click="updateDateRange(null, null)"
                title="Remove date filter" aria-label="Remove date filter">
                <i class="ri-close-line"></i>
              </button>
            </span>
          <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

          <button type="button" class="btn btn-sm btn-link text-danger text-decoration-none px-1 py-0 order-summary-clear-all"
            wire:click="refresh">
            Clear All
          </button>
        </div>
      <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

      <span class="d-none" id="customersFilterSync"
        data-search="<?php echo e(e($activeSearch)); ?>"
        data-start="<?php echo e($activeStartYmd); ?>"
        data-end="<?php echo e($activeEndYmd); ?>"></span>
    </div>

    <div class="modules-filter-right">
      <!--[if BLOCK]><![endif]--><?php if(hasUserPermission('admin.customers.create')): ?>
        <a href="<?php echo e(route('admin.customers.create')); ?>" id="addBtn" class="modern-btn-primary">
          <i class="ri-add-line"></i> Add New
        </a>
      <?php else: ?>
        <a href="javascript:void(0);" class="modern-btn-primary disabled-link" id="addBtn">
          <i class="ri-add-line"></i> Add New
        </a>
      <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

      <div class="dropdown modules-more-dropdown" wire:ignore>
        <button type="button" class="modern-btn-outline dropdown-toggle arrow-none" id="modulesMoreActions"
          data-bs-toggle="dropdown" aria-expanded="false" title="More Options">
          <i class="mdi mdi-dots-vertical"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="modulesMoreActions">
          <!--[if BLOCK]><![endif]--><?php if(hasUserPermission('admin.customers.export')): ?>
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportCustomersCSV(true)">
              Export Visible to CSV
            </a>
            <a href="javascript:void(0);" class="dropdown-item" onclick="exportCustomersCSV(false)">
              Export All to CSV
            </a>
          <?php else: ?>
            <a href="javascript:void(0);" class="dropdown-item disabled-link">Export Visible to CSV</a>
            <a href="javascript:void(0);" class="dropdown-item disabled-link">Export All to CSV</a>
          <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
        </div>
      </div>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-centered mb-0">
      <?php
        $canEditGlobal = hasUserPermission('admin.customers.edit') || hasUserPermission('admin.users.edit');
        $canDeleteGlobal = hasUserPermission('admin.customers.delete') || hasUserPermission('admin.users.delete');
        $loggedInAdmin = user('admin');
      ?>
      <thead>
        <tr>
          <th class="">Sl.</th>
          <th class="">Action</th>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'first_name',
              'displayName' => 'Name',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'email',
              'displayName' => 'Email',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'phone',
              'displayName' => 'Phone',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'status',
              'displayName' => 'Status',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'last_login',
              'displayName' => 'Last Login',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <?php echo $__env->make('livewire.includes.datatable-header-sort', [
              'colName' => 'created_at',
              'displayName' => 'Joined Date',
          ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </tr>
      </thead>
      <tbody>
        <!--[if BLOCK]><![endif]--><?php if(count($customers) > 0): ?>
          <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $hashedID = Hashids::encode($customer->id);
              $canEditRow = $canEditGlobal;
              $canDeleteRow = $canDeleteGlobal;
            ?>
            <tr id="row_<?php echo e($hashedID); ?>" wire:key="customer-row-<?php echo e($customer->id); ?>">
              <td><?php echo e($serialNumber++); ?></td>
              <td class="table-action">
                <div class="d-flex">
                  <a href="<?php echo e($canEditRow ? route('admin.customers.edit', $hashedID) : 'javascript:void(0);'); ?>"
                    class="action-icon text-info <?php echo e($canEditRow ? '' : 'disabled-link'); ?>" title="Edit">
                    <i class="ri-pencil-line"></i>
                  </a>
                  <a href="javascript:void(0);"
                    class="action-icon text-danger <?php echo e($canDeleteRow ? '' : 'disabled-link'); ?>" title="Remove"
                    onclick="<?php echo e($canDeleteRow ? 'deleteRecord(' . json_encode($hashedID) . ')' : ''); ?>">
                    <i class="ri-delete-bin-line"></i>
                  </a>
                </div>
              </td>
              <td class="updatedby">
                <div class="thumb">
                  <span class="account-user-avatar">
                    <img src="<?php echo e(userImageById('', $customer->id)['thumbnail']); ?>" alt=""
                      title="<?php echo e(userNameById('', $customer->id)); ?>" class="rounded-circle" />
                  </span>
                  <div class="inf">
                    <?php echo e($customer->first_name); ?> <?php echo e($customer->last_name); ?>

                  </div>
                </div>
              </td>
              <td class="nowrap"><?php echo e($customer->email); ?></td>
              <td class="nowrap"><?php echo e($customer->phone ?? 'N/A'); ?></td>

              <td>
                <span class="badge badge-<?php echo e($customer->status == 1 ? 'success' : 'danger'); ?>-lighten"
                  title="<?php echo e($customer->status == 1 ? 'Active' : 'Revoked'); ?>" id="status_<?php echo e($hashedID); ?>"
                  <?php echo $canEditRow ? "role='button' tabindex='0' onclick='changeStatus(\"$hashedID\")'" : ''; ?>>
                  <?php echo e(__($customer->status == 1 ? 'Active' : 'Revoked')); ?>

                </span>

              </td>
              <td class="nowrap">
                <?php echo e($customer->last_login ? convertDateTimeHours($customer->last_login) : 'N/A'); ?>

              </td>
              <td class="updatedby">
                <div class="inf">
                  <span><?php echo e(convertDateTimeHours($customer->created_at)); ?></span>
                </div>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        <?php else: ?>
          <tr wire:key="customers-empty-row">
            <td colspan="8">
              <div role="alert" class="alert alert-danger text-center text-danger mb-0">
                No Users Found
                <!--[if BLOCK]><![endif]--><?php if($activeFilterCount > 0): ?>
                  <button type="button" class="btn btn-sm btn-link text-primary fw-semibold p-0 ms-2 align-baseline"
                    wire:click="refresh">
                    Reset Filters
                  </button>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
              </div>
            </td>
          </tr>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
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
      <!--[if BLOCK]><![endif]--><?php if($customers->total() > 0): ?>
        <?php echo e($customers->links('vendor.livewire.bootstrap', ['scrollTo' => '.modules-list-page'])); ?>

      <?php else: ?>
        <div class="modern-pagination-container">
          <div class="modern-pagination-info">Showing <strong>0</strong> results</div>
        </div>
      <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    </div>
  </div>

  <!-- Customers Filter Modal -->
  <div class="modal fade order-summary-filter-modal modules-filter-modal" id="customersFilterModal" tabindex="-1"
    aria-labelledby="customersFilterModalLabel" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content shadow-lg">
        <div class="modal-header">
          <div class="d-flex align-items-center gap-2">
            <span class="order-summary-modal-icon">
              <i class="ri-filter-3-line"></i>
            </span>
            <div>
              <h5 class="modal-title mb-0" id="customersFilterModalLabel">Filter Customers</h5>
            </div>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body" wire:ignore>
          <div class="mb-3">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalCustomerSearch" class="form-label fw-semibold small text-secondary mb-0">Search Customers</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalCustomerSearchBtn">
                Clear Search
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group modules-modal-search-group">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="ri-search-line"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalCustomerSearch" placeholder="Search by name, email, phone..." autocomplete="off">
            </div>
          </div>

          <div class="mb-1">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <label for="modalCustomerDateRange" class="form-label fw-semibold small text-secondary mb-0">Select Date</label>
              <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none order-summary-clear-date-btn d-none"
                id="clearModalCustomerDateBtn">
                Clear Date
              </button>
            </div>
            <div class="input-group order-summary-modal-date-group" id="modalCustomerDateRange" role="button" tabindex="0">
              <span class="input-group-text bg-transparent border-end-0 text-muted">
                <i class="mdi mdi-calendar-range"></i>
              </span>
              <input type="text" class="form-control border-start-0 bg-transparent order-summary-modal-input"
                id="modalCustomerDateDisplay" placeholder="Select date range" readonly style="cursor: pointer;">
            </div>
          </div>
        </div>

        <div class="modal-footer justify-content-between align-items-center">
          <button type="button" class="btn order-summary-modal-btn order-summary-modal-reset-btn" id="resetCustomersFiltersBtn">
            <i class="ri-refresh-line"></i>
            <span>Reset</span>
          </button>
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-cancel-btn" data-bs-dismiss="modal">
              Cancel
            </button>
            <button type="button" class="btn order-summary-modal-btn order-summary-modal-apply-btn" id="applyCustomersFiltersBtn">
              <i class="ri-check-line"></i>
              <span>Apply Filter</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    function exportCustomersCSV(filtered = false) {
      var exportUrl = "<?php echo e(route('admin.customers.export')); ?>";
      $.ajax({
        url: exportUrl,
        method: "GET",
        data: {
          _token: "<?php echo e(csrf_token()); ?>"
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
      const url = `<?php echo e(route('admin.customers.edit.status', ':id')); ?>`.replace(':id', id);
      changeStatusAjax(url, id);
    }

    function deleteRecord(id) {
      const url = `<?php echo e(route('admin.customers.delete', ':id')); ?>`.replace(':id', id);
      deleteAjax(url);
    }

    $("#deleteBtn").on("click", function() {
      deleteMultipleAjax(`<?php echo e(route('admin.customers.delete.multiple')); ?>`);
    });

    function resendLoginMail(id) {
      const url = `<?php echo e(route('admin.users.mail.resend', ':id')); ?>`.replace(':id', id);
      $.post(url, {
        _token: "<?php echo e(csrf_token()); ?>"
      }, (response) => {
        swalNotify(response.success ? "Success!" : "Oops!", response.message, response.success ? "success" : "error");
      });
    }

    $(document).ready(function() {
      var modalEl = document.getElementById("customersFilterModal");
      if (!modalEl) return;

      var searchInput = document.getElementById("modalCustomerSearch");
      var clearSearchBtn = document.getElementById("clearModalCustomerSearchBtn");
      var dateDisplay = document.getElementById("modalCustomerDateDisplay");
      var clearDateBtn = document.getElementById("clearModalCustomerDateBtn");
      var applyBtn = document.getElementById("applyCustomersFiltersBtn");
      var resetBtn = document.getElementById("resetCustomersFiltersBtn");
      var $dateWrap = $("#modalCustomerDateRange");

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
          parentEl: "#customersFilterModal",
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
        var syncEl = document.getElementById("customersFilterSync");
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
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/livewire/order-manage/customers-table.blade.php ENDPATH**/ ?>