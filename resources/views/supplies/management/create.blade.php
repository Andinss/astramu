@extends('layouts.layout')

@section('content')
    <x-page-header title="Tambah Data Persediaan" description=""
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan', 'url' => route('data-supplie')],
            ['label' => 'Tambah Data Persediaan']
        ]" />

    @include('supplies.management.form', [
        'action' => $action,
        'method' => $method,
        'generatedCode' => $generatedCode,
    ])
@endsection