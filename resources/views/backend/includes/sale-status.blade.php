@props(['filter' => true, 'link' => false])
<div class="card border-0 dashboard-quicklinks card-h-100 sales-overview-card">
  <div class="d-flex card-header flex-wrap gap-2 justify-content-between align-items-center border-0 pb-0">
    <h4 class="header-title mb-0">Total Sales Overview
      @if ($link)
        <a href="{{ route('admin.sales-analytics') }}" title="View Full Sales Analytics"><i class="ri-arrow-right-up-line"></i></a>
      @endif
    </h4>

    <div class="d-flex align-items-center gap-2 ms-auto flex-wrap">
      @if ($filter)
        <div class="d-flex align-items-center ms-1">
          <label class="nowrap me-2 mb-0" for="salesStatusRange">Date Range:</label>

          <div class="input-group input-group-text font-14 bg-white" id="salesStatusRange" role="button" tabindex="0"
            title="Select date range" wire:ignore>
            <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
            <span></span>
          </div>

          <button type="button" class="btn btn-sm btn-outline-secondary ms-2 d-flex align-items-center justify-content-center"
            id="refreshSalesStatusBtn" title="Refresh Total Sales Overview" aria-label="Refresh Total Sales Overview">
            <i class="mdi mdi-refresh font-16" id="refreshSalesStatusIcon"></i>
          </button>
        </div>
      @endif

      <div class="dropdown">
        <a href="javascript:void(0);" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown"
          aria-expanded="false" title="More options" aria-label="Total sales overview options">
          <i class="mdi mdi-dots-vertical"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-end">
          <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2" id="downloadPngSales">
            <i class="mdi mdi-image-outline font-16"></i>
            <span>Download PNG</span>
          </a>
          <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2" id="downloadCsvSales">
            <i class="mdi mdi-file-delimited-outline font-16"></i>
            <span>Download CSV</span>
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="card-body pt-2">
    <div class="row g-2 mb-3" id="salesOverviewSummaryRow">
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="sales-overview-kpi sales-kpi-total">
          <div class="sales-overview-kpi-icon">
            <i class="mdi mdi-cash-multiple"></i>
          </div>
          <div class="min-w-0">
            <span class="sales-overview-kpi-label">Total Sales</span>
            <h4 class="sales-overview-kpi-value mb-0" id="salesOverviewTotalSales">--</h4>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="sales-overview-kpi sales-kpi-orders">
          <div class="sales-overview-kpi-icon">
            <i class="mdi mdi-cart-check"></i>
          </div>
          <div class="min-w-0">
            <span class="sales-overview-kpi-label">Order Count</span>
            <h4 class="sales-overview-kpi-value mb-0" id="salesOverviewOrderCount">--</h4>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="sales-overview-kpi sales-kpi-aov">
          <div class="sales-overview-kpi-icon">
            <i class="mdi mdi-chart-line-variant"></i>
          </div>
          <div class="min-w-0">
            <span class="sales-overview-kpi-label">Avg. Order Value</span>
            <h4 class="sales-overview-kpi-value mb-0" id="salesOverviewAvgOrder">--</h4>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="sales-overview-kpi sales-kpi-peak">
          <div class="sales-overview-kpi-icon">
            <i class="mdi mdi-trophy-outline"></i>
          </div>
          <div class="min-w-0">
            <span class="sales-overview-kpi-label">Peak Period</span>
            <div class="d-flex align-items-baseline gap-2 flex-wrap">
              <h4 class="sales-overview-kpi-value mb-0" id="salesOverviewPeakAmount">--</h4>
              <span class="sales-overview-kpi-sub" id="salesOverviewPeakPeriod"></span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="alert alert-danger py-2 px-3 small d-none mb-2" id="salesStatusChartError" role="alert"></div>

    <div class="sales-overview-chart-wrap" id="salesStatusChartWrap">
      <div id="salesStatusChart"></div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const chartElement = document.getElementById('salesStatusChart');
      const chartWrap = document.getElementById('salesStatusChartWrap');
      const totalSalesEl = document.getElementById('salesOverviewTotalSales');
      const orderCountEl = document.getElementById('salesOverviewOrderCount');
      const avgOrderEl = document.getElementById('salesOverviewAvgOrder');
      const peakAmountEl = document.getElementById('salesOverviewPeakAmount');
      const peakPeriodEl = document.getElementById('salesOverviewPeakPeriod');
      const errorEl = document.getElementById('salesStatusChartError');
      const refreshBtn = document.getElementById('refreshSalesStatusBtn');
      const refreshIcon = document.getElementById('refreshSalesStatusIcon');
      const downloadPngBtn = document.getElementById('downloadPngSales');
      const downloadCsvBtn = document.getElementById('downloadCsvSales');

      const startOfYear = moment().startOf('year');
      const today = moment();
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
      const endpointUrl = @json(parse_url(route('admin.reports.sale-status-json'), PHP_URL_PATH));

      let chart = null;
      let activeStart = startOfYear.clone();
      let activeEnd = today.clone();
      let currencySymbol = '₹';
      let isLoading = false;

      const setLoadingState = (loading) => {
        isLoading = loading;
        if (refreshBtn) refreshBtn.disabled = loading;
        if (refreshIcon) refreshIcon.classList.toggle('mdi-spin', loading);
        if (chartWrap) chartWrap.classList.toggle('is-loading', loading);
      };

      const updateDateRangeLabel = (start, end) => {
        $('#salesStatusRange span').html(`${start.format('MMMM D, YYYY')} - ${end.format('MMMM D, YYYY')}`);
      };

      const updateSummaryCards = (summary) => {
        if (!summary) return;
        if (summary.currency_symbol) {
          currencySymbol = summary.currency_symbol;
        }
        if (totalSalesEl) {
          totalSalesEl.textContent = summary.formatted_total_sales ?? `${currencySymbol}0.00`;
        }
        if (orderCountEl) {
          orderCountEl.textContent = summary.formatted_order_count ?? '0';
        }
        if (avgOrderEl) {
          avgOrderEl.textContent = summary.formatted_avg_order_value ?? `${currencySymbol}0.00`;
        }
        if (peakAmountEl) {
          peakAmountEl.textContent = summary.formatted_peak_sales ?? `${currencySymbol}0.00`;
        }
        if (peakPeriodEl) {
          peakPeriodEl.textContent = summary.peak_period && summary.peak_period !== '--' ? `(${summary.peak_period})` : '';
        }
      };

      const formatSalesValue = (val, decimals = 2) => {
        const numeric = Number(val ?? 0);
        return `${currencySymbol}${numeric.toLocaleString(undefined, {
          minimumFractionDigits: decimals,
          maximumFractionDigits: decimals
        })}`;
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
            const summary = options.summary || null;
            delete options.summary;
            updateSummaryCards(summary);

            if (options.dataLabels) {
              options.dataLabels.formatter = (val, { seriesIndex }) => {
                const numeric = Number(val ?? 0);
                if (!Number.isFinite(numeric) || numeric === 0) return '';
                return seriesIndex === 0
                  ? `${currencySymbol}${numeric.toLocaleString(undefined, { maximumFractionDigits: 2 })}`
                  : Math.round(numeric).toLocaleString();
              };
            }

            if (options.yaxis) {
              const yAxes = Array.isArray(options.yaxis) ? options.yaxis : [options.yaxis];
              yAxes.forEach((axis, idx) => {
                axis.labels = axis.labels || {};
                axis.labels.formatter = val => {
                  const numeric = Number(val ?? 0);
                  if (!Number.isFinite(numeric)) return '';
                  if (idx === 0) {
                    return `${currencySymbol}${numeric.toLocaleString(undefined, { maximumFractionDigits: 0 })}`;
                  }
                  const rounded = Math.round(numeric);
                  return Math.abs(numeric - rounded) < 1e-6 ? rounded.toLocaleString() : '';
                };
              });
            }

            options.tooltip = {
              shared: true,
              intersect: false,
              y: {
                formatter: (val, { seriesIndex }) => {
                  if (val === null || val === undefined) return '';
                  return seriesIndex === 0
                    ? formatSalesValue(val, 2)
                    : Math.round(Number(val)).toLocaleString();
                }
              }
            };

            if (chart) chart.destroy();
            chart = new ApexCharts(chartElement, options);
            return chart.render();
          })
          .catch(() => {
            if (errorEl) {
              errorEl.textContent = 'Unable to load total sales overview data. Please try refreshing again.';
              errorEl.classList.remove('d-none');
            }
          })
          .finally(() => {
            setLoadingState(false);
          });
      };

      @if ($filter)
        const picker = $('#salesStatusRange').daterangepicker({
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
          if (!chart || chart.w?.globals?.noData) return;
          const fileName = `total-sales-overview-${activeStart.format('YYYY-MM-DD')}-to-${activeEnd.format('YYYY-MM-DD')}.png`;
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
          if (!chart || chart.w?.globals?.noData) return;
          chart.exportToCSV({
            fileName: `total-sales-overview-${activeStart.format('YYYY-MM-DD')}-to-${activeEnd.format('YYYY-MM-DD')}`
          });
        });
      }
    });
  </script>
@endpush
