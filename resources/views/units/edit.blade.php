@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Unit" description="Perbarui data peran dan hak akses halaman untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Unit', 'url' => route('data-unit')],
            ['label' => 'Edit Unit'],
        ]" />

    @include('units.form', [
        'action' => route('unit.update', $unit),
        'method' => 'PUT',
        'formUnit'=> $unit
    ])
@endsection
