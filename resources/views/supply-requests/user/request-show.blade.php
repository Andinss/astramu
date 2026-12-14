@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Permintaan" description="Informasi lengkap permintaan barang persediaan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Permintaan Saya'],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left: Detail -->
        @include('components.supply-request.user.detail.card-a')

        <!-- Right: Timeline Status -->
        @include('components.supply-request.user.detail.card-b')
    </div>
@endsection
