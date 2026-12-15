@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Peminjaman" description="Perbarui data peminjaman ruangan dan/atau barang."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Peminjaman', 'url' => route('data-booking')],
            ['label' => 'Ubah Peminjaman'],
        ]" />

    @include('bookings.management.form', [
        'action'      => route('booking.update', $booking),
        'method'      => 'PUT',
        'booking'     => $booking,
        'units'       => $units,
        'rooms'       => $rooms,
        'inventories' => $inventories,
    ])
@endsection
