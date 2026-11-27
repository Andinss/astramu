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

    <!-- Stat Cards -->
    @php
        $totalArchives = $archives->count();
        $totalTypes = $archives->pluck('letter_type')->filter()->unique()->count();
        $currentMonth = now()->month;
        $currentYear = now()->year;
        $thisMonthArchives = $archives
            ->filter(function ($archive) use ($currentMonth, $currentYear) {
                return $archive->date_archive &&
                    $archive->date_archive->month === $currentMonth &&
                    $archive->date_archive->year === $currentYear;
            })
            ->count();
        $noFileArchives = $archives->whereNull('letter_file')->count();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Arsip -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Arsip</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalArchives }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-archive-2-line text-[14px]"></i>Semua surat terarsip
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-archive-2-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Tipe Surat -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Tipe Surat</span>
                <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $totalTypes }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-price-tag-3-line text-[14px]"></i>Kategori berbeda
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-price-tag-3-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Arsip Bulan Ini -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Arsip Bulan Ini</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $thisMonthArchives }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-calendar-check-line text-[14px]"></i>Diarsipkan bulan ini
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-calendar-check-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Tanpa Berkas -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Tanpa Berkas</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $noFileArchives }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-file-unknow-line text-[14px]"></i>Belum ada file
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-file-unknow-line text-[24px]"></i>
            </div>
        </div>
    </div>

    @include('components.archive.table')
@endsection
