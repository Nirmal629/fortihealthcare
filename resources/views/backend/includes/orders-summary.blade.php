<div class="col-xl-12 col-lg-12 dashboard-order-summary">
  <x-list-card :cardHeader="'Order Summary'" :baseRoute="'admin.orders'" :addBtnShow="false" :exportBtnShow="false">
    <livewire:order-manage.orders-table :isDashboard="true" />
  </x-list-card>
</div> <!-- end col -->
