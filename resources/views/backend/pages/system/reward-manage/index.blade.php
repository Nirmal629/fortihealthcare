@extends('backend.layouts.app')
@section('content')
    <x-breadcrumb :pageTitle="$pageTitle" :skipLevels=[] />
    <div class="dashboard-order-summary modules-list-page">
        <x-list-card :cardHeader="$cardHeader" :baseRoute="'admin.scratch-card-rewards'" :addBtnShow="false" :exportBtnShow="false" :headerShow="false">
            <livewire:system.scratch-card-reward-table />
        </x-list-card>
    </div>
@endsection
@push('component-scripts')
@endpush
