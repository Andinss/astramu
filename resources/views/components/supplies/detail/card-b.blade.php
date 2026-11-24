    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                        <h2 class="text-base font-bold text-slate-900">Riwayat Permintaan</h2>
                    </div>
                    <span class="text-xs text-slate-500 flex items-center gap-1">
                        <i class="ri-history-line text-slate-500 text-sm"></i>
                        {{ $supply->supplyRequests->count() }} Permintaan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table data-table data-search-placeholder="Cari kode permintaan, pemohon..."
                        data-label="riwayat permintaan" data-total-label="Permintaan" data-page-size="5"
                        data-page-sizes="5,10,25,50" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                <th class="py-3.5 px-5">KODE</th>
                                <th class="py-3.5 px-5">PEMOHON</th>
                                <th class="py-3.5 px-5">JUMLAH</th>
                                <th class="py-3.5 px-5">TANGGAL</th>
                                <th class="py-3.5 px-5 text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse ($supply->supplyRequests as $req)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#{{ $req->code }}</span>
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900 leading-snug">{{ $req->user?->name ?? '-' }}</span>
                                            <span class="text-xs text-slate-500 font-normal">{{ $req->user?->code_user ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        {{ $req->quantity }} {{ $req->unit }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium text-xs">
                                        {{ $req->created_at?->format('d M Y') }}
                                    </td>
                                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $req->statusColor() }}">
                                            {{ $req->statusLabel() }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 px-5">
                                        <div class="flex flex-col items-center justify-center text-center gap-2">
                                            <i class="ri-inbox-line text-[28px] text-slate-400"></i>
                                            <span class="text-[13px] text-slate-500">Belum ada permintaan untuk barang ini.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
