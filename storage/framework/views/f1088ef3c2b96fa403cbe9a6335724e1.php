<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['filter' => true, 'link' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['filter' => true, 'link' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div class="card border-0 dashboard-quicklinks card-h-100">
  <div class="d-flex card-header justify-content-between align-items-center border-0 pb-0">
    <h4 class="header-title">New & Returning Customers This week
      <?php if($link): ?>
        <a href="<?php echo e(route('admin.customer-analytics')); ?>" title="Sales Analytics"><i class="ri-arrow-right-up-line"></i></a>
      <?php endif; ?>
    </h4>

    <div class="d-flex align-items-center gap-2 ms-auto">
      <?php if($filter): ?>
        <div class="dropdown ms-1">
          <div class="d-flex me-2">
            <div class="input-group input-group-text font-14 bg-white" id="newAndReturningCustomerStatusRange" wire:ignore>
              <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
              <span></span>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <div class="dropdown">
        <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="mdi mdi-dots-vertical"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-end">
          <a href="javascript:void(0);" class="dropdown-item" id="downloadPngCustomerAnalytics">
            Download PNG
          </a>
          <a href="javascript:void(0);" class="dropdown-item" id="downloadCsvCustomerAnalytics">
            Download CSV
          </a>
        </div>
      </div>
    </div>
  </div>
  <div class="card-body pt-1 d-flex flex-column">
    <div id="newVsReturningChart" class="w-100 flex-grow-1"></div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
<script>

let allowZoomInOut = <?php echo json_encode($zoomInOut, 15, 512) ?>; // Default is true if not passed
document.addEventListener('DOMContentLoaded', () => {
    const chartElement = document.getElementById("newVsReturningChart");
      let chart = null;

      document.getElementById('downloadPngCustomerAnalytics').addEventListener('click', () => {
        if (chart) {
          chart.dataURI().then(({
            imgURI
          }) => {
            const link = document.createElement("a");
            const timestamp = new Date().toLocaleString('sv-SE').replace(/[: ]/g, '-');
            link.href = imgURI;
            link.download = `customer-analytics-status-${timestamp}.png`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
          });
        }
      });

      document.getElementById('downloadCsvCustomerAnalytics').addEventListener('click', () => {
        if (chart) {
          chart.exportToCSV();
        }
      });

    const fetchChartData = (start, end) => {
      fetch('<?php echo e(route('admin.reports.new-vs-returning-customers')); ?>', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
          },
          body: JSON.stringify({
            start_date: start,
            end_date: end
          })
        })
        .then(r => r.ok ? r.json() : Promise.reject(r))
        .then(options => {
          // Render chart at full card-body height to eliminate extra bottom gap
          if (chart) chart.destroy();

          const cardBody = chartElement.closest('.card-body');
          const bodyStyles = cardBody ? window.getComputedStyle(cardBody) : null;
          const verticalPadding = bodyStyles
            ? (parseFloat(bodyStyles.paddingTop) || 0) + (parseFloat(bodyStyles.paddingBottom) || 0)
            : 20;
          const targetHeight = cardBody && cardBody.clientHeight > 0
            ? Math.max(options.chart?.height || 350, Math.floor(cardBody.clientHeight - verticalPadding))
            : (options.chart?.height || 350);

          options.chart = {
            ...options.chart,
            height: targetHeight,
            parentHeightOffset: 0,
            zoom: {
              enabled: allowZoomInOut
            }
          };

          options.grid = {
            ...(options.grid || {}),
            padding: {
              ...((options.grid && options.grid.padding) || {}),
              bottom: 0
            }
          };

          options.xaxis = {
            ...(options.xaxis || {}),
            labels: {
              ...((options.xaxis && options.xaxis.labels) || {}),
              hideOverlappingLabels: false
            }
          };

          // Optional: format dataLabels and yAxis labels
          if (options.dataLabels)
            options.dataLabels.formatter = val => val?.toLocaleString() || '';

          if (options.yaxis)
            (Array.isArray(options.yaxis) ? options.yaxis : [options.yaxis]).forEach(axis => {
              if (axis.labels) axis.labels.formatter = val => val?.toLocaleString() || '';
            });

          // Tooltip
          options.tooltip = {
            y: {
              formatter: val => Number(val).toLocaleString(undefined, {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
              })
            }
          };

          chart = new ApexCharts(chartElement, options);
          chart.render();
        });
    };


    //const startOfWeek = moment().subtract(1, 'week').startOf('week').format('YYYY-MM-DD'); // Previous Week
    /* const startOfWeek = moment().startOf('isoWeek').format('YYYY-MM-DD 00:00:00'); Week from Monday to Sunday
    const endOfWeek = moment().endOf('isoWeek').format('YYYY-MM-DD 23:59:59'); */

    // Week from Sunday to Saturday
    /* const startOfWeek = moment().startOf('week').format('YYYY-MM-DD 00:00:00');
    const endOfWeek = moment().endOf('week').format('YYYY-MM-DD 23:59:59');

    <?php if($filter): ?>
      const picker = $('#newAndReturningCustomerStatusRange').daterangepicker({
        startDate: startOfWeek,
        endDate: endOfWeek,
        opens: 'left',
        locale: {
          format: 'YYYY-MM-DD 00:00:00'
        },
        ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf(
            'month')],
          'This Year': [moment().startOf('year'), moment().endOf('year')]
        }
      }, (start, end) => {
        $('#newAndReturningCustomerStatusRange span').html(`${start.format('MMMM D, YYYY 00:00:00')} - ${end.format('MMMM D, YYYY 23:59:59')}`);
        fetchChartData(start.format('YYYY-MM-DD 00:00:00'), end.format('YYYY-MM-DD 23:59:59'));
      });

      $('#newAndReturningCustomerStatusRange span').html(
        `${moment(startOfWeek).format('MMMM D, YYYY 00:00:00')} - ${moment(endOfWeek).format('MMMM D, YYYY 23:59:59')}`);
      fetchChartData(startOfWeek, endOfWeek);
    <?php else: ?>
      fetchChartData(startOfWeek, endOfWeek);
    <?php endif; ?> */

    const startOfWeek = moment().startOf('week').format('YYYY-MM-DD');
    const endOfWeek = moment().endOf('week').format('YYYY-MM-DD');

    <?php if($filter): ?>
      const picker = $('#newAndReturningCustomerStatusRange').daterangepicker({
        startDate: startOfWeek,
        endDate: endOfWeek,
        opens: 'left',
        locale: {
          format: 'MMMM D, YYYY' // Changed to exclude time
        },
        ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
          'This Year': [moment().startOf('year'), moment().endOf('year')]
        }
      }, (start, end) => {
        $('#newAndReturningCustomerStatusRange span').html(`${start.format('MMMM D, YYYY')} - ${end.format('MMMM D, YYYY')}`); // Exclude time
        fetchChartData(start.format('YYYY-MM-DD'), end.format('YYYY-MM-DD')); // Pass dates without time
      });

      $('#newAndReturningCustomerStatusRange span').html(
        `${moment(startOfWeek).format('MMMM D, YYYY')} - ${moment(endOfWeek).format('MMMM D, YYYY')}`); // Exclude time
      fetchChartData(startOfWeek, endOfWeek);
    <?php else: ?>
      fetchChartData(startOfWeek, endOfWeek);
    <?php endif; ?>
    });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/backend/includes/customer-analytics/new-vs-returning-customers.blade.php ENDPATH**/ ?>