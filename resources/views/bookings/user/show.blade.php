@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Peminjaman" description="Informasi lengkap pengajuan peminjaman Anda." :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('dashboard')],
        ['label' => 'Peminjaman Saya', 'url' => route('data-my-booking')],
        ['label' => 'Detail'],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            @include('components.booking.user.detail.card-a')
            @include('components.booking.user.detail.card-b')
            @include('components.booking.user.detail.card-c')
        </div>

        <!-- Right Column (4 cols) -->
        @include('components.booking.user.detail.card-d')
    </div>
@endsection
