@extends('backend.layouts.app')

@section('page-styles')
  {{-- Add custom styles here if needed --}}
@endsection

@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels="[]" />

  <div class="dashboard-order-summary modules-list-page">
    <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.coupons'" :addBtnShow="false" :exportBtnShow="false" :headerShow="false">
      <livewire:promotions.coupon-table />
    </x-list-card>
  </div>
@endsection

@section('page-scripts')
  {{-- Add page-specific scripts here if needed --}}
@endsection
