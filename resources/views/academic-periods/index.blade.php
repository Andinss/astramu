@extends('layouts.layout')
@section('content')
    <x-page-header title="Periode Akademik"
        description="Kelola data periode akademik untuk sistem AstraMU."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Periode Akademik']]">
        <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
            href="{{ route('academic-period.create') }}">
            <i class="ri-add-line text-[19px] text-[#facc15] font-bold"></i>
            <span>Tambah Periode</span>
        </a>
    </x-page-header>

    <!-- 4 Kartu Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Periode -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Periode</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalPeriods ?? 0 }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-bookmark-3-line text-[14px]"></i>Sepanjang waktu
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-calendar-2-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Periode Aktif -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Periode Aktif</span>
                <span class="text-2xl font-bold text-emerald-800 tracking-tight">{{ $activePeriods ?? 0 }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-checkbox-circle-line text-[14px]"></i>Sedang berjalan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-play-circle-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Periode Nonaktif -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Periode Nonaktif</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $inactivePeriods ?? 0 }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-pause-circle-line text-[14px]"></i>Sudah selesai
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-calendar-close-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Tahun Akademik Terkini -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Tahun Akademik</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $currentYear ?? date('Y') }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-time-line text-[14px]"></i>Tahun berjalan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-calendar-line text-[24px]"></i>
            </div>
        </div>
    </div>

    <table data-table data-search-placeholder="Cari nama periode atau tahun akademik..."
        data-label="data periode akademik" data-total-label="Periode" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">NAMA PERIODE</th>
                <th class="py-3.5 px-5">TAHUN AKADEMIK</th>
                <th class="py-3.5 px-5">SEMESTER</th>
                <th class="py-3.5 px-5">TANGGAL MULAI</th>
                <th class="py-3.5 px-5">TANGGAL SELESAI</th>
                <th class="py-3.5 px-5 text-center">STATUS</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($academicPeriods as $academicPeriod)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <!-- Nama Periode -->
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $academicPeriod->name }}</span>
                        </div>
                    </td>

                    <!-- Tahun Akademik -->
                            <td class="py-3.5 px-5 whitespace-nowrap">
                                <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">
                                    {{ $academicPeriod->academic_year }}
                                </span>
                            </td>

                    <!-- Semester -->
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">
                            {{ $academicPeriod->semester_type === 'odd' ? 'Ganjil' : 'Genap' }}
                        </span>
                    </td>

                    <!-- Tanggal Mulai -->
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $academicPeriod->start_date?->format('d M Y') ?? '-' }}
                    </td>

                    <!-- Tanggal Selesai -->
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $academicPeriod->end_date?->format('d M Y') ?? '-' }}
                    </td>

                    <!-- Status -->
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        @if ($academicPeriod->is_active)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                Nonaktif
                            </span>
                        @endif
                    </td>

                    <!-- Aksi -->
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <!-- Lihat Detail -->
                            <a href="{{ route('academic-period.show', $academicPeriod) }}"
                                class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Lihat Detail">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>

                            <!-- Ubah -->
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Ubah Periode" href="{{ route('academic-period.edit', $academicPeriod) }}">
                                <i class="ri-edit-line text-[18px]"></i>
                            </a>

                            <!-- Hapus -->
                            <button
                                class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Hapus" type="button"
                                data-url="{{ route('academic-period.destroy', $academicPeriod) }}"
                                data-confirm-message="Hapus periode akademik ini beserta seluruh data nya?">
                                <i class="ri-delete-bin-line text-[18px]"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-calendar-2-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data periode akademik</span>
                                <span class="text-[12px] text-slate-500">Data periode akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection