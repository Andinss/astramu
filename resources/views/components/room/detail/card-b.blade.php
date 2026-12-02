            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table data-table data-search-placeholder="Cari kode inventaris, nama barang, atau kategori..."
                        data-label="inventaris ruangan" data-total-label="Inventaris" data-page-size="5"
                        data-page-sizes="5,10,25,50" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                <th class="py-3.5 px-5">KODE</th>
                                <th class="py-3.5 px-5">NAMA BARANG</th>
                                <th class="py-3.5 px-5">KATEGORI</th>
                                <th class="py-3.5 px-5">MERK</th>
                                <th class="py-3.5 px-5">JUMLAH</th>
                                <th class="py-3.5 px-5 text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse ($room->inventories as $inventory)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">
                                            #{{ $inventory->code }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900 leading-snug">{{ $inventory->name }}</span>
                                            <span class="text-xs text-slate-500 font-normal">{{ $inventory->description ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">
                                            {{ $inventory->category }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        {{ $inventory->brand ?? '-' }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        {{ $inventory->quantity }} {{ $inventory->unit }}
                                    </td>
                                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                        @if ($inventory->is_active)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-16 px-5">
                                        <div class="flex flex-col items-center justify-center text-center gap-3">
                                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-[14px] font-semibold text-slate-900">Belum ada inventaris</span>
                                                <span class="text-[12px] text-slate-500">Inventaris yang ditempatkan di ruangan ini akan muncul di sini.</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
