@extends('layouts.layout')
@section('content')

    <x-page-header
        title="Dashboard"
        description="Ringkasan informasi dan aktivitas pengelolaan aset, sarana dan prasarana Ma’soem University."
    
    />
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Peminjaman -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Peminjaman</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">142</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-line-chart-line text-[14px]"></i>+12% bulan ini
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
                <span class="text-2xl font-bold text-amber-800 tracking-tight">18</span>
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
                <span class="text-2xl font-bold text-slate-900 tracking-tight">89</span>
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
                <span class="text-2xl font-bold text-slate-900 tracking-tight">35</span>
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


    @php
        $months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $monthsShort = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

       $monthlyStats = [
            2024 => [
                'Januari' => [28, 18], 'Februari' => [30, 20], 'Maret' => [33, 23],
                'April' => [35, 26], 'Mei' => [34, 25], 'Juni' => [26, 17],
                'Juli' => [22, 13], 'Agustus' => [38, 29], 'September' => [36, 27],
                'Oktober' => [39, 30], 'November' => [35, 26], 'Desember' => [27, 18],
            ],
            2025 => [
                'Januari' => [31, 20], 'Februari' => [33, 22], 'Maret' => [36, 25],
                'April' => [38, 28], 'Mei' => [37, 27], 'Juni' => [28, 19],
                'Juli' => [24, 15], 'Agustus' => [41, 32], 'September' => [39, 30],
                'Oktober' => [42, 33], 'November' => [38, 29], 'Desember' => [30, 20],
            ],
            2026 => [
                'Januari' => [34, 22], 'Februari' => [36, 25], 'Maret' => [39, 27],
                'April' => [41, 30], 'Mei' => [40, 29], 'Juni' => [31, 21],
                'Juli' => [26, 16], 'Agustus' => [44, 34], 'September' => [42, 32],
                'Oktober' => [46, 36], 'November' => [41, 31], 'Desember' => [33, 22],
            ],
        ];

        $roomUsageChart = [
            'months' => $months,
            'monthsShort' => $monthsShort,
            'stats' => $monthlyStats,
            'years' => array_keys($monthlyStats),
            'defaultYear' => max(array_keys($monthlyStats)),
            'seriesNames' => ['Ruang Kuliah / Kelas', 'Lab & Ruang Khusus'],
            'colors' => ['#1d4ed8', '#f59e0b'],
        ];
    @endphp

    <!-- C. Bagian Analitik & Diagram -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-6">

        <!-- Diagram Utama: Batang Statistik Bulanan -->
        <div class="lg:col-span-12 bg-white border border-slate-200 rounded-xl p-6 flex flex-col justify-between">
            <div>
                <div
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-4 border-b border-slate-200 gap-3">
                    <div>
                        <h2 class="text-[16px] text-slate-900 font-bold">Statistik Peminjaman Ruangan &amp; Fasilitas</h2>
                        <p id="chart-subtitle" class="text-[13px] text-slate-500 mt-0.5">Perbandingan frekuensi penggunaan
                            ruang kelas, auditorium, dan lab</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <!-- Filter Tahun -->
                        <div class="relative shrink-0">
                            <select id="filter-year" aria-label="Filter tahun"
                                class="appearance-none h-9 w-[92px] pl-3 pr-9 rounded-lg border border-slate-200 bg-white text-[13px] font-medium text-slate-700 hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition-colors cursor-pointer">
                                @foreach ($roomUsageChart['years'] as $year)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
                            <i
                                class="ri-arrow-down-s-line text-slate-400 text-[18px] absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>

                        <!-- Filter Bulan -->
                        <div class="relative shrink-0">
                            <select id="filter-month" aria-label="Filter bulan"
                                class="appearance-none h-9 w-[168px] pl-3 pr-9 rounded-lg border border-slate-200 bg-white text-[13px] font-medium text-slate-700 hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-600/20 focus:border-blue-600 transition-colors cursor-pointer">
                                <option value="all">Semua Bulan</option>
                                @foreach ($months as $month)
                                    <option value="{{ $month }}">{{ $month }}</option>
                                @endforeach
                            </select>
                            <i
                                class="ri-arrow-down-s-line text-slate-400 text-[18px] absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>

                        <div class="hidden sm:flex items-center gap-5 pl-2 text-xs font-medium">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded bg-blue-700 inline-block"></span>
                                <span class="text-[13px] text-slate-900">Ruang Kuliah / Kelas</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3 h-3 rounded bg-amber-500 inline-block"></span>
                                <span class="text-[13px] text-slate-900">Lab &amp; Ruang Khusus</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="chart-room-usage" class="w-full mt-6 min-h-[224px]"></div>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-2">
                    <i class="ri-line-chart-line text-[18px] text-emerald-600"></i>
                    <span class="text-[13px] text-slate-500 font-medium">Puncak Utilisasi Ruangan tercatat pada
                        <strong id="chart-peak" class="text-slate-900">-</strong></span>
                </div>
                <a class="text-[13px] text-blue-700 hover:underline font-semibold flex items-center gap-0.5"
                    href="#">
                    Lihat Kalender Selengkapnya <i class="ri-arrow-right-s-line text-[16px]"></i>
                </a>
            </div>
        </div>


    </div>

    <!-- D. Bagian Dua Card Informasi Operasional (Bawah) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

        <!-- Card Operasional 1: Tabel Peminjaman Terkini Hari Ini -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                    <div class="flex items-center gap-2">
                        <i class="ri-calendar-check-line text-[20px] text-blue-700"></i>
                        <h2 class="text-[16px] text-slate-900 font-bold">Jadwal Peminjaman Hari Ini</h2>
                    </div>
                    <span
                        class="text-[11px] bg-slate-100 text-slate-700 px-2.5 py-0.5 rounded-lg font-semibold uppercase">24
                        Okt 2024</span>
                </div>

                <div class="overflow-x-auto mt-3">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[12px] text-slate-500">
                                <th class="py-2.5 px-3 font-semibold rounded-l-lg">Ruangan &amp; Gedung</th>
                                <th class="py-2.5 px-3 font-semibold">Peminjam / Unit</th>
                                <th class="py-2.5 px-3 font-semibold">Waktu</th>
                                <th class="py-2.5 px-3 font-semibold text-right rounded-r-lg">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-[13px]">
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-3 px-3">
                                    <div class="font-semibold text-slate-900">Smart Classroom 201</div>
                                    <div class="text-[11px] text-slate-500">Gedung Rektorat Lt. 2</div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="text-slate-900 font-medium">BEM FEB</div>
                                    <div class="text-[11px] text-slate-500">Rapat Kerja Wilayah</div>
                                </td>
                                <td class="py-3 px-3 text-slate-900 whitespace-nowrap">08:30 - 11:30</td>
                                <td class="py-3 px-3 text-right">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">Disetujui</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-3 px-3">
                                    <div class="font-semibold text-slate-900">Auditorium Al-Ma'soem</div>
                                    <div class="text-[11px] text-slate-500">Gedung Utama Lt. 1</div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="text-slate-900 font-medium">Prodi Informatika</div>
                                    <div class="text-[11px] text-slate-500">Kuliah Tamu Industri</div>
                                </td>
                                <td class="py-3 px-3 text-slate-900 whitespace-nowrap">13:00 - 16:00</td>
                                <td class="py-3 px-3 text-right">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">Disetujui</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-3 px-3">
                                    <div class="font-semibold text-slate-900">Lab Komputer Jaringan</div>
                                    <div class="text-[11px] text-slate-500">Gedung F Lt. 3</div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="text-slate-900 font-medium">Hima Mesin &amp; Komputer</div>
                                    <div class="text-[11px] text-slate-500">Workshop Simulasi CAD</div>
                                </td>
                                <td class="py-3 px-3 text-slate-900 whitespace-nowrap">14:00 - 17:00</td>
                                <td class="py-3 px-3 text-right">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">Menunggu</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-200 flex items-center justify-between">
                <span class="text-[13px] text-slate-500">Menampilkan 3 dari 12 jadwal hari ini</span>
                <a class="text-[13px] text-blue-700 hover:underline font-semibold flex items-center gap-1" href="#">
                    Lihat Semua Peminjaman <i class="ri-arrow-right-line text-[18px]"></i>
                </a>
            </div>
        </div>

        <!-- Card Operasional 2: Keluhan & Perbaikan Sarpras Terbaru -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                    <div class="flex items-center gap-2">
                        <i class="ri-tools-line text-[20px] text-amber-600"></i>
                        <h2 class="text-[16px] text-slate-900 font-bold">Pengaduan Sarpras Terbaru</h2>
                    </div>
                    <span
                        class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">5
                        TIKET AKTIF</span>
                </div>

                <div class="flex flex-col divide-y divide-slate-100 mt-1">
                    <!-- Item 1 -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
                                <i class="ri-temp-cold-line text-[18px]"></i>
                            </div>
                            <div>
                                <h3 class="text-[14px] text-slate-900 font-semibold">AC R. Sidang 204 Kurang Dingin</h3>
                                <p class="text-[13px] text-slate-500">Gedung Rektorat Lt. 2 • Pelapor: Bagian Administrasi
                                    Rektorat</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[11px] text-slate-500">ID: #TKT-0842</span>
                                    <span class="text-slate-300">•</span>
                                    <span class="text-[11px] text-slate-500">10 menit yang lalu</span>
                                </div>
                            </div>
                        </div>
                        <span
                            class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold whitespace-nowrap bg-amber-50 text-amber-700 border border-amber-200">Teknisi
                            Ditugaskan</span>
                    </div>

                    <!-- Item 2 -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0 mt-0.5">
                                <i class="ri-video-line text-[18px]"></i>
                            </div>
                            <div>
                                <h3 class="text-[14px] text-slate-900 font-semibold">Penggantian Bohlam Proyektor Lab
                                    Jaringan</h3>
                                <p class="text-[13px] text-slate-500">Gedung F Lt. 3 • Pelapor: Laboran TI</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[11px] text-slate-500">ID: #TKT-0839</span>
                                    <span class="text-slate-300">•</span>
                                    <span class="text-[11px] text-slate-500">2 jam yang lalu</span>
                                </div>
                            </div>
                        </div>
                        <span
                            class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold whitespace-nowrap bg-slate-100 text-slate-600 border border-slate-200">Menunggu
                            Suku Cadang</span>
                    </div>

                    <!-- Item 3 -->
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5">
                                <i class="ri-door-line text-[18px]"></i>
                            </div>
                            <div>
                                <h3 class="text-[14px] text-slate-900 font-semibold">Engsel Pintu Aula Utama Longgar</h3>
                                <p class="text-[13px] text-slate-500">Gedung Serbaguna • Pelapor: Staf Sarpras</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[11px] text-slate-500">ID: #TKT-0831</span>
                                    <span class="text-slate-300">•</span>
                                    <span class="text-[11px] text-slate-500">Kemarin, 16:45 WIB</span>
                                </div>
                            </div>
                        </div>
                        <span
                            class="px-2.5 py-0.5 rounded-lg text-[11px] font-semibold whitespace-nowrap bg-teal-50 text-teal-700 border border-teal-200">Selesai
                            Dikerjakan</span>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-200 flex items-center justify-between">
                <button
                    class="h-8 px-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center gap-1.5 transition-colors"
                    type="button">
                    <i class="ri-add-line text-[16px]"></i>
                    <span>Buat Tiket Perbaikan</span>
                </button>
                <a class="text-[13px] text-blue-700 hover:underline font-semibold flex items-center gap-1" href="#">
                    Semua Pengaduan <i class="ri-arrow-right-line text-[18px]"></i>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        /*
         * Statistik Peminjaman Ruangan & Fasilitas per bulan.
         *
         * Data dikirim dari Blade sebagai JSON agar aman dari masalah
         * escaping ketika nanti diganti dengan nilai dari database.
         */
        window.__roomUsageChart = {!! json_encode($roomUsageChart, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
    </script>

    <script type="module">
        // resources/js/app.js dimuat sebagai <script type="module"> yang bersifat
        // deferred, jadi ApexCharts baru tersedia setelah DOMContentLoaded.
        document.addEventListener('DOMContentLoaded', function () {
            const data = window.__roomUsageChart;
            const el = document.getElementById('chart-room-usage');
            const yearSelect = document.getElementById('filter-year');
            const monthSelect = document.getElementById('filter-month');
            const peakEl = document.getElementById('chart-peak');
            const subtitleEl = document.getElementById('chart-subtitle');

            if (!el || typeof ApexCharts === 'undefined' || !data) {
                return;
            }

            /*
             * Bentuk data chart berdasarkan filter aktif.
             *
             * - Bulan = "Semua Bulan"  -> sumbu X 12 bulan, data 1 tahun terpilih.
             * - Bulan = bulan tertentu -> sumbu X per tahun, data bulan tersebut
             *   dibandingkan antar tahun yang tersedia.
             */
            function buildDataset() {
                const year = yearSelect.value;
                const month = monthSelect.value;

                if (month === 'all') {
                    const rows = data.stats[year] || {};
                    return {
                        categories: data.monthsShort,
                        kelas: data.months.map((m) => (rows[m] ? rows[m][0] : 0)),
                        lab: data.months.map((m) => (rows[m] ? rows[m][1] : 0)),
                        subtitle: 'Perbandingan frekuensi penggunaan ruang kelas, auditorium, dan lab '
                            + 'per bulan — ' + year,
                        peakPrefix: 'bulan ',
                    };
                }

                return {
                    categories: data.years.map(String),
                    kelas: data.years.map((y) => (data.stats[y] && data.stats[y][month] ? data.stats[y][month][0] : 0)),
                    lab: data.years.map((y) => (data.stats[y] && data.stats[y][month] ? data.stats[y][month][1] : 0)),
                    subtitle: 'Perbandingan jumlah peminjaman pada bulan ' + month + ' antar tahun',
                    peakPrefix: 'tahun ',
                };
            }

            function updatePeakNote(dataset) {
                if (!peakEl) {
                    return;
                }

                const totals = dataset.categories.map((_, i) => dataset.kelas[i] + dataset.lab[i]);
                const max = Math.max(...totals);

                if (!Number.isFinite(max) || max === 0) {
                    peakEl.textContent = 'belum ada data';
                    return;
                }

                const label = dataset.categories[totals.indexOf(max)];
                peakEl.textContent = dataset.peakPrefix + label + ' (' + max + ' sesi terdaftar)';
            }

            const chart = new ApexCharts(el, {
                chart: {
                    type: 'bar',
                    height: 224,
                    fontFamily: 'Montserrat, ui-sans-serif, system-ui, sans-serif',
                    toolbar: {
                        show: false,
                    },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 600,
                    },
                },
                series: [],
                colors: data.colors,
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '38%',
                        borderRadius: 2,
                        borderRadiusApplication: 'end',
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    show: false,
                },
                // Legenda dibuat manual di header card agar konsisten dengan
                // gaya tipografi halaman.
                legend: {
                    show: false,
                },
                xaxis: {
                    categories: [],
                    axisBorder: {
                        color: '#cbd5e1',
                    },
                    axisTicks: {
                        show: false,
                    },
                    labels: {
                        style: {
                            colors: '#334155',
                            fontSize: '12px',
                            fontWeight: 600,
                        },
                        // Tekankan kategori dengan peminjaman tertinggi.
                        formatter: function (value, _timestamp, opts) {
                            const totals = opts.w.globals.seriesTotals;
                            const peak = Math.max(...totals);
                            const isPeak = totals[opts.dataPointIndex] === peak && peak > 0;

                            return isPeak ? '<span style="color:#1d4ed8">' + value + '</span>' : value;
                        },
                    },
                    tooltip: {
                        enabled: false,
                    },
                },
                yaxis: {
                    min: 0,
                    tickAmount: 4,
                    labels: {
                        style: {
                            colors: '#64748b',
                            fontSize: '11px',
                        },
                    },
                },
                grid: {
                    borderColor: '#e2e8f0',
                    strokeDashArray: 3,
                    xaxis: {
                        lines: {
                            show: false,
                        },
                    },
                    yaxis: {
                        lines: {
                            show: true,
                        },
                    },
                    padding: {
                        left: 4,
                        right: 8,
                    },
                },
                tooltip: {
                    theme: 'light',
                    y: {
                        formatter: function (value) {
                            return value + ' sesi';
                        },
                    },
                },
            });

            function refresh() {
                const dataset = buildDataset();

                if (subtitleEl) {
                    subtitleEl.textContent = dataset.subtitle;
                }

                updatePeakNote(dataset);

                chart.updateOptions({
                    xaxis: { categories: dataset.categories },
                    // Biarkan ApexCharts menghitung max sendiri supaya ikut
                    // menyesuaikan saat pindah tahun / bulan.
                    yaxis: { max: undefined },
                });

                chart.updateSeries(
                    [
                        { name: data.seriesNames[0], data: dataset.kelas },
                        { name: data.seriesNames[1], data: dataset.lab },
                    ],
                    false
                );
            }

            chart.render().then(() => {
                if (yearSelect) {
                    yearSelect.value = String(data.defaultYear);
                    yearSelect.addEventListener('change', refresh);
                }

                if (monthSelect) {
                    monthSelect.addEventListener('change', refresh);
                }

                refresh();
            });
        });
    </script>
@endpush
