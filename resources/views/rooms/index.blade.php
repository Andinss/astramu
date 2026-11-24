@extends('layouts.layout')
@section('title', 'AstraMU | Ruangan')
@section('content')
    <x-page-header title="Ruangan" description="Kelola data ruangan dan fasilitas kampus AstraMU." :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Ruangan']]">
        @php
            $canExportRoom = auth()->user()?->hasPermission('rooms.export');
            $canImportRoom = auth()->user()?->hasPermission('rooms.import');
            $canCreateRoom = auth()->user()?->hasPermission('rooms.create');
        @endphp
        <div class="flex items-center gap-2">
            @if ($canExportRoom || $canImportRoom)
                <button type="button" data-modal-open="modal-room"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                    <i class="ri-upload-cloud-2-line text-[18px]"></i>
                    <span>Export / Import</span>
                </button>
            @endif
            @if ($canCreateRoom)
                <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
                    href="{{ route('rooms.create') }}">
                    <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                        <i class="ri-add-line"></i>
                    </span>
                    <span>Tambah Ruangan</span>
                </a>
            @endif
        </div>
    </x-page-header>

    <!-- Stat Cards -->
    @php
        $totalRooms = $rooms->count();
        $activeRooms = $rooms->where('is_active', true)->count();
        $inactiveRooms = $rooms->where('is_active', false)->count();
        $totalCapacity = $rooms->sum('chair_total');
    @endphp


    @include('components.room.card-summry')
    @include('components.room.table')
    <!-- Table -->


    @if ($canExportRoom || $canImportRoom)
        <x-export-import-modal id="modal-room" exportAction="{{ route('room.export') }}"
            importAction="{{ route('room.import') }}" printAction="{{ route('room.print') }}" :canExport="$canExportRoom"
            :canImport="$canImportRoom">
            <x-slot:exportFilters>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Status</label>
                    <select name="status" class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Status</option>
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Unit Pengelola</label>
                    <select name="unit" class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Unit</option>
                        @foreach (\App\Models\Unit::orderBy('name')->pluck('name') as $unitOption)
                            <option value="{{ $unitOption }}">{{ $unitOption }}</option>
                        @endforeach
                    </select>
                </div>
            </x-slot:exportFilters>

            <x-slot:importFilters>
                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-600">Petunjuk Import</span>
                        <a href="{{ route('room.template') }}"
                            class="text-[12px] font-semibold text-blue-600 hover:underline">
                            Unduh Template Excel
                        </a>
                    </div>
                    <p class="text-[12px] text-slate-500">
                        Isi kolom <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">KODE</code> kosong agar
                        sistem
                        generate otomatis dari <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">GEDUNG</code> +
                        <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">TIPE_RUANGAN</code>.
                        <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">STATUS</code> isi
                        <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">Aktif</code> atau
                        <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">Nonaktif</code>.
                    </p>
                </div>
            </x-slot:importFilters>
        </x-export-import-modal>
    @endif
@endsection
