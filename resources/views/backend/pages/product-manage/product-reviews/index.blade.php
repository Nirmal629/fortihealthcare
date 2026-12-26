@extends('backend.layouts.app')
@section('page-styles')
  <link href="{{ asset('/public/backend/assetss/select2/select2.min.css') }}" rel="stylesheet" />
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <div class="dashboard-order-summary modules-list-page">
    <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.product-reviews'" :addBtnShow="false" :exportBtnShow="false" :headerShow="false">
      <livewire:product-manage.product-review-table />
    </x-list-card>
  </div>
@endsection
@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/select2/select2.min.js') }}"></script>
@endsection
