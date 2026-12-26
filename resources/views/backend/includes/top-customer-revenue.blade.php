<x-list-card :cardHeader="'Top Customer Revenue'" :baseRoute="'admin.departments'" :addBtnShow="false" :exportBtnShow="false" :refreshBtnShow="false">
  <x-slot:headerActions>
    <button type="button" class="btn order-summary-filter-btn top-customer-header-filter-btn"
      id="openTopCustomerRevenueFilterBtn" data-bs-toggle="modal" data-bs-target="#topCustomerRevenueFilterModal">
      <i class="ri-filter-3-line"></i>
      <span>Filter</span>
      <span class="order-summary-filter-count d-none" id="topCustomerRevenueFilterCount">0</span>
    </button>
  </x-slot:headerActions>
  <livewire:reports.top-customer-by-revenue-table :isDashboard="true" />
</x-list-card>
