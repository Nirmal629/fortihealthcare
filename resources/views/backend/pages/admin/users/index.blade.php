@extends('backend.layouts.app')
@section('page-styles')
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <div class="dashboard-order-summary modules-list-page">
    <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.users'" :addBtnShow="false" :exportBtnShow="false" :headerShow="false">
      <livewire:admin.admin-user-table />
    </x-list-card>
  </div>
@endsection
@section('page-scripts')
@endsection
