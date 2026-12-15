@extends('layouts.layout')

@section('content')
    <x-page-header title="Tambah Inventaris" description=""
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Inventaris', 'url' => route('data-inventory')],
            ['label' => 'Tambah Inventaris'],
        ]" />

    @include('inventories.form', [
        'action' => $action,
        'method' => $method,
        'inventory' => null,
        'rooms' => $rooms,
        'generatedCode' => $generatedCode,
    ])
@endsection