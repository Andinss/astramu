@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Pengajuan Barang" description="Informasi lengkap pengajuan kebutuhan barang Anda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Pengajuan Saya', 'url' => route('data-my-item-request')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            @include('components.item-request.user.detail.card-a')
            @include('components.item-request.user.detail.card-b')
        </div>

        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            @include('components.item-request.user.detail.card-c')
            @include('components.item-request.user.detail.card-d')
        </div>
    </div>
@endsection
