@extends('layouts.layout')

@section('content')
    <x-page-header title="" description="" :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('dashboard')],
        ['label' => 'Arsip', 'url' => route('data-archive')],
        ['label' => 'Detail'],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols): Specifications & Logs -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <!-- Card Section A: Informasi Barang / Aset -->
            @include('components.academic-period.detail.card-a')

            <!-- Card Section B: Penempatan & Kondisi Terkini -->
            @include('components.academic-period.detail.card-b')
        </div>

        <!-- Right Column (4 cols): Media & Related Documents -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <!-- Card: Foto & Tampilan Fisik -->
            @include('components.academic-period.detail.card-c')

            <!-- Card: Dokumen Terkait -->
            @include('components.academic-period.detail.card-d')
        </div>
    </div>
@endsection
