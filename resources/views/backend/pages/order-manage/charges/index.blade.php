@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <div class="dashboard-order-summary modules-list-page">
    <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.charges'" :addBtnShow="false" :exportBtnShow="false" :headerShow="false">
      <livewire:order-manage.charges-table />
    </x-list-card>
  </div>
@endsection
@section('page-scripts')
@endsection
