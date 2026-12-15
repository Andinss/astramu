            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-emerald-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Riwayat Transaksi Stok</h2>
                    </div>
                    <span class="text-xs text-slate-500 flex items-center gap-1">
                        <i class="ri-exchange-line text-slate-500 text-sm"></i>
                        {{ $supply->transactions->count() }} Transaksi
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                <th class="py-3.5 px-5">TANGGAL</th>
                                <th class="py-3.5 px-5">TIPE</th>
                                <th class="py-3.5 px-5">JUMLAH</th>
                                <th class="py-3.5 px-5">HARGA / UNIT</th>
                                <th class="py-3.5 px-5">TOTAL</th>
                                <th class="py-3.5 px-5">KETERANGAN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse ($supply->transactions as $trx)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                                        {{ $trx->transaction_date?->format('d M Y') }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $trx->typeColor() }}">
                                            {{ $trx->typeLabel() }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        {{ $trx->transaction_type === 'in' ? '+' : '-' }}{{ $trx->quantity }} {{ $supply->unit }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        Rp {{ number_format((float) $trx->reserve_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        Rp {{ number_format((float) $trx->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-5 text-xs text-slate-600">
                                        {{ $trx->description ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 px-5">
                                        <div class="flex flex-col items-center justify-center text-center gap-2">
                                            <i class="ri-exchange-line text-[28px] text-slate-400"></i>
                                            <span class="text-[13px] text-slate-500">Belum ada transaksi stok.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
