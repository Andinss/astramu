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
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <!-- Card 1: Total Prodi -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Program Studi</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalStudyPrograms ?? 0 }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-book-open-line text-[14px]"></i>Data terdaftar
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-book-open-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Prodi Aktif -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Prodi Aktif</span>
                <span class="text-2xl font-bold text-emerald-800 tracking-tight">{{ $activeStudyPrograms ?? 0 }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-checkbox-circle-line text-[14px]"></i>Beroperasi
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-check-double-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Prodi Nonaktif -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Prodi Nonaktif</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $inactiveStudyPrograms ?? 0 }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-pause-circle-line text-[14px]"></i>Tidak aktif
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-bookmark-3-line text-[24px]"></i>
            </div>
        </div>
    </div>

    <!-- Tabel Program Studi -->
    <table data-table data-search-placeholder="Cari kode prodi, nama prodi, atau unit..."
        data-label="data program studi" data-total-label="Program Studi" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE PRODI</th>
                <th class="py-3.5 px-5">NAMA PROGRAM STUDI</th>
                <th class="py-3.5 px-5">SEMESTER</th>
                <th class="py-3.5 px-5">UNIT / FAKULTAS</th>
                <th class="py-3.5 px-5 text-center">STATUS</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($studyPrograms as $prodi)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-slate-900 bg-yellow-400">
                            {{ $prodi->code }}
                        </span>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $prodi->name }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-blue-600">
                            {{ $prodi->semester }}
                        </span>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $prodi->unit->name ?? '-' }}
                    </td>
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        @if ($prodi->is_active)
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-emerald-500">
                                Aktif
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-slate-500">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Ubah Prodi" href="{{ route('study-program.edit', $prodi) }}">
                                <i class="ri-edit-line text-[18px]"></i>
                            </a>

                            <form action="{{ route('study-program.destroy', $prodi) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="btn-confirm-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                    title="Hapus" type="submit"
                                    data-confirm-message="Hapus Data Program Studi ini?">
                                    <i class="ri-delete-bin-line text-[18px]"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-book-open-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data program studi</span>
                                <span class="text-[12px] text-slate-500">Data program studi akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection