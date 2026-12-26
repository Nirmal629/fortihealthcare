@extends('backend.layouts.app')

@section('page-styles')
@endsection

@section('content')
  @php
    $bothCount = is_countable($bothBanners) ? count($bothBanners) : 0;
    $webCount = is_countable($webBanners) ? count($webBanners) : 0;
    $appCount = is_countable($appBanners) ? count($appBanners) : 0;
    $totalSlots = $bothCount + $webCount + $appCount;
  @endphp

  <x-breadcrumb :pageTitle="$cardHeader" :skipLevels=[] />

  <div class="banners-overview-page">
    {{-- Filter & Search Bar --}}
    <div class="banner-toolbar-card">
      <div class="banner-toolbar-left">
        <div class="banner-platform-tabs" role="tablist" aria-label="Filter banners by platform">
          <button type="button" class="banner-platform-tab active" data-platform-filter="all">
            All <span class="banner-tab-count">{{ $totalSlots }}</span>
          </button>
          @if ($bothCount > 0)
            <button type="button" class="banner-platform-tab" data-platform-filter="both">
              <i class="ri-global-line"></i> Web &amp; App <span class="banner-tab-count">{{ $bothCount }}</span>
            </button>
          @endif
          @if ($webCount > 0)
            <button type="button" class="banner-platform-tab" data-platform-filter="web">
              <i class="ri-computer-line"></i> Web <span class="banner-tab-count">{{ $webCount }}</span>
            </button>
          @endif
          @if ($appCount > 0)
            <button type="button" class="banner-platform-tab" data-platform-filter="app">
              <i class="ri-smartphone-line"></i> App <span class="banner-tab-count">{{ $appCount }}</span>
            </button>
          @endif
        </div>
      </div>

      <div class="banner-toolbar-right">
        <select class="form-select banner-status-select" id="bannerStatusFilter" aria-label="Filter by status">
          <option value="all">All Status</option>
          <option value="configured">Configured Only</option>
          <option value="default">Default Only</option>
        </select>

        <div class="modern-search-input-wrap banner-search-wrap">
          <i class="ri-search-line search-icon"></i>
          <input type="text" class="form-control" id="bannerSlotSearch" placeholder="Search banner placement..."
            autocomplete="off">
          <button type="button" class="banner-search-clear d-none" id="clearBannerSearchBtn" title="Clear search"
            aria-label="Clear search">
            <i class="ri-close-line"></i>
          </button>
        </div>
      </div>
    </div>

    {{-- Empty Search State --}}
    <div class="banner-empty-filter-state d-none" id="bannerEmptyFilterState">
      <span class="banner-empty-icon">
        <i class="ri-image-edit-line"></i>
      </span>
      <h5 class="mb-1">No Banner Placements Found</h5>
      <p class="text-muted small mb-3">No banner slot matched your current search or filter selection.</p>
      <button type="button" class="btn banner-reset-filter-btn" id="resetBannerPageFilters">
        <i class="ri-refresh-line me-1"></i> Reset Filters
      </button>
    </div>

    {{-- Both Web & App Banners Section --}}
    @if (!empty($bothBanners))
      <div class="card dashboard-quicklinks banner-section-card" data-section-type="both">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div class="banner-section-heading">
            <span class="banner-section-icon banner-section-icon-both">
              <i class="ri-global-line"></i>
            </span>
            <div>
              <h4 class="header-title mb-0">Both Web &amp; App Banners</h4>

            </div>
          </div>
          <span class="banner-section-count-badge">{{ $bothCount }} {{ $bothCount === 1 ? 'slot' : 'slots' }}</span>
        </div>
        <div class="card-body">
          <div class="row g-3">
            @foreach ($bothBanners as $key => $value)
              @php
                $slotCount = isset($customBanners[$key]) ? count($customBanners[$key]) : 0;
                $searchText = strtolower(($value['display_name'] ?? '') . ' ' . $key . ' ' . ($value['default_image_size'] ?? ''));
              @endphp
              <div class="col-12 col-md-6 col-xl-4 banner-slot-col"
                data-platform="both"
                data-status="{{ $slotCount > 0 ? 'configured' : 'default' }}"
                data-search="{{ e($searchText) }}">
                @include('admin.banner.partial.banner-card', ['key' => $key, 'value' => $value])
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    {{-- Web Banners Section --}}
    @if (!empty($webBanners))
      <div class="card dashboard-quicklinks banner-section-card" data-section-type="web">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div class="banner-section-heading">
            <span class="banner-section-icon banner-section-icon-web">
              <i class="ri-computer-line"></i>
            </span>
            <div>
              <h4 class="header-title mb-0">Web Banners</h4>

            </div>
          </div>
          <span class="banner-section-count-badge">{{ $webCount }} {{ $webCount === 1 ? 'slot' : 'slots' }}</span>
        </div>
        <div class="card-body">
          <div class="row g-3">
            @foreach ($webBanners as $key => $value)
              @php
                $slotCount = isset($customBanners[$key]) ? count($customBanners[$key]) : 0;
                $searchText = strtolower(($value['display_name'] ?? '') . ' ' . $key . ' ' . ($value['default_image_size'] ?? ''));
              @endphp
              <div class="col-12 col-md-6 col-xl-4 banner-slot-col"
                data-platform="web"
                data-status="{{ $slotCount > 0 ? 'configured' : 'default' }}"
                data-search="{{ e($searchText) }}">
                @include('admin.banner.partial.banner-card', ['key' => $key, 'value' => $value])
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    {{-- App Banners Section --}}
    @if (!empty($appBanners))
      <div class="card dashboard-quicklinks banner-section-card" data-section-type="app">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div class="banner-section-heading">
            <span class="banner-section-icon banner-section-icon-app">
              <i class="ri-smartphone-line"></i>
            </span>
            <div>
              <h4 class="header-title mb-0">App Banners</h4>

            </div>
          </div>
          <span class="banner-section-count-badge">{{ $appCount }} {{ $appCount === 1 ? 'slot' : 'slots' }}</span>
        </div>
        <div class="card-body">
          <div class="row g-3">
            @foreach ($appBanners as $key => $value)
              @php
                $slotCount = isset($customBanners[$key]) ? count($customBanners[$key]) : 0;
                $searchText = strtolower(($value['display_name'] ?? '') . ' ' . $key . ' ' . ($value['default_image_size'] ?? ''));
              @endphp
              <div class="col-12 col-md-6 col-xl-4 banner-slot-col"
                data-platform="app"
                data-status="{{ $slotCount > 0 ? 'configured' : 'default' }}"
                data-search="{{ e($searchText) }}">
                @include('admin.banner.partial.banner-card', ['key' => $key, 'value' => $value])
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif
  </div>
@endsection

@section('page-scripts')
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      var tabs = document.querySelectorAll(".banner-platform-tab");
      var statusSelect = document.getElementById("bannerStatusFilter");
      var searchInput = document.getElementById("bannerSlotSearch");
      var clearSearchBtn = document.getElementById("clearBannerSearchBtn");
      var resetBtn = document.getElementById("resetBannerPageFilters");
      var emptyState = document.getElementById("bannerEmptyFilterState");
      var sections = document.querySelectorAll(".banner-section-card");
      var activePlatform = "all";

      function applyBannerFilters() {
        var keyword = searchInput ? searchInput.value.trim().toLowerCase() : "";
        var statusVal = statusSelect ? statusSelect.value : "all";
        var totalVisible = 0;

        if (clearSearchBtn) {
          clearSearchBtn.classList.toggle("d-none", keyword === "");
        }

        sections.forEach(function(section) {
          var cards = section.querySelectorAll(".banner-slot-col");
          var sectionVisible = 0;

          cards.forEach(function(col) {
            var plat = col.getAttribute("data-platform") || "";
            var st = col.getAttribute("data-status") || "";
            var hay = col.getAttribute("data-search") || "";

            var matchPlat = activePlatform === "all" || plat === activePlatform;
            var matchStatus = statusVal === "all" || st === statusVal;
            var matchKeyword = keyword === "" || hay.indexOf(keyword) !== -1;

            var show = matchPlat && matchStatus && matchKeyword;
            col.classList.toggle("d-none", !show);
            if (show) {
              sectionVisible++;
              totalVisible++;
            }
          });

          section.classList.toggle("d-none", sectionVisible === 0);
        });

        if (emptyState) {
          emptyState.classList.toggle("d-none", totalVisible > 0);
        }
      }

      tabs.forEach(function(tab) {
        tab.addEventListener("click", function() {
          tabs.forEach(function(t) {
            t.classList.remove("active");
          });
          tab.classList.add("active");
          activePlatform = tab.getAttribute("data-platform-filter") || "all";
          applyBannerFilters();
        });
      });

      if (statusSelect) {
        statusSelect.addEventListener("change", applyBannerFilters);
      }

      if (searchInput) {
        searchInput.addEventListener("input", applyBannerFilters);
      }

      if (clearSearchBtn) {
        clearSearchBtn.addEventListener("click", function() {
          if (searchInput) {
            searchInput.value = "";
            searchInput.focus();
          }
          applyBannerFilters();
        });
      }

      if (resetBtn) {
        resetBtn.addEventListener("click", function() {
          activePlatform = "all";
          tabs.forEach(function(t) {
            t.classList.toggle("active", t.getAttribute("data-platform-filter") === "all");
          });
          if (statusSelect) statusSelect.value = "all";
          if (searchInput) searchInput.value = "";
          applyBannerFilters();
        });
      }
    });
  </script>
@endsection
