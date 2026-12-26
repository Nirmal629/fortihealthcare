@props(['filter' => true])
<div class="col-xl-12 col-lg-12">
  <div class="card border-0 dashboard-quicklinks orders-donut-card">
    <div class="d-flex card-header flex-wrap gap-2 justify-content-between align-items-center border-0 pb-0">
      <h4 class="header-title mb-0">Orders Overview
        <a href="{{ route('admin.orders') }}" title="View All Orders"><i class="ri-arrow-right-up-line"></i></a>
      </h4>

      <div class="d-flex align-items-center gap-2 ms-auto flex-wrap">
        @if ($filter)
          <div class="d-flex align-items-center ms-1">
            <label class="nowrap me-2 mb-0" for="ordersOverviewDonutRange">Date Range:</label>

            <div class="input-group input-group-text font-14 bg-white" id="ordersOverviewDonutRange" role="button"
              tabindex="0" title="Select date range" wire:ignore>
              <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
              <span></span>
            </div>

            <button type="button" class="btn btn-sm btn-outline-secondary ms-2 d-flex align-items-center justify-content-center"
              id="refreshOrdersDonutBtn" title="Refresh Orders Overview" aria-label="Refresh Orders Overview">
              <i class="mdi mdi-refresh font-16" id="refreshOrdersDonutIcon"></i>
            </button>
          </div>
        @endif

        <div class="dropdown">
          <a href="javascript:void(0);" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown"
            aria-expanded="false" title="More options" aria-label="Orders overview options">
            <i class="mdi mdi-dots-vertical"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-end">
            <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2" id="downloadPngOrdersDonut">
              <i class="mdi mdi-image-outline font-16"></i>
              <span>Download PNG</span>
            </a>
            <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2" id="exportCsvOrdersDonut">
              <i class="mdi mdi-file-delimited-outline font-16"></i>
              <span>Export to CSV</span>
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="card-body pt-2">
      <div class="alert alert-danger py-2 px-3 small d-none mb-2" id="ordersDonutError" role="alert"></div>

      <div class="row g-3 align-items-center" id="ordersDonutBodyWrap">
        <div class="col-12 col-lg-5">
          <div class="orders-donut-chart-panel">
            <div id="inventory-donut-chart"></div>
            <div class="orders-donut-total-row">
              <div>
                <span class="orders-donut-total-label">Total Items Tracked</span>
                <h3 id="inventory-total" class="orders-donut-total-value mb-0">--</h3>
              </div>
              <div class="text-end">
                <span class="orders-donut-new-badge" id="inventory-new">+0 New Variants</span>
                <div class="text-muted small mt-1" id="inventory-month-label">{{ \Carbon\Carbon::now()->format('F Y') }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-7">
          <div class="row g-2" id="inventory-stats">
            <div class="col-12 col-sm-6">
              <div class="orders-status-card orders-status-completed">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center gap-2">
                    <span class="orders-status-icon"><i class="mdi mdi-check-circle-outline"></i></span>
                    <span class="orders-status-title">Completed</span>
                  </div>
                  <span class="orders-status-pct" id="completed-pct">0%</span>
                </div>
                <div class="d-flex align-items-baseline justify-content-between mb-2">
                  <h4 class="orders-status-count mb-0" id="completed-count">--</h4>
                  <span class="text-muted small">Delivered orders</span>
                </div>
                <div class="progress orders-status-progress">
                  <div class="progress-bar" id="completed-bar" role="progressbar" style="width: 0%;"></div>
                </div>
              </div>
            </div>

            <div class="col-12 col-sm-6">
              <div class="orders-status-card orders-status-transit">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center gap-2">
                    <span class="orders-status-icon"><i class="mdi mdi-truck-fast-outline"></i></span>
                    <span class="orders-status-title">In Transit</span>
                  </div>
                  <span class="orders-status-pct" id="in-transit-pct">0%</span>
                </div>
                <div class="d-flex align-items-baseline justify-content-between mb-2">
                  <h4 class="orders-status-count mb-0" id="in-transit-count">--</h4>
                  <span class="text-muted small">Confirmed &amp; shipped</span>
                </div>
                <div class="progress orders-status-progress">
                  <div class="progress-bar" id="in-transit-bar" role="progressbar" style="width: 0%;"></div>
                </div>
              </div>
            </div>

            <div class="col-12 col-sm-6">
              <div class="orders-status-card orders-status-cart">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center gap-2">
                    <span class="orders-status-icon"><i class="mdi mdi-cart-outline"></i></span>
                    <span class="orders-status-title">In Cart</span>
                  </div>
                  <span class="orders-status-pct" id="in-cart-pct">0%</span>
                </div>
                <div class="d-flex align-items-baseline justify-content-between mb-2">
                  <h4 class="orders-status-count mb-0" id="in-cart-count">--</h4>
                  <span class="text-muted small">Active cart items</span>
                </div>
                <div class="progress orders-status-progress">
                  <div class="progress-bar" id="in-cart-bar" role="progressbar" style="width: 0%;"></div>
                </div>
              </div>
            </div>

            <div class="col-12 col-sm-6">
              <div class="orders-status-card orders-status-cancelled">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <div class="d-flex align-items-center gap-2">
                    <span class="orders-status-icon"><i class="mdi mdi-close-circle-outline"></i></span>
                    <span class="orders-status-title">Cancelled</span>
                  </div>
                  <span class="orders-status-pct" id="cancelled-pct">0%</span>
                </div>
                <div class="d-flex align-items-baseline justify-content-between mb-2">
                  <h4 class="orders-status-count mb-0" id="cancelled-count">--</h4>
                  <span class="text-muted small">Cancelled orders</span>
                </div>
                <div class="progress orders-status-progress">
                  <div class="progress-bar" id="cancelled-bar" role="progressbar" style="width: 0%;"></div>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-3 d-flex justify-content-end">
            <a class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1" href="{{ route('admin.orders') }}">
              <span>View All Orders</span>
              <i class="ri-arrow-right-line"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const chartElement = document.getElementById('inventory-donut-chart');
      const bodyWrap = document.getElementById('ordersDonutBodyWrap');
      const totalEl = document.getElementById('inventory-total');
      const newEl = document.getElementById('inventory-new');
      const monthLabelEl = document.getElementById('inventory-month-label');
      const errorEl = document.getElementById('ordersDonutError');
      const refreshBtn = document.getElementById('refreshOrdersDonutBtn');
      const refreshIcon = document.getElementById('refreshOrdersDonutIcon');
      const downloadPngBtn = document.getElementById('downloadPngOrdersDonut');
      const exportCsvBtn = document.getElementById('exportCsvOrdersDonut');

      const startOfMonth = moment().startOf('month');
      const endOfMonth = moment().endOf('month');
      const dataUrlBase = @json(parse_url(route('admin.inventory-overview-json'), PHP_URL_PATH));
      const exportUrlBase = @json(parse_url(route('admin.inventory-export-csv'), PHP_URL_PATH));

      let chart = null;
      let activeStart = startOfMonth.clone();
      let activeEnd = endOfMonth.clone();
      let isLoading = false;

      const statusMeta = [
        { key: 'Completed', countId: 'completed-count', pctId: 'completed-pct', barId: 'completed-bar' },
        { key: 'In Transit', countId: 'in-transit-count', pctId: 'in-transit-pct', barId: 'in-transit-bar' },
        { key: 'In Cart', countId: 'in-cart-count', pctId: 'in-cart-pct', barId: 'in-cart-bar' },
        { key: 'Cancelled', countId: 'cancelled-count', pctId: 'cancelled-pct', barId: 'cancelled-bar' }
      ];

      const setLoadingState = (loading) => {
        isLoading = loading;
        if (refreshBtn) refreshBtn.disabled = loading;
        if (refreshIcon) refreshIcon.classList.toggle('mdi-spin', loading);
        if (bodyWrap) bodyWrap.classList.toggle('is-loading', loading);
      };

      const updateDateRangeLabel = (start, end) => {
        $('#ordersOverviewDonutRange span').html(`${start.format('MMMM D, YYYY')} - ${end.format('MMMM D, YYYY')}`);
      };

      const updateStatusCards = (counts, total) => {
        const safeTotal = Number(total || 0);
        statusMeta.forEach(({ key, countId, pctId, barId }) => {
          const value = Number(counts?.[key] ?? 0);
          const pct = safeTotal > 0 ? Math.round((value / safeTotal) * 1000) / 10 : 0;
          const countEl = document.getElementById(countId);
          const pctEl = document.getElementById(pctId);
          const barEl = document.getElementById(barId);
          if (countEl) countEl.textContent = `${value.toLocaleString()} ${value === 1 ? 'Item' : 'Items'}`;
          if (pctEl) pctEl.textContent = `${pct}%`;
          if (barEl) barEl.style.width = `${pct}%`;
        });
      };

      const fetchOrdersDonutData = (start, end) => {
        if (isLoading) return;
        setLoadingState(true);
        if (errorEl) {
          errorEl.classList.add('d-none');
          errorEl.textContent = '';
        }

        const params = new URLSearchParams({
          start_date: start,
          end_date: end
        });

        fetch(`${dataUrlBase}?${params.toString()}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          })
          .then(res => res.ok ? res.json() : Promise.reject(res))
          .then(data => {
            const total = Number(data.total ?? 0);
            const newCount = Number(data.new ?? 0);
            const periodLabel = data.period_label || moment(start).format('MMMM YYYY');

            if (totalEl) totalEl.textContent = total.toLocaleString();
            if (newEl) newEl.textContent = `+${newCount.toLocaleString()} New Variants`;
            if (monthLabelEl) monthLabelEl.textContent = periodLabel;

            updateStatusCards(data.counts || {}, total);

            const series = Array.isArray(data.series) ? data.series.map(n => Number(n ?? 0)) : [];
            const labels = Array.isArray(data.labels) ? data.labels : [];
            const isAllZero = series.length === 0 || series.every(val => val === 0);

            const options = {
              chart: {
                type: 'donut',
                height: 250
              },
              labels: isAllZero ? ['No Activity'] : labels,
              series: isAllZero ? [1] : series,
              colors: isAllZero ? ['#e2e8f0'] : ['#0acf97', '#0062d0', '#ffbc00', '#fa5c7c'],
              stroke: {
                width: 2,
                colors: ['#ffffff']
              },
              legend: {
                show: false
              },
              dataLabels: {
                enabled: false
              },
              tooltip: {
                y: {
                  formatter: (val) => isAllZero
                    ? '0 items in selected period'
                    : `${Number(val).toLocaleString()} items`
                }
              },
              plotOptions: {
                pie: {
                  donut: {
                    size: '74%',
                    labels: {
                      show: true,
                      name: {
                        show: true,
                        fontSize: '12px',
                        offsetY: -8,
                        formatter: () => 'Total Items'
                      },
                      value: {
                        show: true,
                        fontSize: '22px',
                        fontWeight: 700,
                        offsetY: 6,
                        formatter: () => total.toLocaleString()
                      },
                      total: {
                        show: true,
                        showAlways: true,
                        label: 'Total Items',
                        fontSize: '12px',
                        fontWeight: 500,
                        color: '#64748b',
                        formatter: () => total.toLocaleString()
                      }
                    }
                  }
                }
              }
            };

            if (chart) chart.destroy();
            chart = new ApexCharts(chartElement, options);
            return chart.render();
          })
          .catch(() => {
            if (errorEl) {
              errorEl.textContent = 'Unable to load orders overview data. Please try refreshing again.';
              errorEl.classList.remove('d-none');
            }
          })
          .finally(() => {
            setLoadingState(false);
          });
      };

      @if ($filter)
        if (window.jQuery && typeof jQuery.fn.daterangepicker === 'function') {
          const picker = $('#ordersOverviewDonutRange').daterangepicker({
            startDate: startOfMonth,
            endDate: endOfMonth,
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
            fetchOrdersDonutData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));
          });

          if (refreshBtn) {
            refreshBtn.addEventListener('click', () => {
              const pickerInstance = picker.data('daterangepicker');
              if (pickerInstance) {
                pickerInstance.setStartDate(activeStart);
                pickerInstance.setEndDate(activeEnd);
              }
              updateDateRangeLabel(activeStart, activeEnd);
              fetchOrdersDonutData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));
            });
          }
        } else if (refreshBtn) {
          refreshBtn.addEventListener('click', () => {
            fetchOrdersDonutData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));
          });
        }

        updateDateRangeLabel(activeStart, activeEnd);
      @endif

      fetchOrdersDonutData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));

      if (downloadPngBtn) {
        downloadPngBtn.addEventListener('click', () => {
          if (!chart) return;
          const fileName = `orders-overview-${activeStart.format('YYYY-MM-DD')}-to-${activeEnd.format('YYYY-MM-DD')}.png`;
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

      if (exportCsvBtn) {
        exportCsvBtn.addEventListener('click', () => {
          const params = new URLSearchParams({
            start_date: activeStart.format('YYYY-MM-DD'),
            end_date: activeEnd.format('YYYY-MM-DD')
          });
          window.location.href = `${exportUrlBase}?${params.toString()}`;
        });
      }
    });
  </script>
@endpush
