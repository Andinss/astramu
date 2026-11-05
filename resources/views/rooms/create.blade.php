@extends('layouts.layout')
@section('content')
    <x-page-header title="Tambah Data Ruangan" description=""
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Ruangan', 'url' => route('data-room')],
            ['label' => 'Tambah Data Ruangan']
        ]" />

    @include('rooms.form', [
        'action' => $action,
        'method' => $method,
        'generatedCode' => $generatedCode,
    ])
@endsection