<div class="col-xl-12 col-lg-12 dashboard-order-summary dashboard-top-selling-products">
  <x-list-card :cardHeader="'Top Selling Products'" :baseRoute="'admin.departments'" :addBtnShow="false" :exportBtnShow="false" :refreshBtnShow="false">
    <x-slot:headerActions>
      <button type="button" class="btn order-summary-filter-btn top-customer-header-filter-btn"
        id="openTopSellingProductsFilterBtn" data-bs-toggle="modal" data-bs-target="#topSellingProductsFilterModal">
        <i class="ri-filter-3-line"></i>
        <span>Filter</span>
        <span class="order-summary-filter-count d-none" id="topSellingProductsFilterCount">0</span>
      </button>
    </x-slot:headerActions>
    <livewire:reports.top-selling-products-table :isDashboard="true" />
  </x-list-card>
</div> <!-- end col -->
