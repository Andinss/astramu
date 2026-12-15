@extends('layouts.layout')

@section('content')
    <x-page-header title="Pengaduan Saya" description="Kelola laporan kerusakan sarana dan prasarana Anda."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengaduan Saya']]">
        <a href="{{ route('my-complaint.create') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99] inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                <i class="ri-add-line"></i>
            </span>
            <span>Buat Pengaduan</span>
        </a>
    </x-page-header>

    <!-- Stat Cards -->
    @include('components.complaints.user.card-summry')

    <table data-table data-search-placeholder="Cari kode atau ruangan..." data-label="data pengaduan" data-page-size="10" class="w-full text-left border-collapse">
       @include('components.complaints.user.table')
    </table>
@endsection