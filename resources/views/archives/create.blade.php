@extends('layouts.layout')

@section('content')
    <x-page-header title="Tambah Data Arsip" description=""
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Arsip', 'url' => route('data-archive')],
            ['label' => 'Tambah Data Arsip']
        ]" />

    @include('archives.form', [
        'action' => route('archive.store'),
        'method' => 'POST',
    ])
@endsection