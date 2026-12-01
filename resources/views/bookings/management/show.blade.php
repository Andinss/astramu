@extends('layouts.layout')

@section('content')
    <x-page-header title="Review Peminjaman"
        description="Periksa pengajuan, setujui, dan catat serah terima beserta pengembalian." :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Peminjaman', 'url' => route('data-booking')],
            ['label' => 'Review'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            @include('components.booking.management.detail.card-a')
            @include('components.booking.management.detail.card-b')
            @include('components.booking.management.detail.card-c')
        </div>

        <!-- Right Column (4 cols) -->
        @include('components.booking.management.detail.card-d')
    </div>
@endsection
