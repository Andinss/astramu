@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Periode Akademik" description="Perbarui data periode akademik di sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Periode Akademik', 'url' => route('data-academic-period')],
            ['label' => 'Ubah Periode'],
        ]" />

    @include('academic-periods.form', [
        'action' => route('academic-period.update', $academicPeriod),
        'method' => 'PUT',
        'academicPeriod' => $academicPeriod,
    ])
@endsection