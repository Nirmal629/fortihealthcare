@props(['filter' => true, 'link' => true])
<div class="card border-0 dashboard-quicklinks user-demography-card">
  <div class="d-flex card-header flex-wrap gap-2 justify-content-between align-items-center border-0 pb-0">
    <h4 class="header-title mb-0">
      User Demographics
      @if ($link)
        <a href="{{ route('admin.users') }}" title="View Users"><i class="ri-arrow-right-up-line"></i></a>
      @endif
    </h4>

    <div class="d-flex align-items-center gap-2 ms-auto flex-wrap">
      @if ($filter)
        <div class="d-flex align-items-center ms-1">
          <label class="nowrap me-2 mb-0" for="userDemographyDateRange">Date Range:</label>

          <div class="input-group input-group-text font-14 bg-white" id="userDemographyDateRange" role="button"
            tabindex="0" title="Select date range" wire:ignore>
            <i class="mdi mdi-calendar-range font-14 d-flex me-2"></i>
            <span>All Time</span>
          </div>

          <button type="button" class="btn btn-sm btn-outline-secondary ms-2 d-flex align-items-center justify-content-center"
            id="refreshUserDemographyBtn" title="Refresh User Demographics" aria-label="Refresh User Demographics">
            <i class="mdi mdi-refresh font-16" id="refreshUserDemographyIcon"></i>
          </button>
        </div>
      @endif

      <div class="dropdown">
        <a href="javascript:void(0);" class="dropdown-toggle arrow-none card-drop" data-bs-toggle="dropdown"
          aria-expanded="false" title="More options" aria-label="User demographics options">
          <i class="mdi mdi-dots-vertical"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-end">
          <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2" id="downloadPngUserDemography">
            <i class="mdi mdi-image-outline font-16"></i>
            <span>Download PNG</span>
          </a>
          <a href="{{ route('admin.user.demography.export') }}" class="dropdown-item d-flex align-items-center gap-2" id="exportCsvUserDemography">
            <i class="mdi mdi-file-delimited-outline font-16"></i>
            <span>Export to CSV</span>
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="card-body pt-2">
    <div class="alert alert-danger py-2 px-3 small d-none mb-2" id="userDemographyError" role="alert"></div>

    <div class="row g-3 align-items-stretch" id="userDemographyBodyWrap">
      <div class="col-12 col-lg-5">
        <div class="user-demography-chart-panel">
          <div class="user-demography-chart-box" id="user-demography-chart"></div>
          <div class="user-demography-empty d-none" id="userDemographyEmpty">
            <i class="mdi mdi-map-marker-off-outline"></i>
            <p class="mb-0">No regional user data found for the selected range.</p>
          </div>
          <div class="user-demography-chart-footer">
            <div>
              <span class="user-demography-footer-label">Geotagged Customers</span>
              <h3 class="user-demography-footer-value mb-0" id="demography-mapped-total">--</h3>
            </div>
            <div class="text-end">
              <span class="user-demography-coverage-badge" id="demography-coverage-badge">0% Coverage</span>
              <div class="text-muted small mt-1" id="demography-range-label">All Time</div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-7 d-flex flex-column gap-3">
        <div class="row g-2">
          <div class="col-12 col-sm-6">
            <div class="user-demography-kpi-card">
              <div class="user-demography-kpi-top">
                <span class="user-demography-kpi-label">Total Customers</span>
                <span class="user-demography-kpi-icon kpi-blue"><i class="mdi mdi-account-group-outline"></i></span>
              </div>
              <div class="user-demography-kpi-val" id="demography-total-users">--</div>
              <div class="user-demography-kpi-sub" id="demography-active-users">-- active accounts</div>
            </div>
          </div>

          <div class="col-12 col-sm-6">
            <div class="user-demography-kpi-card">
              <div class="user-demography-kpi-top">
                <span class="user-demography-kpi-label">Top Region</span>
                <span class="user-demography-kpi-icon kpi-green"><i class="mdi mdi-map-marker-radius-outline"></i></span>
              </div>
              <div class="user-demography-kpi-val text-truncate" id="demography-top-region">--</div>
              <div class="user-demography-kpi-sub" id="demography-top-share">-- of geotagged users</div>
            </div>
          </div>

          <div class="col-12 col-sm-6">
            <div class="user-demography-kpi-card">
              <div class="user-demography-kpi-top">
                <span class="user-demography-kpi-label">Regions Covered</span>
                <span class="user-demography-kpi-icon kpi-amber"><i class="mdi mdi-earth"></i></span>
              </div>
              <div class="user-demography-kpi-val" id="demography-regions-count">--</div>
              <div class="user-demography-kpi-sub" id="demography-countries-count">Across -- countries</div>
            </div>
          </div>

          <div class="col-12 col-sm-6">
            <div class="user-demography-kpi-card">
              <div class="user-demography-kpi-top">
                <span class="user-demography-kpi-label">Regional Orders</span>
                <span class="user-demography-kpi-icon kpi-indigo"><i class="mdi mdi-package-variant-closed"></i></span>
              </div>
              <div class="user-demography-kpi-val" id="demography-regional-orders">--</div>
              <div class="user-demography-kpi-sub">Orders with shipping region</div>
            </div>
          </div>
        </div>

        <div class="user-demography-breakdown-box flex-grow-1">
          <div class="user-demography-breakdown-header">
            <span class="user-demography-breakdown-title">Regional Distribution</span>
            <span class="text-muted small" id="demography-breakdown-count">0 states / regions</span>
          </div>
          <div class="user-demography-regions-list" id="userDemographyRegionsList">
            <div class="text-center text-muted py-4 small">Loading regional breakdown...</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('component-scripts')
  <script>
    (function() {
      const palette = ['#2563eb', '#10b981', '#f59e0b', '#6366f1', '#ec4899', '#14b8a6', '#64748b'];
      let chart = null;
      let currentStart = null;
      let currentEnd = null;
      let isLoading = false;

      function escapeHtml(str) {
        return String(str ?? '')
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      function buildParams() {
        const params = new URLSearchParams();
        if (currentStart && currentEnd) {
          params.set('startDate', currentStart);
          params.set('endDate', currentEnd);
        }
        return params.toString();
      }

      function setExportUrl() {
        const exportLink = document.getElementById('exportCsvUserDemography');
        if (!exportLink) return;
        const base = @json(route('admin.user.demography.export'));
        const qs = buildParams();
        exportLink.setAttribute('href', qs ? `${base}?${qs}` : base);
      }

      function renderRegionsList(regions) {
        const container = document.getElementById('userDemographyRegionsList');
        const countBadge = document.getElementById('demography-breakdown-count');
        if (!container) return;

        if (countBadge) {
          countBadge.textContent = `${regions.length} ${regions.length === 1 ? 'region' : 'regions'}`;
        }

        if (!regions.length) {
          container.innerHTML = '<div class="text-center text-muted py-4 small">No customer addresses or regional orders recorded yet.</div>';
          return;
        }

        container.innerHTML = regions.map((row, idx) => {
          const color = palette[idx % palette.length];
          const countryBadge = row.country && row.country !== 'Unspecified'
            ? `<span class="user-demography-country-pill">${escapeHtml(row.country)}</span>`
            : '';
          const pct = Math.max(0, Math.min(100, Number(row.share) || 0));
          const usersText = `${row.user_count} ${row.user_count === 1 ? 'user' : 'users'}`;
          const ordersText = row.order_count > 0 ? ` · ${row.order_count} orders` : '';

          return `
            <div class="user-demography-region-row">
              <div class="user-demography-region-meta">
                <div class="d-flex align-items-center gap-2 min-w-0">
                  <span class="user-demography-dot" style="background-color: ${color};"></span>
                  <span class="user-demography-region-name text-truncate">${escapeHtml(row.state)}</span>
                  ${countryBadge}
                </div>
                <div class="user-demography-region-stats">
                  <strong>${usersText}</strong><span class="text-muted">${ordersText}</span>
                  <span class="user-demography-share-tag">${pct.toFixed(1)}%</span>
                </div>
              </div>
              <div class="progress user-demography-progress">
                <div class="progress-bar" role="progressbar" style="width: ${pct}%; background-color: ${color};"></div>
              </div>
            </div>
          `;
        }).join('');
      }

      function renderChart(labels, series, summary) {
        const chartElement = document.getElementById('user-demography-chart');
        const emptyEl = document.getElementById('userDemographyEmpty');
        if (!chartElement || typeof ApexCharts === 'undefined') return;

        const cleanSeries = (Array.isArray(series) ? series : []).map(Number).filter(v => !isNaN(v));
        const hasData = cleanSeries.length > 0 && cleanSeries.some(v => v > 0);
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';

        if (!hasData) {
          if (chart) {
            chart.destroy();
            chart = null;
          }
          chartElement.classList.add('d-none');
          if (emptyEl) emptyEl.classList.remove('d-none');
          return;
        }

        chartElement.classList.remove('d-none');
        if (emptyEl) emptyEl.classList.add('d-none');

        const options = {
          chart: {
            type: 'donut',
            height: 290,
            toolbar: { show: false },
            fontFamily: 'inherit'
          },
          labels: labels,
          series: cleanSeries,
          colors: palette,
          stroke: {
            show: true,
            width: 2,
            colors: [isDark ? '#111827' : '#ffffff']
          },
          plotOptions: {
            pie: {
              donut: {
                size: '68%',
                labels: {
                  show: true,
                  name: {
                    show: true,
                    fontSize: '12px',
                    color: isDark ? '#9ca3af' : '#64748b'
                  },
                  value: {
                    show: true,
                    fontSize: '20px',
                    fontWeight: 700,
                    color: isDark ? '#f9fafb' : '#0f172a',
                    formatter: val => `${val}`
                  },
                  total: {
                    show: true,
                    label: 'Geotagged',
                    fontSize: '12px',
                    color: isDark ? '#9ca3af' : '#64748b',
                    formatter: () => `${summary.mapped_users ?? cleanSeries.reduce((a, b) => a + b, 0)}`
                  }
                }
              }
            }
          },
          dataLabels: {
            enabled: false
          },
          legend: {
            show: true,
            position: 'bottom',
            horizontalAlign: 'center',
            fontSize: '12.5px',
            markers: { width: 9, height: 9, radius: 12 },
            itemMargin: { horizontal: 8, vertical: 4 },
            labels: { colors: isDark ? '#d1d5db' : '#475569' }
          },
          tooltip: {
            y: {
              formatter: val => `${val} ${val === 1 ? 'user' : 'users'}`
            }
          }
        };

        if (chart) chart.destroy();
        chart = new ApexCharts(chartElement, options);
        chart.render();
      }

      function fetchUserDemography() {
        if (isLoading) return;
        isLoading = true;

        const errEl = document.getElementById('userDemographyError');
        const refreshIcon = document.getElementById('refreshUserDemographyIcon');
        const bodyWrap = document.getElementById('userDemographyBodyWrap');

        if (errEl) {
          errEl.classList.add('d-none');
          errEl.textContent = '';
        }
        if (refreshIcon) refreshIcon.classList.add('mdi-spin');
        if (bodyWrap) bodyWrap.style.opacity = '0.6';

        setExportUrl();

        const qs = buildParams();
        const url = @json(route('admin.user.demography.chart')) + (qs ? `?${qs}` : '');

        fetch(url, {
          headers: { 'Accept': 'application/json' }
        })
          .then(res => res.ok ? res.json() : Promise.reject(res))
          .then(data => {
            const summary = data.summary || {};
            const regions = Array.isArray(data.regions) ? data.regions : [];

            const setText = (id, text) => {
              const node = document.getElementById(id);
              if (node) node.textContent = text;
            };

            setText('demography-mapped-total', (summary.mapped_users ?? 0).toLocaleString());
            setText('demography-coverage-badge', `${Number(summary.coverage_pct ?? 0).toFixed(1)}% Coverage`);
            setText('demography-range-label', summary.range_label || 'All Time');
            setText('demography-total-users', (summary.total_users ?? 0).toLocaleString());
            setText('demography-active-users', `${(summary.active_users ?? 0).toLocaleString()} active accounts`);
            setText('demography-top-region', summary.top_region || 'N/A');
            setText('demography-top-share', `${summary.top_region_users ?? 0} users (${Number(summary.top_region_share ?? 0).toFixed(1)}%)`);
            setText('demography-regions-count', (summary.total_regions ?? 0).toLocaleString());
            setText('demography-countries-count', `Across ${(summary.total_countries ?? 0).toLocaleString()} ${(summary.total_countries ?? 0) === 1 ? 'country' : 'countries'}`);
            setText('demography-regional-orders', (summary.total_orders ?? 0).toLocaleString());

            renderChart(data.labels || [], data.series || [], summary);
            renderRegionsList(regions);
          })
          .catch(() => {
            if (errEl) {
              errEl.textContent = 'Unable to load user demographics right now. Please try refreshing.';
              errEl.classList.remove('d-none');
            }
          })
          .finally(() => {
            isLoading = false;
            if (refreshIcon) refreshIcon.classList.remove('mdi-spin');
            if (bodyWrap) bodyWrap.style.opacity = '1';
          });
      }

      document.addEventListener('DOMContentLoaded', function() {
        const rangeEl = document.getElementById('userDemographyDateRange');
        if (rangeEl && typeof window.jQuery !== 'undefined' && jQuery.fn.daterangepicker && typeof moment !== 'undefined') {
          const $range = jQuery(rangeEl);
          $range.daterangepicker({
            autoUpdateInput: false,
            maxDate: moment(),
            opens: 'left',
            locale: { cancelLabel: 'Clear' },
            ranges: {
              'Today': [moment(), moment()],
              'Last 7 Days': [moment().subtract(6, 'days'), moment()],
              'Last 30 Days': [moment().subtract(29, 'days'), moment()],
              'This Month': [moment().startOf('month'), moment().endOf('month')],
              'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
              'This Year': [moment().startOf('year'), moment()]
            }
          });

          $range.on('apply.daterangepicker', function(ev, picker) {
            currentStart = picker.startDate.format('YYYY-MM-DD');
            currentEnd = picker.endDate.format('YYYY-MM-DD');
            $range.find('span').text(picker.startDate.format('MMM D, YYYY') + ' - ' + picker.endDate.format('MMM D, YYYY'));
            fetchUserDemography();
          });

          $range.on('cancel.daterangepicker', function() {
            currentStart = null;
            currentEnd = null;
            $range.find('span').text('All Time');
            fetchUserDemography();
          });
        }

        const refreshBtn = document.getElementById('refreshUserDemographyBtn');
        if (refreshBtn) {
          refreshBtn.addEventListener('click', function() {
            fetchUserDemography();
          });
        }

        const downloadPngBtn = document.getElementById('downloadPngUserDemography');
        if (downloadPngBtn) {
          downloadPngBtn.addEventListener('click', function() {
            if (!chart) return;
            chart.dataURI().then(({ imgURI }) => {
              const link = document.createElement('a');
              const ts = new Date().toISOString().slice(0, 19).replace(/[:T]/g, '-');
              link.href = imgURI;
              link.download = `user-demographics-${ts}.png`;
              document.body.appendChild(link);
              link.click();
              document.body.removeChild(link);
            });
          });
        }

        fetchUserDemography();
      });
    })();
  </script>
@endpush
