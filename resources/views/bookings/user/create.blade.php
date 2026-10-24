@extends('layouts.layout')

@section('content')
    <x-page-header title="Buat Peminjaman" description="Ajukan peminjaman ruangan dan/atau barang untuk kegiatan Anda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Peminjaman', 'url' => route('data-my-booking')],
            ['label' => 'Tambah Peminjaman'],
        ]" />

    @include('bookings.user.form', [
        'action'      => route('my-booking.store'),
        'method'      => 'POST',
        'booking'     => null,
        'units'       => $units,
        'rooms'       => $rooms,
        'inventories' => $inventories,
    ])
@endsection