@extends('backend.layouts.app')
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <div class="dashboard-order-summary modules-list-page">
    <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.contacts'" :addBtnShow="false" :exportBtnShow="false" :headerShow="false">
      <livewire:contact-manage.contact-table />
    </x-list-card>
  </div>
@endsection
@section('page-scripts')
@endsection
