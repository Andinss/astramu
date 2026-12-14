@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Permintaan" description="Kelola permintaan barang persediaan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan', 'url' => route('data-supplie')],
            ['label' => 'Permintaan', 'url' => route('supply-request.index')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Detail -->
        @include('components.supply-request.management.detail.card-a')

        <!-- Right: Aksi -->
        @include('components.supply-request.management.detail.card-b')
    </div>
@endsection