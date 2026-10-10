@extends('layouts.layout')
@section('content')
    <x-page-header title="Tambah Data Unit" description=""
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Unit', 'url' => route('data-role')],
            ['label' => 'Tambah Data Unit', 'url' => route('unit.create')],
        ]" />

    @include('units.form', [
        'action' => route('unit.store'),
        'method' => 'POST',
    ])
@endsection
