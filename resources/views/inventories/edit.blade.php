@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Inventaris" description="Perbarui data inventaris barang untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Inventaris', 'url' => route('data-inventory')],
            ['label' => 'Edit Inventaris'],
        ]" />

    @include('inventories.form', [
        'action' => $action,
        'method' => $method,
        'inventory' => $inventory,
        'rooms' => $rooms,
    ])
@endsection