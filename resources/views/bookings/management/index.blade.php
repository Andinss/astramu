@extends('layouts.layout')
@section('content')
    <x-page-header title="Peminjaman"
        description="Kelola peminjaman ruangan, gedung, dan fasilitas sarana dan prasarana Ma’soem University."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Peminjaman', 'url']]">
        @if (auth()->user()?->hasPermission('bookings.export'))
        <button type="button" data-modal-open="modal-export-booking"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                    <i class="ri-download-2-line text-[18px]"></i>
                    <span>Export</span>
                </button>
        @endif
    </x-page-header>

    <!-- Table Card Container -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Peminjaman -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Peminjaman</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $stats['total'] }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-line-chart-line text-[14px]"></i>Semua pengajuan
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-bookmark-3-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Menunggu Persetujuan -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Menunggu Persetujuan</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $stats['pending'] }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-time-line text-[14px]"></i>Perlu review
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-hourglass-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Disetujui / Aktif -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Disetujui / Aktif</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $stats['approved'] }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-check-double-line text-[14px]"></i>Jadwal berjalan
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-calendar-check-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Selesai / Arsip -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Selesai / Arsip</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $stats['completed'] }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-archive-line text-[14px]"></i>Telah dikembalikan
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-archive-2-line text-[24px]"></i>
            </div>
        </div>
    </div>


    <!-- Kalender Jadwal Kuliah -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm mb-6">
        <div class="flex flex-col gap-3 px-5 py-4 border-b border-slate-100 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col">
                <span class="text-sm font-semibold text-slate-900">Kalender Jadwal Kuliah</span>
                <span class="text-xs text-slate-500" id="calendar-summary">
                    <span data-summary="period">{{ $academicPeriod?->name ?? 'Belum ada tahun ajaran' }}</span>
                    <span data-summary="active"
                        class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 ms-1"
                        @if (!($academicPeriod && $activePeriod && $academicPeriod->id === $activePeriod->id)) hidden @endif>Aktif</span>
                    <span data-summary="prodi-line" @if (!$prodiFilter) hidden @endif>&middot; Program Studi
                        <span data-summary="prodi">{{ $prodiFilter?->name }}</span></span>
                    <span data-summary="count">&middot; {{ $schedules->count() }} jadwal</span>
                </span>
            </div>

            <!-- Filter kalender: tanpa reload, dibaca langsung oleh
                 schedule-calendar.js (kalender di-refetch via axios). -->
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2">
                    <label for="period" class="text-xs font-medium text-slate-500 shrink-0">Tahun Ajaran</label>
                    <div class="relative">
                        <select id="period" name="period" data-slim data-calendar-filter="period"
                            class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            @forelse ($academicPeriods as $periodOption)
                                <option value="{{ $periodOption->id }}" data-label="{{ $periodOption->name }}"
                                    data-active="{{ $periodOption->is_active ? 1 : 0 }}"
                                    @selected($academicPeriod?->id === $periodOption->id)>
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
                    <label for="prodi" class="text-xs font-medium text-slate-500 shrink-0">Program Studi</label>
                    <div class="relative">
                        <select id="prodi" name="prodi" data-slim data-calendar-filter="prodi"
                            class="h-10 pl-3.5 pr-9 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                            <option value="" @selected(!$prodiFilter)>Semua Program Studi</option>
                            @foreach ($studyPrograms as $prodiOption)
                                <option value="{{ $prodiOption->code }}" data-label="{{ $prodiOption->name }}"
                                    @selected($prodiFilter?->code === $prodiOption->code)>
                                    {{ $prodiOption->name }}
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
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V4a10 10 0 00-10 10h2z"></path>
                    </svg>
                    Memuat jadwal…
                </span>
            </div>

            <div id="booking-calendar" data-url="{{ route('schedule.list') }}" data-period="{{ $academicPeriod?->id }}"
                data-prodi="{{ $prodiFilter?->code }}" data-slot-min="{{ $slotMinTime }}"
                data-slot-max="{{ $slotMaxTime }}"></div>
        </div>
    </div>

    <table data-table data-search-placeholder="Cari kode peminjaman, nama peminjam, nama unit ..." data-label="data-peminjaman"
        data-total-label="Peminjaman" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr
                class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE</th>
                <th class="py-3.5 px-5">PEMINJAM</th>
                <th class="py-3.5 px-5">UNIT</th>
                <th class="py-3.5 px-5">FASILITAS</th>
                <th class="py-3.5 px-5">TANGGAL</th>
                <th class="py-3.5 px-5">WAKTU</th>
                <th class="py-3.5 px-5 text-center">STATUS</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($bookings as $booking)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#{{ $booking->booking_code }}</span>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $booking->user?->name ?? '-' }}</span>
                            <span class="text-xs text-slate-500 font-normal">{{ $booking->activity_name }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">{{ $booking->unit?->name ?? '-' }}</span>
                    </td>
                    <td class="py-3.5 px-5">
                        @php
                            $roomNames = $booking->rooms->pluck('room.name')->filter();
                            $itemNames = $booking->items->pluck('inventory.name')->filter();
                        @endphp
                        <div class="flex flex-col">
                            <span class="font-medium text-slate-800 leading-snug">
                                @if ($roomNames->isNotEmpty())
                                    {{ $roomNames->take(2)->implode(', ') }}{{ $roomNames->count() > 2 ? ' +' . ($roomNames->count() - 2) : '' }}
                                @endif
                            </span>
                            <span class="text-xs text-slate-500 font-normal">
                                @if ($itemNames->isNotEmpty())
                                    + {{ $itemNames->take(2)->implode(', ') }}{{ $itemNames->count() > 2 ? ' +' . ($itemNames->count() - 2) : '' }}
                                @elseif ($roomNames->isEmpty())
                                    -
                                @endif
                            </span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $booking->datesLabel() }}
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                        {{ substr((string) $booking->start_time, 0, 5) }} - {{ substr((string) $booking->end_time, 0, 5) }}
                    </td>
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $booking->statusBadgeStyle() }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current mr-1.5 opacity-70"></span>{{ $booking->statusLabel() }}
                        </span>
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <a href="{{ route('booking.show', $booking) }}"
                                class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                title="Lihat Detail">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>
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
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada pengajuan peminjaman</span>
                                <span class="text-[12px] text-slate-500">Pengajuan dari pengguna akan muncul di sini.</span>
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

    @if (auth()->user()?->hasPermission('bookings.export'))
    <x-export-modal id="modal-export-booking" exportAction="{{ route('booking.export') }}" printAction="{{ route('booking.print') }}">
            <x-slot:exportFilters>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Status</label>
                    <select name="status"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Status</option>
                        <option value="pending">Menunggu</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                        <option value="cancelled">Dibatalkan</option>
                        <option value="completed">Selesai</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Unit</label>
                    <select name="unit"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Unit</option>
                        @foreach (\App\Models\Unit::orderBy('name')->pluck('name') as $unitOption)
                            <option value="{{ $unitOption }}">{{ $unitOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Fasilitas</label>
                    <select name="fasilitas"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Fasilitas</option>
                        @foreach (\App\Models\Room::orderBy('code')->get() as $roomOption)
                            <option value="{{ $roomOption->code }}">{{ $roomOption->code }} — {{ $roomOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1.5">
                        <label for="export-tanggal-awal-booking" class="text-xs font-semibold text-slate-600">Tanggal Awal</label>
                        <input id="export-tanggal-awal-booking" name="tanggal_awal" type="date"
                            class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="export-tanggal-akhir-booking" class="text-xs font-semibold text-slate-600">Tanggal Akhir</label>
                        <input id="export-tanggal-akhir-booking" name="tanggal_akhir" type="date"
                            class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
                    </div>
                </div>
            </x-slot:exportFilters>
        </x-export-modal>
    @endif
@endsection
