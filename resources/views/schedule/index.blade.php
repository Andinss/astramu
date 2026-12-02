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

    <div data-table-filters class="flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <div class="relative">
                <select id="period" name="period" data-slim data-table-filter="period"
                    class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                    @forelse ($academicPeriods as $periodOption)
                        <option value="{{ $periodOption->id }}" @selected($academicPeriod?->id === $periodOption->id)>
                            {{ $periodOption->name }}{{ $periodOption->is_active ? ' (Aktif)' : '' }} | {{ $periodOption->semester_type === 'odd' ? 'Ganjil' : 'Genap' }}
                        </option>
                    @empty
                        <option value="" disabled selected>Belum ada tahun ajaran</option>
                    @endforelse
                </select>
                <i
                    class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <div class="relative">
                <select id="prodi" name="prodi" data-slim data-table-filter="prodi"
                    class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                    <option value="" @selected(!$prodiFilter)>Semua Program Studi</option>
                    @foreach ($studyPrograms as $prodiOption)
                        <option value="{{ $prodiOption->code }}" @selected($prodiFilter?->code === $prodiOption->code)>
                            {{ $prodiOption->name }} | {{ $prodiOption->semester }}
                        </option>
                    @endforeach
                </select>
                <i
                    class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
            </div>
        </div>
    </div>

    <!-- table -->
    @include('components.schedule.table')

    @if ($canExportSchedule || $canImportSchedule)
    <x-export-import-modal id="modal-schedule" exportAction="{{ route('schedule.export') }}" importAction="{{ route('schedule.import') }}" printAction="{{ route('schedule.print') }}" :canExport="$canExportSchedule" :canImport="$canImportSchedule">
        <x-slot:exportFilters>
            @include('components.schedule.export-filter')
        </x-slot:exportFilters>

        <x-slot:importFilters>
            @include('components.schedule.import-filter')
        </x-slot:importFilters>
    </x-export-import-modal>
      @endif
@endsection