<div class="col-xl-12 col-lg-12 dashboard-order-summary dashboard-top-selling-products">
  <x-list-card :cardHeader="'Top Selling Products'" :baseRoute="'admin.departments'" :addBtnShow="false" :exportBtnShow="false">
    <livewire:reports.top-selling-products-table :isDashboard="true" />
  </x-list-card>
</div> <!-- end col -->
