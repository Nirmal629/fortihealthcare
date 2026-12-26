@extends('backend.layouts.app')
@section('page-styles')
  <link href="{{ asset('/public/backend/assetss/select2/select2.min.css') }}" rel="stylesheet" />
@endsection
@section('content')
  <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
  <div class="dashboard-order-summary modules-list-page">
    <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.orders'" :addBtnShow="false" :exportBtnShow="false" :headerShow="false">
      <livewire:order-manage.orders-table />
    </x-list-card>
  </div>

  {{-- Chatbot UI --}}
  {{-- <div class="card mt-4">
    <div class="card-header">AI Chatbot Assistant</div>
    <div class="card-body" id="chat-box" style="height:300px; overflow-y:auto; background:#f9f9f9;">
      <div id="messages"></div>
    </div>
    <div class="card-footer d-flex">
      <input type="text" id="chat-input" class="form-control me-2" placeholder="Ask about orders or anything...">
      <button id="send-btn" class="btn btn-primary">Send</button>
    </div>
  </div> --}}
@endsection
@section('page-scripts')
@endsection
