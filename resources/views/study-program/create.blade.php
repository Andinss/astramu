@extends('layouts.layout')

@section('content')
    <x-page-header title="Tambah Program Studi" description="Buat data program studi baru di lingkungan AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Program Studi', 'url' => route('data-study-program')],
            ['label' => 'Tambah Prodi'],
        ]" />

    @include('study-program.form', [
        'action' => route('study-program.store'),
        'method' => 'POST',
        'studyProgram' => null,
    ])
@endsection