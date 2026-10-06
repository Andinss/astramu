@extends('layouts.layout')
@section('content')
    <x-page-header title="Peminjaman"
        description="Kelola peminjaman ruangan, gedung, dan fasilitas sarana dan prasarana Ma’soem University."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Peminjaman', 'url']]">
        <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
            href="{{ route('booking.create') }}">
            <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                <i class="ri-add-line"></i>
            </span>

            <span>Tambah Peminjaman</span>
        </a>
    </x-page-header>


@endsection