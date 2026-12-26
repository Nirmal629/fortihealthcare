<?php $__env->startPush('component-styles'); ?>
  <link rel="stylesheet" href="<?php echo e(asset('/public/backend/assetss/daterangepicker.css')); ?>">
<?php $__env->stopPush(); ?>

<div class="row ">
  <div class="col-xl-12 col-lg-12">
    <div class="card modern-layout-card card-h-100">

      <?php if($headerShow): ?>
        <!-- Modern Card Header (Matching Reference Image) -->
        <div class="modern-card-header">
        <div class="modern-header-title-wrap">
          <a href="javascript:history.back()" class="modern-back-btn" title="Back">
            <i class="ri-arrow-left-line"></i>
          </a>
          <div class="modern-title-group">
            <h2><?php echo e($cardHeader); ?></h2>
            <p class="modern-subtitle">Viewing submissions and records</p>
          </div>
        </div>

        <div class="modern-action-buttons">
          
          <?php if($addBtnShow): ?>
            <?php if(hasUserPermission($addBtn)): ?>
              <a href="<?php echo e(route($addBtn)); ?>" id="addBtn" class="modern-btn-primary">
                <i class="ri-add-line"></i> Add New
              </a>
            <?php else: ?>
              <a href="javascript:void(0);" class="modern-btn-primary disabled-link" id="addBtn">
                <i class="ri-add-line"></i> Add New
              </a>
            <?php endif; ?>
          <?php endif; ?>

          <?php if($exportBtnShow): ?>
            
            <div class="btn-group">
              <button type="button" class="modern-btn-primary" onclick="exportTableCSV(false, true)">
                <i class="ri-cloud-line"></i> Drive Export
              </button>
              <button type="button" class="modern-btn-primary dropdown-toggle dropdown-toggle-split px-2" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ri-arrow-down-s-line"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                <?php if(hasUserPermission($exportUrl)): ?>
                  <a href="javascript:void(0);" class="dropdown-item" onclick="exportTableCSV(true, false)">
                    <i class="ri-file-list-line me-1"></i> Export Visible to CSV
                  </a>
                  <a href="javascript:void(0);" class="dropdown-item" onclick="exportTableCSV(false, true)">
                    <i class="ri-file-download-line me-1"></i> Export All to CSV
                  </a>
                <?php else: ?>
                  <a href="javascript:void(0);" class="dropdown-item disabled-link">Export Visible to CSV</a>
                  <a href="javascript:void(0);" class="dropdown-item disabled-link">Export All to CSV</a>
                <?php endif; ?>
              </div>
            </div>

            
            <button type="button" class="modern-btn-outline" onclick="exportTableCSV(false, true)" title="Download CSV">
              <i class="ri-download-2-line"></i> CSV
            </button>
          <?php endif; ?>

          <?php if(isset($headerActions)): ?>
            <?php echo e($headerActions); ?>

          <?php endif; ?>

          <?php if($refreshBtnShow): ?>
            
            <button type="button" class="modern-btn-outline" id="refresh" title="Refresh">
              <i class="ri-refresh-line"></i>
            </button>
          <?php endif; ?>
        </div>
      </div>
      <?php endif; ?>

      <!-- Card Body / Table Container -->
      <div class="card-body p-0">
        <?php echo e($slot); ?>

      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script src="<?php echo e(asset('/public/backend/assetss/js/moment.min.js')); ?>"></script>
  <script src="<?php echo e(asset('/public/backend/assetss/js/daterangepicker.js')); ?>"></script>
  <script src="<?php echo e(asset('/public/common/js/ajax.js')); ?>?v=<?php echo e(@filemtime(public_path('common/js/ajax.js')) ?: 1); ?>"></script>
  <script>
    <?php if($exportBtnShow): ?>
      var exportUrl = "<?php echo e($exportUrl ? route($exportUrl) : null); ?>";

      function exportTableCSV(o = !1) {
        exportUrl && $.ajax({
          url: exportUrl,
          method: "GET",
          data: {
            _token: "<?php echo e(csrf_token()); ?>"
          },
          success: function(r) {
            Livewire.dispatch("exportCSVComponent", [o])
          },
          error: function(o) {
            403 === o.status && swalNotify("Error!", "You do not have permission to export this data.", "error")
          }
        })
      }
    <?php endif; ?>

    function updateBadgeStatus(id, t) {
      const isActive = t == true || t == 1;
      const status = (t == 2) ? "Revoked" : (isActive) ? "Active" : "Inactive";
      const addClass = (isActive) ? "badge-success-lighten" : "badge-danger-lighten";
      const removeClass = (isActive) ? "badge-danger-lighten" : "badge-success-lighten";

      $("#status_" + id).removeClass(removeClass).addClass(addClass).text(status);
    }

    function clearCheckbox() {
      if (typeof mainCheckbox !== 'undefined') mainCheckbox.prop("checked", !1);
      if (typeof checkboxes !== 'undefined') checkboxes.prop("checked", !1);
      if (typeof deleteBtn !== 'undefined') deleteBtn.hide();
    }

    $("#refresh").on("click", (function() {
      Livewire.dispatch("refreshComponent");
      $("#reportrange").trigger("cancel.daterangepicker");
    }));

    $((function() {
      var e = null,
        t = null;

      function n(e, t) {
        if ($("#reportrange").length) {
          e && t ? ($("#reportrange span").html(e.format("MMMM D, YYYY") + " - " + t.format("MMMM D, YYYY")), e = e
            .format("YYYY-MM-DD 00:00:00"), t = t.format("YYYY-MM-DD 23:59:59")) : $("#reportrange span").html(
            "Select a Date");
          if (window.Livewire && typeof window.Livewire.dispatch === 'function') {
            Livewire.dispatch("updateDateRangeComponent", {
              start: e,
              end: t
            });
          }
        }
      }

      if ($("#reportrange").length) {
        $("#reportrange").daterangepicker({
          startDate: moment(),
          endDate: moment(),
          maxDate: moment(),
          ranges: {
            Today: [moment(), moment()],
            Yesterday: [moment().subtract(1, "days"), moment().subtract(1, "days")],
            "Last 7 Days": [moment().subtract(6, "days"), moment()],
            "Last 30 Days": [moment().subtract(29, "days"), moment()],
            "This Month": [moment().startOf("month"), moment().endOf("month")],
            "Last Month": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")]
          }
        }, (function(e, t) {
          n(e, t)
        }));
        n(e, t);
        $("#reportrange").on("apply.daterangepicker", (function(e, t) {
          n(t.startDate, t.endDate)
        }));
        $("#reportrange").on("cancel.daterangepicker", (function() {
          n(e = null, t = null)
        }));
      }
    }));
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/components/list-card.blade.php ENDPATH**/ ?>