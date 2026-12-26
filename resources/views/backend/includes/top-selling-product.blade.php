@props(['filter' => true, 'link' => false])
<div class="card border-0 dashboard-quicklinks sales-trends-card">
  <div class="d-flex card-header flex-wrap gap-2 justify-content-between align-items-center border-0 pb-0">
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <h4 class="header-title mb-0">Sales Trends
        @if ($link)
          <a href="{{ route('admin.sales-analytics') }}" title="View Full Sales Analytics"><i class="ri-arrow-right-up-line"></i></a>
        @endif
      </h4>
      <span class="sales-trends-badge d-none" id="salesTrendsCountBadge"></span>
    </div>

    <div class="d-flex align-items-center gap-2 ms-auto flex-wrap">
      @if ($filter)
        <div class="d-flex align-items-center ms-1">
          <label class="nowrap me-2 mb-0" for="topSellingProductsRange">Date Range:</label>

          <div class="input-group input-group-text font-14 bg-white" id="topSellingProductsRange" role="button" tabindex="0"
            title="Select date range" wire:ignore>
            <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
            <span></span>
          </div>

          <button type="button" class="btn btn-sm btn-outline-secondary ms-2 d-flex align-items-center justify-content-center"
            id="refreshSalesTrendsBtn" title="Refresh Sales Trends" aria-label="Refresh Sales Trends">
            <i class="mdi mdi-refresh font-16" id="refreshSalesTrendsIcon"></i>
          </button>
        </div>
      @endif

      <div class="dropdown">
        <a href="javascript:void(0);" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown"
          aria-expanded="false" title="More options" aria-label="Sales trends options">
          <i class="mdi mdi-dots-vertical"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-end">
          <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2" id="downloadPngTop">
            <i class="mdi mdi-image-outline font-16"></i>
            <span>Download PNG</span>
          </a>
          <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2" id="downloadCsvTop">
            <i class="mdi mdi-file-delimited-outline font-16"></i>
            <span>Download CSV</span>
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="card-body pt-2">
    <div class="row g-2 mb-3" id="salesTrendsSummaryRow">
      <div class="col-12 col-md-4">
        <div class="sales-overview-kpi sales-kpi-total">
          <div class="sales-overview-kpi-icon">
            <i class="mdi mdi-star-outline"></i>
          </div>
          <div class="min-w-0">
            <span class="sales-overview-kpi-label">Top Selling Product</span>
            <h4 class="sales-overview-kpi-value text-truncate mb-0" id="salesTrendsTopProduct" title="--">--</h4>
            <span class="sales-overview-kpi-sub d-block text-truncate" id="salesTrendsTopMeta">No paid orders in range</span>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-4">
        <div class="sales-overview-kpi sales-kpi-aov">
          <div class="sales-overview-kpi-icon">
            <i class="mdi mdi-layers-triple-outline"></i>
          </div>
          <div class="min-w-0">
            <span class="sales-overview-kpi-label">Units Sold</span>
            <h4 class="sales-overview-kpi-value mb-0" id="salesTrendsTotalUnits">0</h4>
          </div>
        </div>
      </div>

      <div class="col-12 col-md-4">
        <div class="sales-overview-kpi sales-kpi-peak">
          <div class="sales-overview-kpi-icon">
            <i class="mdi mdi-cash-multiple"></i>
          </div>
          <div class="min-w-0">
            <span class="sales-overview-kpi-label">Product Revenue</span>
            <h4 class="sales-overview-kpi-value mb-0" id="salesTrendsTotalRevenue">--</h4>
          </div>
        </div>
      </div>
    </div>

    <div class="alert alert-danger py-2 px-3 small d-none mb-2" id="salesTrendsChartError" role="alert"></div>

    <div class="sales-trends-chart-wrap" id="salesTrendsChartWrap">
      <div id="topSellingProductsChart"></div>
      <div class="sales-trends-empty d-none" id="salesTrendsEmptyState">
        <div class="sales-trends-empty-icon">
          <i class="mdi mdi-chart-bar"></i>
        </div>
        <h6 class="mb-1 fw-semibold">No Product Sales Trends Yet</h6>
        <p class="text-muted small mb-0">Paid product orders for the selected date range will appear here as horizontal bars.</p>
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const chartElement = document.getElementById('topSellingProductsChart');
      const chartWrap = document.getElementById('salesTrendsChartWrap');
      const emptyStateEl = document.getElementById('salesTrendsEmptyState');
      const countBadgeEl = document.getElementById('salesTrendsCountBadge');
      const topProductEl = document.getElementById('salesTrendsTopProduct');
      const topMetaEl = document.getElementById('salesTrendsTopMeta');
      const totalUnitsEl = document.getElementById('salesTrendsTotalUnits');
      const totalRevenueEl = document.getElementById('salesTrendsTotalRevenue');
      const errorEl = document.getElementById('salesTrendsChartError');
      const refreshBtn = document.getElementById('refreshSalesTrendsBtn');
      const refreshIcon = document.getElementById('refreshSalesTrendsIcon');
      const downloadPngBtn = document.getElementById('downloadPngTop');
      const downloadCsvBtn = document.getElementById('downloadCsvTop');

      const startOfYear = moment().startOf('year');
      const today = moment();
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
      const endpointUrl = @json(parse_url(route('admin.reports.top-selling-products-json'), PHP_URL_PATH));

      let chart = null;
      let hasChartData = false;
      let activeStart = startOfYear.clone();
      let activeEnd = today.clone();
      let isLoading = false;

      const setLoadingState = (loading) => {
        isLoading = loading;
        if (refreshBtn) refreshBtn.disabled = loading;
        if (refreshIcon) refreshIcon.classList.toggle('mdi-spin', loading);
        if (chartWrap) chartWrap.classList.toggle('is-loading', loading);
      };

      const updateDateRangeLabel = (start, end) => {
        $('#topSellingProductsRange span').html(`${start.format('MMMM D, YYYY')} - ${end.format('MMMM D, YYYY')}`);
      };

      const updateExportAvailability = (enabled) => {
        [downloadPngBtn, downloadCsvBtn].forEach(btn => {
          if (!btn) return;
          btn.classList.toggle('disabled', !enabled);
          btn.setAttribute('aria-disabled', enabled ? 'false' : 'true');
        });
      };

      const updateSummary = (summary) => {
        if (!summary) return;
        const items = Array.isArray(summary.items) ? summary.items : [];
        hasChartData = Boolean(summary.has_data && items.length > 0);
        updateExportAvailability(hasChartData);

        if (countBadgeEl) {
          if (hasChartData) {
            countBadgeEl.textContent = `Top ${items.length}`;
            countBadgeEl.classList.remove('d-none');
          } else {
            countBadgeEl.classList.add('d-none');
          }
        }

        if (topProductEl) {
          topProductEl.textContent = summary.top_product_name || '--';
          topProductEl.title = summary.top_product_name || '--';
        }
        if (topMetaEl) {
          topMetaEl.textContent = hasChartData
            ? `${Number(summary.top_product_orders || 0).toLocaleString()} orders • ${Number(summary.top_product_units || 0).toLocaleString()} units`
            : '';
        }
        if (totalUnitsEl) {
          totalUnitsEl.textContent = Number(summary.total_units || 0).toLocaleString();
        }
        if (totalRevenueEl) {
          totalRevenueEl.textContent = summary.formatted_total_revenue || '₹0.00';
        }
      };

      const fetchChartData = (start, end) => {
        if (isLoading) return;
        setLoadingState(true);
        if (errorEl) {
          errorEl.classList.add('d-none');
          errorEl.textContent = '';
        }

        fetch(endpointUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
              start_date: start,
              end_date: end
            })
          })
          .then(response => response.ok ? response.json() : Promise.reject(response))
          .then(options => {
            const summary = options.summary || {};
            const items = Array.isArray(summary.items) ? summary.items : [];
            delete options.summary;

            updateSummary(summary);

            if (!summary.has_data || !items.length) {
              if (chart) {
                chart.destroy();
                chart = null;
              }
              chartElement.classList.add('d-none');
              if (emptyStateEl) emptyStateEl.classList.remove('d-none');
              return;
            }

            if (emptyStateEl) emptyStateEl.classList.add('d-none');
            chartElement.classList.remove('d-none');

            options.dataLabels = options.dataLabels || {};
            options.dataLabels.formatter = (val, { dataPointIndex }) => {
              const row = items[dataPointIndex];
              const numeric = Number(val ?? 0);
              if (!Number.isFinite(numeric) || numeric <= 0) return '';
              if (!row) return `${Math.round(numeric).toLocaleString()} orders`;
              return `${row.formatted_order_count} orders • ${row.formatted_units_sold} units`;
            };

            options.xaxis = options.xaxis || {};
            options.xaxis.labels = options.xaxis.labels || {};
            options.xaxis.labels.formatter = val => {
              const numeric = Number(val);
              if (!Number.isFinite(numeric)) return val ?? '';
              const rounded = Math.round(numeric);
              return Math.abs(numeric - rounded) < 1e-6 ? rounded.toLocaleString() : '';
            };

            options.tooltip = {
              x: {
                formatter: (val, { dataPointIndex }) => items[dataPointIndex]?.product_name || val
              },
              y: {
                formatter: (val, { dataPointIndex }) => {
                  const row = items[dataPointIndex];
                  const ordersText = `${Math.round(Number(val ?? 0)).toLocaleString()} orders`;
                  if (!row) return ordersText;
                  return `${ordersText} • ${row.formatted_units_sold} units • ${row.formatted_revenue}`;
                }
              }
            };

            if (chart) chart.destroy();
            chart = new ApexCharts(chartElement, options);
            return chart.render();
          })
          .catch(() => {
            hasChartData = false;
            updateExportAvailability(false);
            if (errorEl) {
              errorEl.textContent = 'Unable to load sales trends data. Please try refreshing again.';
              errorEl.classList.remove('d-none');
            }
          })
          .finally(() => {
            setLoadingState(false);
          });
      };

      @if ($filter)
        const picker = $('#topSellingProductsRange').daterangepicker({
          startDate: startOfYear,
          endDate: today,
          opens: 'left',
          locale: {
            format: 'YYYY-MM-DD'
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
        }, (start, end) => {
          activeStart = start.clone();
          activeEnd = end.clone();
          updateDateRangeLabel(activeStart, activeEnd);
          fetchChartData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));
        });

        updateDateRangeLabel(activeStart, activeEnd);
        fetchChartData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));

        if (refreshBtn) {
          refreshBtn.addEventListener('click', () => {
            const pickerInstance = picker.data('daterangepicker');
            if (pickerInstance) {
              pickerInstance.setStartDate(activeStart);
              pickerInstance.setEndDate(activeEnd);
            }
            updateDateRangeLabel(activeStart, activeEnd);
            fetchChartData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));
          });
        }
      @else
        fetchChartData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));
      @endif

      if (downloadPngBtn) {
        downloadPngBtn.addEventListener('click', () => {
          if (!chart || !hasChartData) return;
          const fileName = `sales-trends-${activeStart.format('YYYY-MM-DD')}-to-${activeEnd.format('YYYY-MM-DD')}.png`;
          chart.dataURI().then(({ imgURI, blob }) => {
            if (blob && navigator.msSaveOrOpenBlob) {
              navigator.msSaveOrOpenBlob(blob, fileName);
              return;
            }
            const link = document.createElement('a');
            link.href = imgURI;
            link.download = fileName;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
          });
        });
      }

      if (downloadCsvBtn) {
        downloadCsvBtn.addEventListener('click', () => {
          if (!chart || !hasChartData) return;
          chart.exportToCSV({
            fileName: `sales-trends-${activeStart.format('YYYY-MM-DD')}-to-${activeEnd.format('YYYY-MM-DD')}`
          });
        });
      }
    });
  </script>
@endpush
