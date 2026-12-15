@extends('layouts.layout')

@section('content')
    <x-page-header title="Pengaduan Sarana & Prasarana" description="Kelola pengaduan fasilitas dari seluruh unit."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengaduan']]">
        @if (auth()->user()?->hasPermission('complaints.export'))
            <button type="button" data-modal-open="modal-export-complaint"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                <i class="ri-download-2-line text-[18px]"></i>
                <span>Export</span>
            </button>
        @endif
    </x-page-header>

    <!-- Stat Cards -->
    @include('components.complaints.management.card-summry')

    <table data-table data-search-placeholder="Cari kode, pelapor, atau ruangan..." data-label="Pengaduan"
        data-page-size="10" class="w-full text-left border-collapse">
        @include('components.complaints.management.table')
    </table>

    @if (auth()->user()?->hasPermission('complaints.export'))
    <x-export-modal id="modal-export-complaint" exportAction="{{ route('complaint.export') }}" printAction="{{ route('complaint.print') }}">
            <x-slot:exportFilters>
                @include('components.complaints.management.export-filter')
            </x-slot:exportFilters>
        </x-export-modal>
    @endif
@endsection