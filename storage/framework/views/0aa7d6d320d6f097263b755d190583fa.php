<div class="card border-0 dashboard-quicklinks <?php echo e($width ? 'card-h-' . $width : ''); ?>">
  <div class="d-flex card-header justify-content-between align-items-center border-0 pb-0">
    <h4 class="header-title">User Demographics</h4>
    <div class="dropdown ms-1">
      <a href="#" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown">
        <i class="mdi mdi-dots-vertical"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-end">
        <a href="<?php echo e(route('admin.user.demography.export')); ?>" class="dropdown-item">Export to CSV</a>
      </div>
    </div>
  </div>

  <div class="card-body pt-1 d-flex flex-column justify-content-center">
    <div id="user-demography-chart" style="min-height: 350px; width: 100%;"></div>
  </div>
</div>

<?php $__env->startPush('component-scripts'); ?>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const chartElement = document.querySelector("#user-demography-chart");
      if (!chartElement) return;
      let chart = null;

      fetch(`<?php echo e(route('admin.user.demography.chart')); ?>`)
        .then(res => res.ok ? res.json() : Promise.reject(res))
        .then(data => {
          const labels = Array.isArray(data.labels) ? data.labels : [];
          const series = (Array.isArray(data.series) ? data.series : []).map(Number);
          const hasData = series.length > 0 && series.some(val => val > 0);
          const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';

          const cardBody = chartElement.closest('.card-body');
          const bodyStyles = cardBody ? window.getComputedStyle(cardBody) : null;
          const verticalPadding = bodyStyles
            ? (parseFloat(bodyStyles.paddingTop) || 0) + (parseFloat(bodyStyles.paddingBottom) || 0)
            : 20;
          const targetHeight = cardBody && cardBody.clientHeight > 0
            ? Math.max(350, Math.floor(cardBody.clientHeight - verticalPadding))
            : 350;

          const options = {
            chart: {
              type: 'donut',
              height: targetHeight,
              toolbar: {
                show: false
              }
            },
            labels: hasData ? labels : ['No Data'],
            series: hasData ? series : [0],
            colors: hasData
              ? ['#008ffb', '#00e396', '#feb019', '#ff4560', '#775dd0', '#3f51b5', '#546e7a']
              : ['#e2e8f0'],
            stroke: {
              show: true,
              width: 2,
              colors: [isDark ? '#111827' : '#ffffff']
            },
            plotOptions: {
              pie: {
                donut: {
                  size: '65%'
                }
              }
            },
            dataLabels: {
              enabled: hasData,
              formatter: val => `${val.toFixed(1)}%`
            },
            legend: {
              show: true,
              position: 'bottom',
              horizontalAlign: 'center',
              fontSize: '13px',
              markers: {
                width: 10,
                height: 10,
                radius: 12
              },
              itemMargin: {
                horizontal: 10,
                vertical: 4
              }
            },
            tooltip: {
              enabled: hasData,
              y: {
                formatter: val => `${val} users`
              }
            }
          };

          if (chart) chart.destroy();
          chart = new ApexCharts(chartElement, options);
          chart.render();
        })
        .catch(console.error);
    });
  </script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\fortihealthcare\resources\views/backend/includes/deals-overview.blade.php ENDPATH**/ ?>