@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Pengajuan Barang" description="Perbarui data pengajuan kebutuhan barang Anda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Pengajuan Saya', 'url' => route('data-my-item-request')],
            ['label' => 'Edit Pengajuan'],
        ]" />

    @include('item-requests.user.form', [
        'action' => route('my-item-request.update', $itemRequest),
        'method' => 'PUT',
        'itemRequest' => $itemRequest
    ])
@endsection
