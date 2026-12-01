        <!-- Card C: Barang -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                        <h2 class="text-base font-bold text-slate-900">Barang</h2>
                    </div>
                    <span class="text-xs text-slate-500">{{ $booking->items->count() }} barang</span>
                </div>

                @if ($booking->items->isEmpty())
                    <div class="p-6 text-center text-xs text-slate-500">Tidak ada barang dalam pengajuan ini.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                    <th class="py-3.5 px-5">BARANG</th>
                                    <th class="py-3.5 px-5 text-center">JUMLAH</th>
                                    <th class="py-3.5 px-5 text-center">STATUS</th>
                                    <th class="py-3.5 px-5 text-center">BUKTI FOTO</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @foreach ($booking->items as $bookingItem)
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-3.5 px-5">
                                            <div class="flex flex-col">
                                                <span
                                                    class="font-semibold text-slate-900 leading-snug">{{ $bookingItem->inventory?->name ?? '-' }}</span>
                                                <span class="text-xs text-slate-500 font-normal">Kode:
                                                    {{ $bookingItem->inventory?->code ?? '-' }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap text-slate-700 font-medium">
                                            {{ $bookingItem->quantity }}
                                        </td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            @if ($bookingItem->isReturned())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Barang Sudah Dikembalikan
                                                </span>
                                            @elseif ($bookingItem->isHandedOver())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                   Barang Diserahkan
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                    Barang Belum Diserahkan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-5">
                                            @if ($bookingItem->return_image)
                                                <span
                                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                                                    <i class="ri-checkbox-circle-line text-sm"></i>Pengembalian tersimpan
                                                </span>
                                            @elseif ($bookingItem->handover_image)
                                                <span
                                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-700">
                                                    <i class="ri-image-line text-sm"></i>Bukti serah terima tersimpan
                                                </span>
                                            @else
                                                <span class="text-xs text-slate-400">Belum ada bukti serah terima</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
