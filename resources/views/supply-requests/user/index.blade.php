@extends('layouts.layout')

@section('content')

<x-page-header title="Permintaan Saya" description="Kelola permintaan barang persediaan yang Anda ajukan."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('dashboard')],
        ['label' => 'Persediaan', 'url' => route('data-my-supply')],
        ['label' => 'Permintaan Saya'],
    ]">
</x-page-header>

<!-- Stat Cards -->
@include('components.supply-request.user.card-summry')

<!-- Table -->
@include('components.supply-request.user.table')
@endsection