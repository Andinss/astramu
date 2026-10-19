@extends('layouts.layout')

@section('content')
    <x-page-header title="Tambah Periode Akademik" description="Buat data periode akademik baru untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Periode Akademik', 'url' => route('data-academic-period')],
            ['label' => 'Tambah Periode'],
        ]" />

    @include('academic-periods.form', [
        'action' => route('academic-period.store'),
        'method' => 'POST',
        'academicPeriod' => null,
    ])
@endsection