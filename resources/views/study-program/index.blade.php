@extends('layouts.layout')

@section('content')
    <x-page-header title="Program Studi" description="Kelola data program studi dan unit/fakultas di lingkungan AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Program Studi', 'url' => route('data-study-program')],
        ]">
        <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
            href="{{ route('study-program.create') }}">
            <i class="ri-add-line text-[19px] text-[#facc15] font-bold"></i>
            <span>Tambah Prodi</span>
        </a>
    </x-page-header>

    <!-- 3 Kartu Ringkasan -->
    @include('components.study-program.card-summry')

    <!-- Tabel Program Studi -->
    @include('components.study-program.table')  
@endsection