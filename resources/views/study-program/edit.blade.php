@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Program Studi" description="Perbarui data program studi di lingkungan AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Program Studi', 'url' => route('data-study-program')],
            ['label' => 'Ubah Prodi'],
        ]" />

    @include('study-program.form', [
        'action' => route('study-program.update', $studyProgram),
        'method' => 'PUT',
        'studyProgram' => $studyProgram,
    ])
@endsection