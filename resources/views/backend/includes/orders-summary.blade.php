<div class="col-xl-12 col-lg-12 dashboard-order-summary">
  <x-list-card :cardHeader="'Order Summary'" :baseRoute="'admin.orders'" :addBtnShow="false" :exportBtnShow="false" :refreshBtnShow="false">
    <x-slot:headerActions>
      <button type="button" class="btn order-summary-filter-btn top-customer-header-filter-btn"
        id="openOrderSummaryFilterBtn" data-bs-toggle="modal" data-bs-target="#orderSummaryFilterModal">
        <i class="ri-filter-3-line"></i>
        <span>Filter</span>
        <span class="order-summary-filter-count d-none" id="orderSummaryFilterCount">0</span>
      </button>
    </x-slot:headerActions>
    <livewire:order-manage.orders-table :isDashboard="true" />
  </x-list-card>
</div> <!-- end col -->
