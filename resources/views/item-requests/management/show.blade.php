@extends('layouts.layout')

@section('content')
    <x-page-header title="Review Pengajuan Barang" description="Periksa dan berikan keputusan atas pengajuan barang."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persetujuan Pengajuan', 'url' => route('data-item-request')],
            ['label' => 'Review'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            @include('components.item-request.management.detail.card-a')
            @include('components.item-request.management.detail.card-b')
        </div>

        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            @include('components.item-request.management.detail.card-c')
            @include('components.item-request.management.detail.card-d')
        </div>
    </div>
@endsection
