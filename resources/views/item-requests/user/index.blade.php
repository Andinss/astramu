@extends('layouts.layout')

@section('content')
    <x-page-header title="Pengajuan Saya"
        description="Kelola pengajuan kebutuhan barang hingga proses persetujuan pengadaan." :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengajuan Saya']]">
        <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
            href="{{ route('my-item-request.create') }}">
            <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                <i class="ri-add-line"></i>
            </span>
            <span>Tambah Pengajuan</span>
        </a>
    </x-page-header>

    @include('components.item-request.user.card-summry')

    @include('components.item-request.user.table')
@endsection



