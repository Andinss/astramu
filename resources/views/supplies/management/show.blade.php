@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Persediaan" description="Informasi lengkap barang persediaan dan riwayat permintaan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan', 'url' => route('data-supplie')],
            ['label' => 'Detail'],
        ]">
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            {{-- Card A: Informasi Barang --}}
            @include('components.supplies.management.detail.card-a')

            {{-- Card B: Riwayat Permintaan --}}
            @include('components.supplies.management.detail.card-b')

            {{-- Card C: Riwayat Transaksi Stok --}}
            @include('components.supplies.management.detail.card-c')
        </div>

        <!-- Right Column (4 cols): Foto -->
        @include('components.supplies.management.detail.card-d')
    </div>
@endsection
