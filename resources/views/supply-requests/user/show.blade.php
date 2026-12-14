@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Persediaan" description="Informasi lengkap barang persediaan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan', 'url' => route('data-my-supply')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols): Info Barang -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            {{-- Card A: Informasi Barang --}}
            @include('components.supplies.user.detail.card-a')

            {{-- Card B: Riwayat Permintaan Saya --}}
            @include('components.supplies.user.detail.card-b')
        </div>

        <!-- Right Column (4 cols): Foto & Form Minta -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            @include('components.supplies.user.detail.card-c')
        </div>
    </div>
@endsection