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
        $thisMonthArchives = $archives->filter(function ($archive) use ($currentMonth, $currentYear) {
            return $archive->date_archive && 
                   $archive->date_archive->month === $currentMonth && 
                   $archive->date_archive->year === $currentYear;
        })->count();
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
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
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
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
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
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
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
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-file-unknow-line text-[24px]"></i>
            </div>
        </div>
    </div>

    <table data-table data-search-placeholder="Cari kode arsip, nama surat, atau unit..."
        data-label="data arsip" data-total-label="Arsip" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr
                class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE</th>
                <th class="py-3.5 px-5">NAMA SURAT</th>
                <th class="py-3.5 px-5">JENIS SURAT</th>
                <th class="py-3.5 px-5">TANGGAL</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($archives as $archive)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">{{ $archive->letter_number }}</span>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $archive->letter_title }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                            {{ $archive->letter_type }}
                        </span>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $archive->date_archive?->format('d M Y') }}
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                title="Lihat Detail" href="{{ route('archive.show', $archive) }}">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Ubah Arsip" href="{{ route('archive.edit', $archive) }}">
                                <i class="ri-edit-line text-[18px]"></i>
                            </a>
                            <button
                                class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Hapus" type="button" data-url="{{ route('archive.destroy', $archive) }}"
                                data-confirm-message="Hapus arsip ini beserta seluruh data nya?">
                                <i class="ri-delete-bin-line text-[18px]"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data arsip</span>
                                <span class="text-[12px] text-slate-500">Data arsip akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection