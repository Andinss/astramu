@php
    $hasBookingChart = ! empty($charts['booking']);
    $hasRequestChart = ! empty($charts['requests']);
    $hasRequestData = $hasRequestChart
        && (array_sum($charts['requests']['item']) + array_sum($charts['requests']['supply'])) > 0;
    $hasBookingData = $hasBookingChart
        && (array_sum($charts['booking']['kelas']) + array_sum($charts['booking']['lab']) + array_sum($charts['booking']['lainnya'])) > 0;
@endphp

@if ($hasBookingChart || $hasRequestChart)
    <div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        @if ($hasBookingChart)
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-2 border-b border-slate-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-[16px] font-bold text-slate-900">Statistik Peminjaman</h2>
                        <p class="mt-0.5 text-[13px] text-slate-500">Frekuensi penggunaan ruangan per bulan |
                            {{ $year }}</p>
                    </div>

                </div>

                @if ($hasBookingData)
                    <div id="chart-booking" class="mt-5 min-h-[260px] w-full"></div>
                @else
                    <div class="mt-5 flex min-h-[260px] flex-col items-center justify-center gap-2 text-center">
                        <i class="ri-bar-chart-2-line text-[34px] text-slate-300"></i>
                        <p class="text-[13px] font-medium text-slate-500">Belum ada peminjaman pada tahun
                            {{ $year }}.</p>
                    </div>
                @endif
            </div>
        @endif

        @if ($hasRequestChart)
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-2 border-b border-slate-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-[16px] font-bold text-slate-900">Statistik Permintaan</h2>
                        <p class="mt-0.5 text-[13px] text-slate-500">Pengajuan barang & permintaan persediaan |
                            {{ $year }}</p>
                    </div>

                </div>

                @if ($hasRequestData)
                    <div id="chart-requests" class="mt-5 min-h-[260px] w-full"></div>
                @else
                    <div class="mt-5 flex min-h-[260px] flex-col items-center justify-center gap-2 text-center">
                        <i class="ri-bar-chart-2-line text-[34px] text-slate-300"></i>
                        <p class="text-[13px] font-medium text-slate-500">Belum ada permintaan pada tahun
                            {{ $year }}.</p>
                    </div>
                @endif
            </div>
        @endif
    </div>
@endif
