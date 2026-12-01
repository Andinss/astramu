@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Pengaduan" description="Status dan tanggapan dari laporan Anda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Pengaduan Saya', 'url' => route('data-my-complaint')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <!-- Card Informasi Pengaduan -->
            @include('components.complaints.user.detail.card-a')
        </div>

        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <!-- Card Informasi Tambahan (Balasan Admin) -->
            @include('components.complaints.user.detail.card-b')
        </div>
    </div>
@endsection