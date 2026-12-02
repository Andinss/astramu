@extends('layouts.layout')

@section('content')
    <x-page-header title="Unit" description="Kelola data unit yang ada di sistem AstraMU."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Unit']]">
        <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
            href="{{ route('unit.create') }}">
            <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                <i class="ri-add-line"></i>
            </span>
            <span>Tambah Unit</span>
        </a>
    </x-page-header>

    <!-- Stat Cards -->
    @include('components.unit.card-summry')

    <!-- Tabel Unit -->
    @include('components.unit.table')
    
@endsection
