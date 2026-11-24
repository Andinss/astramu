@extends('layouts.layout')
@section('content')
    <x-page-header
        title="Persediaan"
        description="Kelola data persediaan barang untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan'],
        ]"
    >
        <div class="flex items-center gap-2">
            @if (auth()->user()?->hasPermission('supplies.export'))
            <button type="button" data-modal-open="modal-export-supply"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                            <i class="ri-download-2-line text-[18px]"></i>
                            <span>Export</span>
                        </button>
            @endif
            <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
                href="{{ route('supplie.create') }}">
                <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                    <i class="ri-add-line"></i>
                </span>
                <span>Tambah Persediaan</span>
            </a>
        </div>
    </x-page-header>

    <!-- Stat Cards -->
    @include('components.supplies.card-summry')
    <!-- Table -->
    @include('components.supplies.table')


    @if (auth()->user()?->hasPermission('supplies.export'))
    <x-export-modal id="modal-export-supply" exportAction="{{ route('supplie.export') }}" printAction="{{ route('supplie.print') }}">
            <x-slot:exportFilters>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Kategori</label>
                    <select name="kategori"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach (\App\Models\Supplie::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category') as $kategoriOption)
                            <option value="{{ $kategoriOption }}">{{ $kategoriOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1.5">
                        <label for="export-tanggal-awal-supply" class="text-xs font-semibold text-slate-600">Tanggal Awal</label>
                        <input id="export-tanggal-awal-supply" name="tanggal_awal" type="date"
                            class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="export-tanggal-akhir-supply" class="text-xs font-semibold text-slate-600">Tanggal Akhir</label>
                        <input id="export-tanggal-akhir-supply" name="tanggal_akhir" type="date"
                            class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
                    </div>
                </div>
            </x-slot:exportFilters>
        </x-export-modal>
    @endif
@endsection
