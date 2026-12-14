@extends('layouts.layout')

@section('content')

<x-page-header title="Permintaan Persediaan" description="Kelola permintaan barang persediaan dari pengguna."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('dashboard')],
        ['label' => 'Persediaan', 'url' => route('data-supplie')],
        ['label' => 'Permintaan'],
    ]">
    @if (auth()->user()?->hasPermission('supplies.export'))
    <button type="button" data-modal-open="modal-export-supply-request"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
            <i class="ri-download-2-line text-[18px]"></i>
            <span>Export</span>
        </button>
    @endif
</x-page-header>

<!-- Stat Cards -->
@include('components.supply-request.management.card-summary')

<!-- Table -->
@include('components.supply-request.management.table')

@if (auth()->user()?->hasPermission('supplies.export'))
<x-export-modal id="modal-export-supply-request" exportAction="{{ route('supply-request.export') }}" printAction="{{ route('supply-request.print') }}">
    <x-slot:exportFilters>
        @include('components.supply-request.management.export-filter')
    </x-slot:exportFilters>
</x-export-modal>
@endif
@endsection