@extends('layouts.layout')
@section('content')
    <x-page-header title="Ubah Fasilitas" description="Perbarui data peran dan hak akses halaman untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Fasilitas', 'url' => route('data-facility')],
            ['label' => 'Edit Fasilitas'],
        ]" />

    @include('facilities.form', [
        'action' => route('facility.update', $facility),
        'method' => 'PUT',
        'formFacility'=> $facility
    ])
@endsection
