@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Arsip Surat" description="Informasi lengkap arsip surat dan berkas dokumen."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Arsip', 'url' => route('data-archive')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
             <!-- Card A: Informasi Surat -->
            @include('components.archive.detail.card-a')

             <!-- Card B: Berkas Dokumen (dengan preview) -->
            @include('components.archive.detail.card-b')
        </div>

        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <!-- Card: Info Ringkas -->
            @include('components.archive.detail.card-c')
        </div>
    </div>
@endsection
