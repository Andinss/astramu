@extends('layouts.layout')

@section('content')
    <x-page-header title="Tambah Pengajuan Barang" description=""
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Pengajuan Saya', 'url' => route('data-my-item-request')],
            ['label' => 'Tambah Pengajuan'],
        ]" />

    @include('item-requests.user.form', [
        'action' => route('my-item-request.store'),
        'method' => 'POST',
        'suggestedCode' => $suggestedCode,
    ])
@endsection
