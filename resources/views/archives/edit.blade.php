@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Fasilitas" description="Perbarui data peran dan hak akses halaman untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Arsip', 'url' => route('data-archive')],
            ['label' => 'Edit Arsip'],
        ]" />

    @include('archives.form', [
        'action' => route('archive.update', $archive),
        'method' => 'PUT',
        'formArchive'=> $archive
    ])
@endsection
