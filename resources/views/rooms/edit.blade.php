@extends('layouts.layout')

@section('content')
    <x-page-header title="Ubah Ruangan" description="Perbarui data peran dan hak akses halaman untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Ruangan', 'url' => route('data-room')],
            ['label' => 'Edit Ruangan'],
        ]" />

    @include('rooms.form', [
        'action' => route('room.update', $room),
        'method' => 'PUT',
        'formRoom'=> $room
    ])
@endsection
