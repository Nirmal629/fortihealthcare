@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <div class="dashboard-order-summary modules-list-page">
    <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.product-attribute-values'" :addBtnShow="false" :exportBtnShow="false" :headerShow="false">
      <livewire:product-manage.attribute-value-table />
    </x-list-card>
  </div>
@endsection
@section('page-scripts')
@endsection
