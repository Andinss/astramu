@extends('layouts.layout')
@section('content')
    <x-page-header title="Tambah Data Fasilitas" description=""
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Fasilitas', 'url' => route('data-facility')],
            ['label' => 'Tambah Data Fasilitas']
        ]" />

    @include('facilities.form', [
        'action' => route('facility.store'),
        'method' => 'POST',
    ])
@endsection