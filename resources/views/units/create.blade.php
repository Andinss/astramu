@extends('layouts.layout')

@section('content')
    <x-page-header title="Tambah Data Unit" description=""
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Unit', 'url' => route('data-unit')],
            ['label' => 'Tambah Data Unit'],
        ]" />

    @include('units.form', [
        'action' => $action,
        'method' => $method,
        'generatedCode' => $generatedCode,
    ])
@endsection