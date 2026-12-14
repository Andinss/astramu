@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Persediaan" description="Perbarui data persediaan barang untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan', 'url' => route('data-supplie')],
            ['label' => 'Edit Persediaan'],
        ]" />

    @include('supplies.management.form', [
        'action' => $action,
        'method' => $method,
        'supply' => $supply,
    ])
@endsection