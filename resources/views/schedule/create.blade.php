@extends('layouts.layout')

@section('content')
    <x-page-header title="Tambah Jadwal" description="Tambahkan jadwal kuliah baru untuk tahun ajaran terpilih."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Jadwal', 'url' => route('data-schedule')],
            ['label' => 'Tambah Jadwal'],
        ]" />

    @include('schedule.form', [
        'action'        => route('schedule.store'),
        'method'        => 'POST',
        'schedule'      => null,
        'generatedCode' => $generatedCode,
    ])
@endsection
