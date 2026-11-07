@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Jadwal" description="Perbarui data jadwal kuliah yang sudah ada."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Jadwal', 'url' => route('data-schedule')],
            ['label' => 'Ubah Jadwal'],
        ]" />

    @include('schedule.management.form', [
        'action'   => route('schedule.update', $schedule),
        'method'   => 'PUT',
        'schedule' => $schedule,
    ])
@endsection
