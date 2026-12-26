@props(['filter' => true, 'link' => false])
<div class="row">
  <div class="col-xl-12 col-lg-12">
    <div class="card border-0 dashboard-quicklinks">
      <div class="d-flex card-header flex-wrap gap-2 justify-content-between align-items-center border-0 pb-0">
        <h4 class="header-title mb-0">Revenue Overview
          {{-- @if ($link)
            <a href="{{ route('admin.sales-analytics') }}" title="Sales Analytics"><i class="ri-arrow-right-up-line"></i></a>
          @endif --}}
        </h4>

        <div class="d-flex align-items-center gap-2 ms-auto">
          @if ($filter)
            <div class="d-flex align-items-center ms-1">
              <label class="nowrap me-2 mb-0" for="revenuedateRange">Date Range:</label>

              <div class="input-group input-group-text font-14 bg-white" id="revenuedateRange" role="button"
                tabindex="0" title="Select date range" wire:ignore>
                <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
                <span></span>
              </div>

              <!-- Refresh Button -->
              <button type="button" class="btn btn-sm btn-outline-secondary ms-2 d-flex align-items-center justify-content-center"
                id="refreshRevenueBtn" title="Refresh Revenue Overview" aria-label="Refresh Revenue Overview">
                <i class="mdi mdi-refresh font-16" id="refreshRevenueIcon"></i>
              </button>
            </div>
          @endif

          <div class="dropdown">
            <a href="javascript:void(0);" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown"
              aria-expanded="false" title="More options" aria-label="Revenue overview actions">
              <i class="mdi mdi-dots-vertical"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2" id="downloadPngRevenue">
                <i class="mdi mdi-image-outline font-16"></i>
                <span>Download PNG</span>
              </a>
              <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2" id="downloadCsvRevenue">
                <i class="mdi mdi-file-delimited-outline font-16"></i>
                <span>Download CSV</span>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="card-body pt-2">
        <div class="row g-2 mb-3" id="revenueSummaryRow">
          <div class="col-sm-6 col-md-4 col-xl-3">
            <div class="revenue-summary-card revenue-summary-sales">
              <div class="revenue-summary-icon">
                <i class="mdi mdi-cash-multiple"></i>
              </div>
              <div class="min-w-0">
                <span class="revenue-summary-label">Total Sales</span>
                <h4 class="revenue-summary-value mb-0" id="revenueTotalSales">--</h4>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-md-4 col-xl-3">
            <div class="revenue-summary-card revenue-summary-orders">
              <div class="revenue-summary-icon">
                <i class="mdi mdi-cart-check"></i>
              </div>
              <div class="min-w-0">
                <span class="revenue-summary-label">Order Count</span>
                <h4 class="revenue-summary-value mb-0" id="revenueOrderCount">--</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="alert alert-danger py-2 px-3 small d-none mb-2" id="revenueChartError" role="alert"></div>
        <div id="revenueChart"></div>
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const chartElement = document.getElementById('revenueChart');
      const totalSalesEl = document.getElementById('revenueTotalSales');
      const orderCountEl = document.getElementById('revenueOrderCount');
      const errorEl = document.getElementById('revenueChartError');
      const refreshBtn = document.getElementById('refreshRevenueBtn');
      const refreshIcon = document.getElementById('refreshRevenueIcon');
      const downloadPngBtn = document.getElementById('downloadPngRevenue');
      const downloadCsvBtn = document.getElementById('downloadCsvRevenue');

      const startOfYear = moment().startOf('year');
      const today = moment();

      let chart = null;
      let activeStart = startOfYear.clone();
      let activeEnd = today.clone();
      let currencySymbol = '₹';
      let isLoading = false;

      const setLoadingState = (loading) => {
        isLoading = loading;
        if (refreshBtn) refreshBtn.disabled = loading;
        if (refreshIcon) refreshIcon.classList.toggle('mdi-spin', loading);
      };

      const updateDateRangeLabel = (start, end) => {
        $('#revenuedateRange span').html(`${start.format('MMMM D, YYYY')} - ${end.format('MMMM D, YYYY')}`);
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

        fetch('{{ route('admin.revenue-overview-json') }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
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
              errorEl.textContent = 'Unable to load revenue overview data. Please try refreshing again.';
              errorEl.classList.remove('d-none');
            }
          })
          .finally(() => {
            setLoadingState(false);
          });
      };

      @if ($filter)
        const picker = $('#revenuedateRange').daterangepicker({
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
          const fileName = `revenue-overview-${activeStart.format('YYYY-MM-DD')}-to-${activeEnd.format('YYYY-MM-DD')}.png`;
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
            fileName: `revenue-overview-${activeStart.format('YYYY-MM-DD')}-to-${activeEnd.format('YYYY-MM-DD')}`
          });
        });
      }
    });
  </script>
@endpush
