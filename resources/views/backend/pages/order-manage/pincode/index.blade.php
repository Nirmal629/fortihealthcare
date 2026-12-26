@extends('backend.layouts.app')
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <div class="dashboard-order-summary modules-list-page">
    <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.pincode'" :addBtnShow="false" :exportBtnShow="false" :headerShow="false">
      <livewire:order-manage.pincode-table />
    </x-list-card>
  </div>
@endsection
@push('component-scripts')
  {{-- <script>
    $(document).ready(function() {
      $('#addBtn').attr('style', 'display: none !important');
      $('#refresh').attr('style', 'display: none !important');
    });
  </script> --}}
@endpush
