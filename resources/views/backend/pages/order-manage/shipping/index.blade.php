@extends('backend.layouts.app')
@section('page-styles')
  <style>
    .disabled-link {
      pointer-events: none;
      opacity: 0.5;
      cursor: not-allowed;
    }
  </style>
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <div class="dashboard-order-summary modules-list-page">
    <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.shipment-management'" :addBtnShow="false" :exportBtnShow="false" :headerShow="false">
      <livewire:order-manage.shipping-table />
    </x-list-card>
  </div>
@endsection
@section('page-scripts')
@endsection
