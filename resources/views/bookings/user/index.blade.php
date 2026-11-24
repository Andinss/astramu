@extends('layouts.layout')
@section('content')
    <x-page-header title="Peminjaman Saya"
        description="Ajukan dan pantau peminjaman ruangan, gedung, serta barang untuk kegiatan Anda."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Peminjaman Saya']]">
        <a href="{{ route('my-booking.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]">
            <i class="ri-add-line text-[18px]"></i>
            <span>Tambah Peminjaman</span>
        </a>
    </x-page-header>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Total -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Peminjaman</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $stats['total'] }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-bookmark-3-line text-[14px]"></i>Semua pengajuan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-bookmark-3-line text-[24px]"></i>
            </div>
        </div>

        <!-- Menunggu -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Menunggu Persetujuan</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $stats['pending'] }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-time-line text-[14px]"></i>Perlu review
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-hourglass-line text-[24px]"></i>
            </div>
        </div>

        <!-- Disetujui -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Disetujui</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $stats['approved'] }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-check-double-line text-[14px]"></i>Berjalan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-calendar-check-line text-[24px]"></i>
            </div>
        </div>

        <!-- Selesai -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Selesai</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $stats['completed'] }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-archive-line text-[14px]"></i>Telah dikembalikan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-archive-2-line text-[24px]"></i>
            </div>
        </div>
    </div>

    <!-- Kalender Peminjaman Saya -->
    <div class="bg-white rounded-xl border border-slate-100 shadow-sm mb-6">
        <div class="flex flex-col gap-3 px-5 py-4 border-b border-slate-100 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-2">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-sm font-semibold text-slate-900">Kalender Peminjaman Saya</span>

                    <!-- Dua mode kalender yang terpisah -->
                    <div data-calendar-mode-switch
                        class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-0.5">
                        <button type="button" data-calendar-mode="jadwal"
                            class="h-8 px-3 rounded-lg text-[12px] font-semibold bg-white text-blue-700 shadow-sm transition-colors">Jadwal</button>
                        <button type="button" data-calendar-mode="peminjaman"
                            class="h-8 px-3 rounded-lg text-[12px] font-medium text-slate-500 hover:text-slate-700 transition-colors">Peminjaman</button>
                    </div>
                </div>

                <span class="text-xs text-slate-500" id="calendar-summary">
                    <span data-summary="mode-text">Jadwal mata kuliah</span>
                    <span data-summary="period-line" @if (!$periodFilter) hidden @endif>&middot;
                        <span data-summary="period">{{ $periodFilter?->name }}</span></span>
                    <span data-summary="prodi-line" @if (!$prodiFilter) hidden @endif>&middot; Program Studi
                        <span data-summary="prodi">{{ $prodiFilter?->name }}</span></span>
                    <span data-summary="unit-line" hidden>&middot; Unit
                        <span data-summary="unit">Semua Unit</span></span>
                    <span data-summary="count">&middot; {{ $schedules->count() }} jadwal</span>
                    <span data-summary="stats">&middot; {{ $stats['approved'] }} disetujui &middot; {{ $stats['pending'] }} menunggu persetujuan
                        &middot; {{ $stats['completed'] }} selesai</span>
                </span>
            </div>

            <!-- Filter kalender: tanpa reload, dibaca langsung oleh
                 schedule-calendar.js (kalender di-refetch via axios)
                 + legend warna -->
            <div class="flex flex-wrap items-center justify-end gap-x-3 gap-y-2 sm:ml-auto">
                <div data-filter-mode="jadwal" class="flex items-center gap-2">
                    <label for="period" class="text-xs font-medium text-slate-500 shrink-0">Tahun Ajaran</label>
                    <div class="relative">
                        <select id="period" name="period" data-slim data-calendar-filter="period"
                            class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            <option value="all" data-label="Semua Tahun Ajaran" @selected(!$periodFilter)>Semua Tahun
                                Ajaran</option>
                            @foreach ($academicPeriods as $periodOption)
                                <option value="{{ $periodOption->id }}" data-label="{{ $periodOption->name }}"
                                    data-active="{{ $periodOption->is_active ? 1 : 0 }}"
                                    @selected($periodFilter?->id === $periodOption->id)>
                                    {{ $periodOption->name }}{{ $periodOption->is_active ? ' (Aktif)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                </div>

                <div data-filter-mode="jadwal" class="flex items-center gap-2">
                    <label for="prodi" class="text-xs font-medium text-slate-500 shrink-0">Program Studi</label>
                    <div class="relative">
                        <select id="prodi" name="prodi" data-slim data-calendar-filter="prodi"
                            class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            <option value="" @selected(!$prodiFilter)>Semua Program Studi</option>
                            @foreach ($studyPrograms as $prodiOption)
                                <option value="{{ $prodiOption->code }}" data-label="{{ $prodiOption->name }}"
                                    @selected($prodiFilter?->code === $prodiOption->code)>
                                    {{ $prodiOption->name }} | {{$prodiOption->semester}}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                </div>

                <!-- Filter khusus mode Peminjaman -->
                <div data-filter-mode="peminjaman" hidden class="flex items-center gap-2">
                    <label for="unit" class="text-xs font-medium text-slate-500 shrink-0">Unit</label>
                    <div class="relative w-[220px] sm:w-[260px]">
                        <select id="unit" name="unit" data-slim data-calendar-filter="unit"
                            class="w-full h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            <option value="" data-label="Semua Unit">Semua Unit</option>
                            @foreach ($units as $unitOption)
                                <option value="{{ $unitOption->id }}" data-label="{{ $unitOption->name }}">
                                    {{ $unitOption->name }}
                                </option>
                            @endforeach
                        </select>
                        <i
                            class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                    </div>
                </div>

               
            </div>
        </div>

        <div class="p-4 relative calendar-scroll-x">
            <div id="calendar-loading" class="hidden absolute inset-x-0 top-6 z-20 flex justify-center pointer-events-none">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-white border border-slate-200 px-3.5 py-1.5 text-xs font-medium text-slate-600 shadow-sm">
                    <svg class="animate-spin h-3.5 w-3.5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V4a10 10 0 00-10 10h2z"></path>
                    </svg>
                    Memuat kalender…
                </span>
            </div>

            <div id="booking-calendar" data-mode="jadwal" data-url="{{ route('my-booking.events') }}"
                data-period="{{ $periodFilter?->id ?? 'all' }}" data-prodi="{{ $prodiFilter?->code }}"
                data-slot-min="{{ $slotMinTime }}" data-slot-max="{{ $slotMaxTime }}"></div>
        </div>
    </div>

    <table data-table data-search-placeholder="Cari kode booking, nama kegiatan, atau unit..."
        data-label="data peminjaman" data-total-label="Peminjaman" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE</th>
                <th class="py-3.5 px-5">KEGIATAN</th>
                <th class="py-3.5 px-5">UNIT</th>
                <th class="py-3.5 px-5">PEMINJAMAN</th>
                <th class="py-3.5 px-5">TANGGAL</th>
                <th class="py-3.5 px-5">WAKTU</th>
                <th class="py-3.5 px-5 text-center">STATUS</th>
                <th class="py-3.5 px-5 text-right w-24">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($bookings as $booking)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <!-- Kode -->
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">
                            #{{ $booking->booking_code }}
                        </span>
                    </td>

                    <!-- Kegiatan -->
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $booking->activity_name }}</span>
                            <span class="text-xs text-slate-500 font-normal">{{ $booking->participants }} peserta</span>
                        </div>
                    </td>

                    <!-- Unit -->
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">
                            {{ $booking->unit?->name ?? '-' }}
                        </span>
                    </td>

                    <!-- Peminjaman: ruangan & barang -->
                    <td class="py-3.5 px-5">
                        @php
                            $roomNames = $booking->rooms->pluck('room.name')->filter();
                            $itemNames = $booking->items->pluck('inventory.name')->filter();
                        @endphp
                        <div class="flex flex-col gap-0.5">
                            <span class="text-xs font-medium text-slate-700 leading-snug">
                                @if ($roomNames->isNotEmpty())
                                    <i class="ri-door-open-line text-slate-400"></i>
                                    {{ $roomNames->take(2)->implode(', ') }}{{ $roomNames->count() > 2 ? ' +' . ($roomNames->count() - 2) . ' lagi' : '' }}
                                @endif
                                @if ($itemNames->isNotEmpty())
                                    <span class="block text-xs font-medium text-slate-700 leading-snug">
                                        <i class="ri-archive-2-line text-slate-400"></i>
                                        {{ $itemNames->take(2)->implode(', ') }}{{ $itemNames->count() > 2 ? ' +' . ($itemNames->count() - 2) . ' lagi' : '' }}
                                    </span>
                                @endif
                                @if ($roomNames->isEmpty() && $itemNames->isEmpty())
                                    <span class="text-slate-400">-</span>
                                @endif
                            </span>
                        </div>
                    </td>

                    <!-- Tanggal -->
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $booking->datesLabel() }}
                    </td>

                    <!-- Waktu -->
                    <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                        {{ substr((string) $booking->start_time, 0, 5) }} - {{ substr((string) $booking->end_time, 0, 5) }}
                    </td>

                    <!-- Status -->
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $booking->statusBadgeStyle() }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current mr-1.5 opacity-70"></span>{{ $booking->statusLabel() }}
                        </span>
                    </td>

                    <!-- Aksi -->
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <!-- Lihat Detail -->
                            <a href="{{ route('my-booking.show', $booking) }}"
                                class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                title="Lihat Detail">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>

                            <!-- Ubah (hanya Pending) -->
                            @if ($booking->status === 'pending')
                                <a href="{{ route('my-booking.edit', $booking) }}"
                                    class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                    title="Ubah Pengajuan">
                                    <i class="ri-edit-line text-[18px]"></i>
                                </a>

                                <!-- Hapus (hanya Pending) -->
                                <form action="{{ route('my-booking.destroy', $booking) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pengajuan #{{ $booking->booking_code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                        title="Hapus">
                                        <i class="ri-delete-bin-line text-[18px]"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-calendar-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data peminjaman</span>
                                <span class="text-[12px] text-slate-500">Data peminjaman akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @push('scripts')
        <script>
            window.__SCHEDULES_INITIAL__ = @json($initialEvents);
        </script>
    @endpush
@endsection
