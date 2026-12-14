@extends('layouts.layout')

@section('content')
    @php
        $hasCharts = ! empty($charts['booking']) || ! empty($charts['requests']);
        $currentUser = auth()->user();
        $hour = (int) now()->format('G');
        $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    @endphp

    <x-page-header title="Dashboard"
        description="Ringkasan aktivitas aset, sarana, dan prasarana Ma’soem University.">
        <div class="flex flex-wrap items-center justify-end gap-2">
            @if ($hasCharts)
                <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <label for="dashboard-year" class="text-[12px] font-semibold text-slate-500">Tahun grafik</label>
                    <div class="relative">
                        <select id="dashboard-year" name="year" onchange="this.form.submit()"
                            class="h-10 appearance-none rounded-lg border border-slate-200 bg-white pl-3 pr-9 text-[13px] font-medium text-slate-700 transition-colors hover:border-slate-300 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20">
                            @foreach ($years as $option)
                                <option value="{{ $option }}" @selected($option === $year)>{{ $option }}</option>
                            @endforeach
                        </select>
                        <i class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-400"></i>
                    </div>
                    <noscript>
                        <button type="submit"
                            class="h-10 rounded-lg bg-blue-600 px-3 text-[13px] font-semibold text-white">Terapkan</button>
                    </noscript>
                </form>
            @endif

            @if (! empty($canExport))
                <button type="button" data-modal-open="modal-export-dashboard"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-all hover:bg-slate-50">
                    <i class="ri-download-2-line text-[18px]"></i>
                    <span>Export Rekap</span>
                </button>
            @endif
        </div>
    </x-page-header>

    <div class="mb-6 flex items-center gap-3 rounded-xl  bg-blue-600 p-5">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl   bg-white text-blue-600">
            <i class="ri-user-smile-line text-[22px]"></i>
        </div>
        <div class="min-w-0">
            <p class="text-[15px] font-bold text-white">{{ $greeting }}, {{ $currentUser?->name ?? 'Pengguna' }}</p>
            <p class="mt-0.5 text-[12px] text-white">

                @if ($currentUser?->unit?->name)
                     {{ $currentUser?->unit?->name }}
                @endif
                 {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>
    </div>

    @include('dashboard.partials.charts')

    <div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        @include('dashboard.partials.latest-bookings')
        @include('dashboard.partials.latest-complaints')
    </div>

    <div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        @include('dashboard.partials.latest-item-requests')
        @include('dashboard.partials.latest-supply-requests')
    </div>

    <div class="mt-6">
        @include('dashboard.partials.quick-actions')
    </div>

    @if (! empty($canExport))
        <x-export-modal id="modal-export-dashboard"
            exportAction="{{ route('dashboard.export') }}"
            printAction="{{ route('dashboard.print') }}">
            <x-slot:exportFilters>
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-[12px] text-slate-500">
                    Rekap berisi jumlah data per modul. Kosongkan tanggal untuk menghitung semua data.
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="export-tanggal-awal-dashboard" class="text-xs font-semibold text-slate-600">Tanggal Awal</label>
                        <div class="relative">
                            <input id="export-tanggal-awal-dashboard" name="tanggal_awal" type="text" data-datepicker
                                autocomplete="off" placeholder="YYYY-MM-DD"
                                class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all">
                            <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="export-tanggal-akhir-dashboard" class="text-xs font-semibold text-slate-600">Tanggal Akhir</label>
                        <div class="relative">
                            <input id="export-tanggal-akhir-dashboard" name="tanggal_akhir" type="text" data-datepicker
                                autocomplete="off" placeholder="YYYY-MM-DD"
                                class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all">
                            <i class="ri-calendar-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                        </div>
                    </div>
                </div>
            </x-slot:exportFilters>
        </x-export-modal>
    @endif
@endsection

@push('scripts')
    <script>
        window.__dashboardCharts = {!! json_encode($charts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    </script>

    <script type="module">
        document.addEventListener('DOMContentLoaded', function () {
            const data = window.__dashboardCharts || {};
            const monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

            if (typeof window.ApexCharts === 'undefined') {
                return;
            }

            const baseOptions = {
                chart: {
                    fontFamily: 'Montserrat, ui-sans-serif, system-ui, sans-serif',
                    toolbar: { show: false },
                    animations: { enabled: true, easing: 'easeinout', speed: 600 },
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2 },
                grid: {
                    borderColor: '#e2e8f0',
                    strokeDashArray: 3,
                    padding: { left: 6, right: 8 },
                },
                legend: {
                    position: 'bottom',
                    horizontalAlign: 'left',
                    fontSize: '12px',
                    fontWeight: 600,
                    labels: { colors: '#475569' },
                    markers: { size: 6 },
                    itemMargin: { horizontal: 8, vertical: 4 },
                },
                xaxis: {
                    categories: monthLabels,
                    axisBorder: { color: '#cbd5e1' },
                    axisTicks: { show: false },
                    labels: {
                        style: { colors: '#64748b', fontSize: '11px', fontWeight: 600 },
                    },
                    tooltip: { enabled: false },
                },
                yaxis: {
                    min: 0,
                    tickAmount: 4,
                    labels: { style: { colors: '#64748b', fontSize: '11px' } },
                },
            };

            if (data.booking) {
                const el = document.getElementById('chart-booking');

                if (el) {
                    new window.ApexCharts(el, {
                        ...baseOptions,
                        chart: { ...baseOptions.chart, type: 'bar', height: 260 },
                        series: [
                            { name: 'Ruang Kelas', data: data.booking.kelas },
                            { name: 'Lab & Ruang Khusus', data: data.booking.lab },
                            { name: 'Ruang Lainnya', data: data.booking.lainnya },
                        ],
                        colors: ['#1d4ed8', '#f59e0b', '#94a3b8'],
                        plotOptions: {
                            bar: {
                                columnWidth: '55%',
                                borderRadius: 3,
                                borderRadiusApplication: 'end',
                            },
                        },
                        stroke: { show: false },
                        tooltip: {
                            theme: 'light',
                            y: { formatter: (value) => value + ' sesi' },
                        },
                    }).render();
                }
            }

            if (data.requests) {
                const el = document.getElementById('chart-requests');

                if (el) {
                    const requestSeries = [];
                    const requestColors = [];

                    if (data.requests.has_item !== false) {
                        requestSeries.push({ name: 'Pengajuan Barang', data: data.requests.item });
                        requestColors.push('#d97706');
                    }

                    if (data.requests.has_supply !== false) {
                        requestSeries.push({ name: 'Permintaan Persediaan', data: data.requests.supply });
                        requestColors.push('#fbbf24');
                    }

                    new window.ApexCharts(el, {
                        ...baseOptions,
                        chart: { ...baseOptions.chart, type: 'area', height: 260 },
                        series: requestSeries,
                        colors: requestColors,
                        fill: {
                            type: 'gradient',
                            gradient: { shadeIntensity: 1, opacityFrom: 0.35, opacityTo: 0.05, stops: [0, 90, 100] },
                        },
                        stroke: { curve: 'smooth', width: 2.5 },
                        tooltip: {
                            theme: 'light',
                            y: { formatter: (value) => value + ' permintaan' },
                        },
                    }).render();
                }
            }
        });
    </script>
@endpush
