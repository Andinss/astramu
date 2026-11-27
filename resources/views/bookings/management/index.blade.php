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


        @include('components.booking.management.card-summry')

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

    @include('components.booking.management.table')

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
