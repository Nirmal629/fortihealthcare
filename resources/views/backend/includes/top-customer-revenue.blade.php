
<x-list-card :cardHeader="'Top Customer Revenue'" :baseRoute="'admin.departments'" :addBtnShow="false" :exportBtnShow="false">
  <livewire:reports.top-customer-by-revenue-table :isDashboard="true" />
</x-list-card>
