@extends('layouts.layout')

@section('content')
    <x-page-header title="Buat Pengaduan" description=""
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Pengaduan Saya', 'url' => route('data-my-complaint')],
            ['label' => 'Buat Pengaduan'],
        ]" />

    @include('complaints.user.form', [
        'action' => $action,
        'method' => $method,
        'units'  => $units,
        'rooms'  => $rooms,
        'complaint' => null,
        'generatedCode' => $generatedCode,
    ])
@endsection