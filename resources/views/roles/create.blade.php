@extends('layouts.layout')

@section('content')
    <x-page-header title="Tambah Hak Akses" description="Buat peran baru dan atur hak akses halaman untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Hak Akses & Peran', 'url' => route('data-role')],
            ['label' => 'Tambah Hak Akses', 'url' => route('role.create')],
        ]" />

    @include('roles.form', [
        'action' => route('role.store'),
        'method' => 'POST',
    ])
@endsection
