@extends('layouts.layout')

@section('content')
    <x-page-header title="Periode Akademik"
        description="Kelola data periode akademik untuk sistem AstraMU."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Periode Akademik']]">
        <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
            href="{{ route('academic-period.create') }}">
            <i class="ri-add-line text-[19px] text-[#facc15] font-bold"></i>
            <span>Tambah Periode</span>
        </a>
    </x-page-header>

    @include('components.academic-period.card-summry')

    @include('components.academic-period.table')
@endsection