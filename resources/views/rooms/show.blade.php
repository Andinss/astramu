@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Ruangan" description="Informasi lengkap ruangan dan inventaris yang tersedia."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Ruangan', 'url' => route('data-room')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">

            <!-- Card A: Informasi Ruangan -->
            @include('components.room.detail.card-a')
            <!-- Card B: Inventaris Ruangan -->
            @include('components.room.detail.card-b')


        </div>

        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">

                      <!-- Card: Foto Ruangan -->
         @include('components.room.detail.right-column')



        </div>
    </div>
@endsection
