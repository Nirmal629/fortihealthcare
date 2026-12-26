@push('component-styles')
  <link rel="stylesheet" href="{{ asset('/public/backend/assetss/daterangepicker.css') }}">
@endpush

<div class="row ">
  <div class="col-xl-12 col-lg-12">
    <div class="card modern-layout-card card-h-100">

      @if ($headerShow)
        <!-- Modern Card Header (Matching Reference Image) -->
        <div class="modern-card-header">
        <div class="modern-header-title-wrap">
          <a href="javascript:history.back()" class="modern-back-btn" title="Back">
            <i class="ri-arrow-left-line"></i>
          </a>
          <div class="modern-title-group">
            <h2>{{ $cardHeader }}</h2>
            <p class="modern-subtitle">Viewing submissions and records</p>
          </div>
        </div>

        <div class="modern-action-buttons">
          {{-- Add New Button --}}
          @if ($addBtnShow)
            @if (hasUserPermission($addBtn))
              <a href="{{ route($addBtn) }}" id="addBtn" class="modern-btn-primary">
                <i class="ri-add-line"></i> Add New
              </a>
            @else
              <a href="javascript:void(0);" class="modern-btn-primary disabled-link" id="addBtn">
                <i class="ri-add-line"></i> Add New
              </a>
            @endif
          @endif

          @if ($exportBtnShow)
            {{-- Drive Export (Primary Split Dropdown Button matching Screenshot) --}}
            <div class="btn-group">
              <button type="button" class="modern-btn-primary" onclick="exportTableCSV(false, true)">
                <i class="ri-cloud-line"></i> Drive Export
              </button>
              <button type="button" class="modern-btn-primary dropdown-toggle dropdown-toggle-split px-2" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="ri-arrow-down-s-line"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                @if (hasUserPermission($exportUrl))
                  <a href="javascript:void(0);" class="dropdown-item" onclick="exportTableCSV(true, false)">
                    <i class="ri-file-list-line me-1"></i> Export Visible to CSV
                  </a>
                  <a href="javascript:void(0);" class="dropdown-item" onclick="exportTableCSV(false, true)">
                    <i class="ri-file-download-line me-1"></i> Export All to CSV
                  </a>
                @else
                  <a href="javascript:void(0);" class="dropdown-item disabled-link">Export Visible to CSV</a>
                  <a href="javascript:void(0);" class="dropdown-item disabled-link">Export All to CSV</a>
                @endif
              </div>
            </div>

            {{-- CSV Button (Matching Screenshot) --}}
            <button type="button" class="modern-btn-outline" onclick="exportTableCSV(false, true)" title="Download CSV">
              <i class="ri-download-2-line"></i> CSV
            </button>
          @endif

          @isset($headerActions)
            {{ $headerActions }}
          @endisset

          @if ($refreshBtnShow)
            {{-- Refresh Button --}}
            <button type="button" class="modern-btn-outline" id="refresh" title="Refresh">
              <i class="ri-refresh-line"></i>
            </button>
          @endif
        </div>
      </div>
      @endif

      <!-- Card Body / Table Container -->
      <div class="card-body p-0">
        {{ $slot }}
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script src="{{ asset('/public/backend/assetss/js/moment.min.js') }}"></script>
  <script src="{{ asset('/public/backend/assetss/js/daterangepicker.js') }}"></script>
  <script src="{{ asset('/public/common/js/ajax.js') }}?v={{ @filemtime(public_path('common/js/ajax.js')) ?: 1 }}"></script>
  <script>
    @if ($exportBtnShow)
      var exportUrl = "{{ $exportUrl ? route($exportUrl) : null }}";

      function exportTableCSV(o = !1) {
        exportUrl && $.ajax({
          url: exportUrl,
          method: "GET",
          data: {
            _token: "{{ csrf_token() }}"
          },
          success: function(r) {
            Livewire.dispatch("exportCSVComponent", [o])
          },
          error: function(o) {
            403 === o.status && swalNotify("Error!", "You do not have permission to export this data.", "error")
          }
        })
      }
    @endif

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
@endpush
