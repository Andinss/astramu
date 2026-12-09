<!-- Card Section E: Depresiasi Aset -->
<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span>
            <h2 class="text-base font-bold text-slate-900">Depresiasi Aset</h2>
        </div>
        <span class="text-xs font-medium text-slate-600 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-full">
            Garis Lurus
        </span>
    </div>

    <div class="p-6 flex flex-col gap-6">
        <dl class="grid grid-cols-2 md:grid-cols-3 gap-y-5 gap-x-6">
            <div>
                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Harga Perolehan</dt>
                <dd class="text-sm font-semibold text-slate-900">
                    Rp {{ number_format($depreciation['acquisition_cost'], 0, ',', '.') }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Depresiasi / Bulan</dt>
                <dd class="text-sm font-semibold text-slate-900">
                    Rp {{ number_format($depreciation['monthly'], 0, ',', '.') }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Depresiasi / Tahun</dt>
                <dd class="text-sm font-semibold text-slate-900">
                    Rp {{ number_format($depreciation['yearly'], 0, ',', '.') }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Akumulasi Depresiasi</dt>
                <dd class="text-sm font-semibold text-amber-600">
                    Rp {{ number_format($depreciation['accumulated'], 0, ',', '.') }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nilai Buku Saat Ini</dt>
                <dd class="text-sm font-semibold text-emerald-600">
                    Rp {{ number_format($depreciation['book_value'], 0, ',', '.') }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Sisa Umur Ekonomis</dt>
                <dd class="text-sm font-semibold text-slate-900">
                    {{ $depreciation['remaining_months'] }} bulan
                    <span class="text-xs font-normal text-slate-500">dari
                        {{ $depreciation['use_life_months'] }} bulan</span>
                </dd>
            </div>
        </dl>

        @php
            $progress = $depreciation['use_life_months'] > 0
                ? min(100, round(($depreciation['posted_count'] / $depreciation['use_life_months']) * 100))
                : 0;
        @endphp

        <div class="flex flex-col gap-1.5">
            <div class="flex items-center justify-between text-[11px] text-slate-500">
                <span>Progres depresiasi</span>
                <span>{{ $depreciation['posted_count'] }} / {{ $depreciation['use_life_months'] }} bulan
                    ({{ $progress }}%)</span>
            </div>
            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                <div class="h-full rounded-full bg-emerald-500" style="width: {{ $progress }}%"></div>
            </div>
        </div>

        @if (empty($depreciation['years']))
            <div class="py-10 flex flex-col items-center justify-center text-center gap-2">
                <i class="ri-line-chart-line text-[32px] text-slate-300"></i>
                <span class="text-[13px] font-semibold text-slate-900">Belum ada jadwal depresiasi</span>
                <span class="text-[12px] text-slate-500">Lengkapi harga perolehan, tanggal perolehan, dan umur
                    ekonomis aset.</span>
            </div>
        @else
            <div class="border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100">
                @foreach ($depreciation['years'] as $year)
                    <details class="group">
                        <summary
                            class="flex flex-col md:flex-row md:items-center justify-between gap-3 px-4 py-3 cursor-pointer list-none hover:bg-slate-50 transition-colors">
                            <div class="flex items-center gap-2.5">
                                <i
                                    class="ri-arrow-right-s-line text-[18px] text-slate-500 group-open:rotate-90 transition-transform"></i>
                                <div class="flex flex-col">
                                    <span class="text-[13px] font-semibold text-slate-900">Tahun ke-{{ $year['number'] }}</span>
                                    <span class="text-[11px] text-slate-500">
                                        {{ $year['start']->translatedFormat('M Y') }} –
                                        {{ $year['end']->translatedFormat('M Y') }}
                                    </span>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 md:gap-8 text-right">
                                <div>
                                    <span
                                        class="block text-[10px] uppercase tracking-wider text-slate-500">Depresiasi</span>
                                    <span class="text-[12px] font-semibold text-slate-900">Rp
                                        {{ number_format($year['total'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span
                                        class="block text-[10px] uppercase tracking-wider text-slate-500">Akumulasi</span>
                                    <span class="text-[12px] font-semibold text-amber-600">Rp
                                        {{ number_format($year['accumulated_end'], 0, ',', '.') }}</span>
                                </div>
                                <div>
                                    <span class="block text-[10px] uppercase tracking-wider text-slate-500">Nilai
                                        Buku</span>
                                    <span class="text-[12px] font-semibold text-emerald-600">Rp
                                        {{ number_format($year['book_value_end'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </summary>

                        <div class="px-4 pb-4 overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr
                                        class="text-[10px] uppercase tracking-wider text-slate-500 border-b border-slate-200">
                                        <th class="py-2 pr-3 font-semibold">Bulan</th>
                                        <th class="py-2 px-3 font-semibold text-right">Pengurang</th>
                                        <th class="py-2 px-3 font-semibold text-right">Akumulasi</th>
                                        <th class="py-2 px-3 font-semibold text-right">Nilai Buku</th>
                                        <th class="py-2 pl-3 font-semibold text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($year['months'] as $row)
                                        <tr class="text-[12px] {{ $row['posted'] ? 'text-slate-700' : 'text-slate-400' }}">
                                            <td class="py-2 pr-3 whitespace-nowrap">
                                                {{ $row['period']->translatedFormat('F Y') }}
                                            </td>
                                            <td class="py-2 px-3 text-right whitespace-nowrap">Rp
                                                {{ number_format($row['amount'], 0, ',', '.') }}</td>
                                            <td class="py-2 px-3 text-right whitespace-nowrap">Rp
                                                {{ number_format($row['accumulated'], 0, ',', '.') }}</td>
                                            <td class="py-2 px-3 text-right whitespace-nowrap">Rp
                                                {{ number_format($row['book_value'], 0, ',', '.') }}</td>
                                            <td class="py-2 pl-3 text-center whitespace-nowrap">
                                                @if ($row['posted'])
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium text-white bg-emerald-500">Terposting</span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium text-slate-500 bg-slate-100 border border-slate-200">Proyeksi</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </details>
                @endforeach
            </div>
        @endif
    </div>
</div>
