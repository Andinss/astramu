@extends('layouts.layout')

@section('content')
    <x-page-header title="Arsip" description="Kelola penyimpanan dan pencarian arsip surat serta dokumen administrasi."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Arsip']]">
        <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
            href="{{ route('archive.create') }}">
            <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                <i class="ri-add-line"></i>
            </span>
            <span>Tambah Arsip</span>
        </a>
    </x-page-header>

    @include('components.archive.card-summry')

    @include('components.archive.table')
@endsection
