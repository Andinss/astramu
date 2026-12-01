@extends('layouts.layout')

@section('content')
    <x-page-header title="Inventaris" description="Kelola inventaris barang, permintaan di sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Inventaris', 'url' => route('data-inventory')],
        ]">
        <div class="flex items-center gap-2">
            @if (auth()->user()?->hasPermission('inventories.export'))
                <button   button type="button" data-modal-open="modal-export-inventory"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                    <i class="ri-download-2-line text-[18px]"></i>
                    <span>Export</span>
                </button>
            @endif
            <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
                href="{{ route('inventory.create') }}">
                <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                    <i class="ri-add-line"></i>
                </span>

                <span>Tambah Inventaris</span>
            </a>
        </div>
    </x-page-header>

    <!-- Stat Cards -->
    @include('components.inventory.card-summry')
    
    <!-- Table -->
    @include('components.inventory.table')

    @if (auth()->user()?->hasPermission('inventories.export'))
    <x-export-modal id="modal-export-inventory" exportAction="{{ route('inventory.export') }}" printAction="{{ route('inventory.print') }}">
            <x-slot:exportFilters>
                @include('components.inventory.export-filter')
            </x-slot:exportFilters>
        </x-export-modal>
    @endif
@endsection