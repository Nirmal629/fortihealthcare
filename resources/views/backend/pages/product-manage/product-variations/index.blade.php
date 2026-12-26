@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <div class="dashboard-order-summary modules-list-page">
    <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.product-variations'" :addBtnShow="false" :exportBtnShow="false" :headerShow="false">
      @include('backend.pages.product-manage.products.partials.variant-price-image')
    </x-list-card>
  </div>
@endsection
@section('page-scripts')
  <script src="{{ asset('/public/backend/assetss/js/jquery.validate.min.js') }}"></script>
@endsection
