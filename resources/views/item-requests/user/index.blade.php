@extends('layouts.layout')
@section('content')
    <x-page-header title="Pengajuan Saya"
        description="Kelola pengajuan kebutuhan barang hingga proses persetujuan pengadaan." :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengajuan Saya']]">
        <a href="{{ route('my-item-request.create') }}"
            class="px-4 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold inline-flex items-center justify-center gap-2 shadow-sm transition-colors">
            <i class="ri-add-line text-[18px]"></i>
            <span>Tambah Pengajuan</span>
        </a>
    </x-page-header>

    @include('components.item-request.user.card-summry')

    @include('components.item-request.user.table')
@endsection
