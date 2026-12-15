@extends('layouts.layout')

@section('content')
    <x-page-header title="Tambah Data Pengguna" description=""
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Pengguna', 'url' => route('data-user')],
            ['label' => 'Tambah Data Pengguna']
        ]" />

    @include('users.form', [
        'action' => route('user.store'),
        'method' => 'POST',
    ])
@endsection
