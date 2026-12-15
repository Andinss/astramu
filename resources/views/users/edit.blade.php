@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Pengguna" description="Perbarui data peran dan hak akses halaman untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Pengguna', 'url' => route('data-user')],
            ['label' => 'Edit Pengguna'],
        ]" />

    @include('users.form', [
        'action' => route('user.update', $user),
        'method' => 'PUT',
        'formUser'=> $user
    ])
@endsection
