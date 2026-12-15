@extends('layouts.layout')
   @php
        $totalRequests = $itemRequests->count();
        $pendingStep1 = $itemRequests->where('status', 'Pending')->count();
        $pendingStep2 = $itemRequests->where('status', 'Approved')->count();
        $completedRequests = $itemRequests->where('status', 'Completed')->count();
    @endphp
    
   @section('content')
       <x-page-header title="Pengajuan Pengadaan"
           description="Kelola pengajuan kebutuhan barang hingga proses persetujuan pengadaan." :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengajuan Pengadaan']]">
            @if (auth()->user()?->hasPermission('item-requests.export'))
                <button type="button" data-modal-open="modal-export-item-request"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                    <i class="ri-download-2-line text-[18px]"></i>
                    <span>Export</span>
                </button>
            @endif
        </x-page-header>

    @include('components.item-request.management.card-summry')

    @include('components.item-request.management.table')

    @if (auth()->user()?->hasPermission('item-requests.export'))
    <x-export-modal id="modal-export-item-request" exportAction="{{ route('item-request.export') }}" printAction="{{ route('item-request.print') }}">
            <x-slot:exportFilters>
                @include('components.item-request.management.export-filter')
            </x-slot:exportFilters>
        </x-export-modal>
    @endif
   @endsection
