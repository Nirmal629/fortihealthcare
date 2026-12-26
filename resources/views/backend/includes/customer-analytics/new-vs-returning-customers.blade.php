@props(['filter' => true, 'link' => false, 'zoomInOut' => true])
@php
  $allowZoomInOut = $zoomInOut ?? true;
@endphp
<div class="card border-0 dashboard-quicklinks customer-analytics-card w-100">
  <div class="d-flex card-header flex-wrap gap-2 justify-content-between align-items-center border-0 pb-2">
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <h4 class="header-title mb-0">
        New &amp; Returning Customers
        @if ($link)
          <a href="{{ route('admin.customer-analytics') }}" title="View Full Customer Analytics"><i class="ri-arrow-right-up-line"></i></a>
        @endif
      </h4>
    </div>

    <div class="d-flex align-items-center gap-2 ms-auto flex-wrap">
      @if ($filter)
        <div class="d-flex align-items-center">
          <div class="input-group input-group-text font-14 bg-white" id="newAndReturningCustomerStatusRange" role="button"
            tabindex="0" title="Select custom date range" wire:ignore>
            <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
            <span></span>
          </div>

          <button type="button" class="btn btn-sm btn-outline-secondary ms-2 d-flex align-items-center justify-content-center"
            id="refreshCustomerAnalyticsBtn" title="Refresh Customer Analytics" aria-label="Refresh Customer Analytics">
            <i class="mdi mdi-refresh font-16" id="refreshCustomerAnalyticsIcon"></i>
          </button>
        </div>
      @endif

      <div class="dropdown">
        <a href="javascript:void(0);" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown"
          aria-expanded="false" title="More options" aria-label="Customer analytics options">
          <i class="mdi mdi-dots-vertical"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-end">
          <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2" id="downloadPngCustomerAnalytics">
            <i class="mdi mdi-image-outline font-16"></i>
            <span>Download PNG</span>
          </a>
          <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2" id="downloadCsvCustomerAnalytics">
            <i class="mdi mdi-file-delimited-outline font-16"></i>
            <span>Download CSV</span>
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="card-body pt-2">
    <div class="row g-2 mb-3" id="customerAnalyticsSummaryRow">
      <div class="col-12 col-sm-6 col-xl-3">
        <div class="sales-overview-kpi sales-kpi-total">
          <div class="sales-overview-kpi-icon">
            <i class="mdi mdi-account-plus-outline"></i>
          </div>
          <div class="min-w-0">
            <span class="sales-overview-kpi-label">New Customers</span>
            <h4 class="sales-overview-kpi-value mb-0" id="custAnalyticsNewTotal">--</h4>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="sales-overview-kpi sales-kpi-orders">
          <div class="sales-overview-kpi-icon">
            <i class="mdi mdi-account-check-outline"></i>
          </div>
          <div class="min-w-0">
            <span class="sales-overview-kpi-label">Returning Customers</span>
            <h4 class="sales-overview-kpi-value mb-0" id="custAnalyticsReturningTotal">--</h4>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="sales-overview-kpi sales-kpi-aov">
          <div class="sales-overview-kpi-icon">
            <i class="mdi mdi-account-group-outline"></i>
          </div>
          <div class="min-w-0">
            <span class="sales-overview-kpi-label">Total Engaged</span>
            <h4 class="sales-overview-kpi-value mb-0" id="custAnalyticsCombinedTotal">--</h4>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="sales-overview-kpi sales-kpi-peak">
          <div class="sales-overview-kpi-icon">
            <i class="mdi mdi-repeat"></i>
          </div>
          <div class="min-w-0">
            <span class="sales-overview-kpi-label">Retention Rate</span>
            <h4 class="sales-overview-kpi-value mb-0" id="custAnalyticsRetentionRate">--</h4>
          </div>
        </div>
      </div>
    </div>

    <div class="alert alert-danger py-2 px-3 small d-none mb-2" id="customerAnalyticsError" role="alert"></div>

    <div class="customer-analytics-chart-wrap" id="customerAnalyticsChartWrap">
      <div class="customer-analytics-chart-header">
        <div class="d-flex align-items-center gap-3 flex-wrap">
          <span class="customer-legend-item">
            <span class="customer-legend-dot legend-new"></span>
            <span>New Customers</span>
          </span>
          <span class="customer-legend-item">
            <span class="customer-legend-dot legend-returning"></span>
            <span>Returning Customers</span>
          </span>
        </div>
        <span class="customer-granularity-tag" id="custAnalyticsGranularityTag">Daily Breakdown</span>
      </div>

      <div id="newVsReturningChart"></div>

      <div class="customer-analytics-empty d-none" id="customerAnalyticsEmpty">
        <span class="sales-trends-empty-icon">
          <i class="mdi mdi-account-search-outline"></i>
        </span>
        <h5 class="mb-1">No Customer Activity in This Range</h5>
        <p class="text-muted small mb-3">
          No new registrations or returning customer orders were recorded during the selected dates.
        </p>
        @if ($filter)
          <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
            <button type="button" class="btn btn-sm btn-primary customer-empty-switch-btn" data-switch-preset="last_30_days">
              View Last 30 Days
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary customer-empty-switch-btn" data-switch-preset="this_year">
              View This Year
            </button>
          </div>
        @endif
      </div>

      <div class="customer-analytics-share-bar-wrap" id="custAnalyticsShareWrap">
        <div class="d-flex justify-content-between align-items-center small mb-1">
          <span class="text-muted fw-medium">Customer Mix</span>
          <span class="text-muted" id="custAnalyticsMixText">0% New · 0% Returning</span>
        </div>
        <div class="progress customer-mix-progress">
          <div class="progress-bar bg-primary" id="custAnalyticsNewMixBar" role="progressbar" style="width: 0%" aria-valuemin="0" aria-valuemax="100"></div>
          <div class="progress-bar bg-success" id="custAnalyticsReturningMixBar" role="progressbar" style="width: 0%" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const allowZoomInOut = @json((bool) $allowZoomInOut);
      const chartElement = document.getElementById('newVsReturningChart');
      const chartWrap = document.getElementById('customerAnalyticsChartWrap');
      const emptyEl = document.getElementById('customerAnalyticsEmpty');
      const shareWrap = document.getElementById('custAnalyticsShareWrap');
      const newTotalEl = document.getElementById('custAnalyticsNewTotal');
      const returningTotalEl = document.getElementById('custAnalyticsReturningTotal');
      const combinedTotalEl = document.getElementById('custAnalyticsCombinedTotal');
      const retentionRateEl = document.getElementById('custAnalyticsRetentionRate');
      const granularityTagEl = document.getElementById('custAnalyticsGranularityTag');
      const mixTextEl = document.getElementById('custAnalyticsMixText');
      const newMixBarEl = document.getElementById('custAnalyticsNewMixBar');
      const returningMixBarEl = document.getElementById('custAnalyticsReturningMixBar');
      const errorEl = document.getElementById('customerAnalyticsError');
      const refreshBtn = document.getElementById('refreshCustomerAnalyticsBtn');
      const refreshIcon = document.getElementById('refreshCustomerAnalyticsIcon');
      const downloadPngBtn = document.getElementById('downloadPngCustomerAnalytics');
      const downloadCsvBtn = document.getElementById('downloadCsvCustomerAnalytics');

      const startOfWeek = moment().startOf('week');
      const endOfWeek = moment().endOf('week');
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
      const endpointUrl = @json(parse_url(route('admin.reports.new-vs-returning-customers'), PHP_URL_PATH));

      let chart = null;
      let activeStart = startOfWeek.clone();
      let activeEnd = endOfWeek.clone();
      let isLoading = false;
      let pickerInstance = null;

      const setLoadingState = (loading) => {
        isLoading = loading;
        if (refreshBtn) refreshBtn.disabled = loading;
        if (refreshIcon) refreshIcon.classList.toggle('mdi-spin', loading);
        if (chartWrap) chartWrap.classList.toggle('is-loading', loading);
      };

      const updateDateRangeLabel = (start, end) => {
        $('#newAndReturningCustomerStatusRange span').html(
          `${start.format('MMMM D, YYYY')} - ${end.format('MMMM D, YYYY')}`
        );
      };

      const updateSummary = (summary) => {
        if (!summary) return;
        const newTotal = Number(summary.new_customers ?? 0);
        const returningTotal = Number(summary.returning_customers ?? 0);
        const combinedTotal = Number(summary.total_engaged ?? (newTotal + returningTotal));
        const newPct = combinedTotal > 0 ? Math.round((newTotal / combinedTotal) * 100) : 0;
        const retPct = combinedTotal > 0 ? (100 - newPct) : 0;

        if (newTotalEl) newTotalEl.textContent = summary.formatted_new_customers ?? '0';
        if (returningTotalEl) returningTotalEl.textContent = summary.formatted_returning_customers ?? '0';
        if (combinedTotalEl) combinedTotalEl.textContent = summary.formatted_total_engaged ?? '0';
        if (retentionRateEl) retentionRateEl.textContent = summary.formatted_retention_rate ?? '0.0%';

        if (granularityTagEl) granularityTagEl.textContent = `${summary.granularity || 'Daily'} Breakdown`;

        if (mixTextEl) mixTextEl.textContent = `${newPct}% New · ${retPct}% Returning`;
        if (newMixBarEl) newMixBarEl.style.width = `${newPct}%`;
        if (returningMixBarEl) returningMixBarEl.style.width = `${retPct}%`;
      };

      const getPresetRange = (presetKey) => {
        switch (presetKey) {
          case 'this_week':
            return { start: moment().startOf('week'), end: moment().endOf('week'), label: 'This Week' };
          case 'last_30_days':
            return { start: moment().subtract(29, 'days'), end: moment(), label: 'Last 30 Days' };
          case 'this_month':
            return { start: moment().startOf('month'), end: moment().endOf('month'), label: 'This Month' };
          case 'this_year':
            return { start: moment().startOf('year'), end: moment(), label: 'This Year' };
          default:
            return null;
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
            const summary = options.summary || null;
            const series = options.series || [];
            delete options.summary;

            updateSummary(summary);

            const hasAnyActivity = series.some(s => Array.isArray(s.data) && s.data.some(v => Number(v) > 0));
            if (emptyEl) emptyEl.classList.toggle('d-none', hasAnyActivity);
            if (chartElement) chartElement.classList.toggle('d-none', !hasAnyActivity);
            if (shareWrap) shareWrap.classList.toggle('d-none', !hasAnyActivity);

            if (!hasAnyActivity) {
              if (chart) {
                chart.destroy();
                chart = null;
              }
              return;
            }

            options.chart = options.chart || {};
            options.chart.zoom = {
              ...(options.chart.zoom || {}),
              enabled: allowZoomInOut
            };
            options.chart.toolbar = {
              ...(options.chart.toolbar || {}),
              show: allowZoomInOut
            };
            options.legend = {
              show: false
            };

            if (options.yaxis) {
              const yAxes = Array.isArray(options.yaxis) ? options.yaxis : [options.yaxis];
              yAxes.forEach(axis => {
                axis.labels = axis.labels || {};
                axis.labels.formatter = val => {
                  const numeric = Number(val ?? 0);
                  if (!Number.isFinite(numeric)) return '';
                  const rounded = Math.round(numeric);
                  return Math.abs(numeric - rounded) < 1e-6 ? rounded.toLocaleString() : '';
                };
              });
            }

            options.tooltip = {
              shared: true,
              intersect: false,
              y: {
                formatter: val => {
                  const numeric = Math.round(Number(val ?? 0));
                  return `${numeric.toLocaleString()} ${numeric === 1 ? 'customer' : 'customers'}`;
                }
              }
            };

            if (chart) chart.destroy();
            chart = new ApexCharts(chartElement, options);
            return chart.render();
          })
          .catch(() => {
            if (errorEl) {
              errorEl.textContent = 'Unable to load customer analytics data. Please try refreshing again.';
              errorEl.classList.remove('d-none');
            }
          })
          .finally(() => {
            setLoadingState(false);
          });
      };

      const applyPreset = (presetKey) => {
        const range = getPresetRange(presetKey);
        if (!range) return;
        activeStart = range.start.clone();
        activeEnd = range.end.clone();
        if (pickerInstance) {
          pickerInstance.setStartDate(activeStart);
          pickerInstance.setEndDate(activeEnd);
        }
        updateDateRangeLabel(activeStart, activeEnd, range.label);
        fetchChartData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));
      };

      @if ($filter)
        if (window.jQuery && typeof jQuery.fn.daterangepicker === 'function') {
          const $picker = $('#newAndReturningCustomerStatusRange').daterangepicker({
            startDate: startOfWeek,
            endDate: endOfWeek,
            opens: 'left',
            locale: {
              format: 'YYYY-MM-DD'
            },
            ranges: {
              'This Week': [moment().startOf('week'), moment().endOf('week')],
              'Last Week': [moment().subtract(1, 'week').startOf('week'), moment().subtract(1, 'week').endOf('week')],
              'Today': [moment(), moment()],
              'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
              'Last 7 Days': [moment().subtract(6, 'days'), moment()],
              'Last 30 Days': [moment().subtract(29, 'days'), moment()],
              'This Month': [moment().startOf('month'), moment().endOf('month')],
              'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
              'This Year': [moment().startOf('year'), moment()]
            }
          }, (start, end, label) => {
            activeStart = start.clone();
            activeEnd = end.clone();
            updateDateRangeLabel(activeStart, activeEnd, label && label !== 'Custom Range' ? label : null);
            fetchChartData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));
          });

          pickerInstance = $picker.data('daterangepicker');
        }

        document.querySelectorAll('.customer-empty-switch-btn').forEach(btn => {
          btn.addEventListener('click', () => applyPreset(btn.dataset.switchPreset));
        });

        if (refreshBtn) {
          refreshBtn.addEventListener('click', () => {
            if (pickerInstance) {
              pickerInstance.setStartDate(activeStart);
              pickerInstance.setEndDate(activeEnd);
            }
            fetchChartData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));
          });
        }

        updateDateRangeLabel(activeStart, activeEnd, 'This Week');
        fetchChartData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));
      @else
        fetchChartData(activeStart.format('YYYY-MM-DD'), activeEnd.format('YYYY-MM-DD'));
      @endif

      if (downloadPngBtn) {
        downloadPngBtn.addEventListener('click', () => {
          if (!chart || chart.w?.globals?.noData) return;
          const fileName = `new-vs-returning-customers-${activeStart.format('YYYY-MM-DD')}-to-${activeEnd.format('YYYY-MM-DD')}.png`;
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
            fileName: `new-vs-returning-customers-${activeStart.format('YYYY-MM-DD')}-to-${activeEnd.format('YYYY-MM-DD')}`
          });
        });
      }
    });
  </script>
@endpush
