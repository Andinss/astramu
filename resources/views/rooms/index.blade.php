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
    @include('components.room.card-summry')

    <!-- Table -->
    @include('components.room.table')

    @if ($canExportRoom || $canImportRoom)
        <x-export-import-modal id="modal-room" exportAction="{{ route('room.export') }}"
            importAction="{{ route('room.import') }}" printAction="{{ route('room.print') }}" :canExport="$canExportRoom"
            :canImport="$canImportRoom">
            <x-slot:exportFilters>
                @include('components.room.export-filter')
            </x-slot:exportFilters>

            <x-slot:importFilters>
                @include('components.room.import-filter')
            </x-slot:importFilters>
        </x-export-import-modal>
    @endif
@endsection
