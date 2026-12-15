@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Hak Akses" description="Perbarui data peran dan hak akses halaman untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Hak Akses & Peran', 'url' => route('data-role')],
            ['label' => 'Ubah Hak Akses', 'url' => route('role.edit', $role)],
        ]" />

    @include('roles.form', [
        'action' => route('role.update', $role),
        'method' => 'PUT',
    ])
@endsection
