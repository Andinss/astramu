@extends('layouts.layout')
@section('title', 'AstraMU | Jadwal')
@section('content')
    <x-page-header title="Jadwal"
        description="Kelola jadwal kuliah: program studi, mata kuliah, jam pelaksanaan dan seterusnya."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Jadwal', 'url']]">
        @php
            $canExportSchedule = auth()->user()?->hasPermission('schedule.export');
            $canImportSchedule = auth()->user()?->hasPermission('schedule.import');
            $canCreateSchedule = auth()->user()?->hasPermission('schedule.create');
        @endphp
        @if ($canExportSchedule || $canImportSchedule || $canCreateSchedule)

            <div class="flex item-center gap-2">
                @if ($canExportSchedule || $canImportSchedule)
                    <button type="button" data-modal-open="modal-schedule"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                        <i class="ri-upload-cloud-2-line text-[18px]"></i>
                        <span>Export / Import</span>
                    </button>
                @endif
                @if ($canCreateSchedule)
                    <a href="{{ route('schedule.create', array_filter(['period' => $academicPeriod?->id, 'prodi' => $prodiFilter?->code])) }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]">
                        <i class="ri-add-line text-[18px] text-[#facc15]"></i>
                        <span>Tambah Jadwal</span>
                    </a>
                @endif
            </div>
        @endif
    </x-page-header>

    <!-- Stat Cards -->
    @include('components.schedule.card-summry')
    @include('components.schedule.table')



      @if ($canExportSchedule || $canImportSchedule)
      <x-export-import-modal id="modal-schedule" exportAction="{{ route('schedule.export') }}" importAction="{{ route('schedule.import') }}" validateAction="{{ route('schedule.import.validate') }}" printAction="{{ route('schedule.print') }}" :canExport="$canExportSchedule" :canImport="$canImportSchedule">
        <x-slot:exportFilters>
            @include('components.schedule.export-filter')
        </x-slot:exportFilters>

        <x-slot:importFilters>
            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600">Petunjuk Import</span>
                    <a href="{{ route('schedule.template') }}" class="text-[12px] font-semibold text-blue-600 hover:underline">
                        Unduh Template Excel
                    </a>
                </div>
                <p class="text-[12px] text-slate-500">
                    Isi kolom <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">KODE</code> kosong agar sistem
                    generate otomatis; <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">JAM_MULAI</code> &
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">JAM_SELESAI</code> pakai format
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">08:00–09:40</code>.
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">JUMLAH_MAHASISWA</code> tidak boleh
                    melebihi kapasitas kursi ruangan. Klik <span class="font-semibold text-slate-700">Validasi File</span>
                    untuk melihat baris yang aman/bentrok sebelum import.
                </p>
            </div>
        </x-slot:importFilters>
    </x-export-import-modal>
      @endif
@endsection
