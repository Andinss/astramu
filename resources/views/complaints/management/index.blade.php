@extends('layouts.layout')
@section('content')
    <x-page-header title="Pengaduan Sarana & Prasarana" description="Kelola pengaduan fasilitas dari seluruh unit."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengaduan']]" />

    <table data-table data-search-placeholder="Cari kode, pelapor, atau ruangan..." data-label="data pengaduan"
        data-page-size="10" class="w-full text-left border-collapse">
        @include('components.complaints.management.table')
    </table>
    
    @include('components.complaints.management.modal')
@endsection
