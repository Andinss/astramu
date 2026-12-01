        <!-- Card B: Ruangan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Ruangan</h2>
                    </div>
                    <span class="text-xs text-slate-500">{{ $booking->rooms->count() }} ruangan</span>
                </div>

                @if ($booking->rooms->isEmpty())
                    <div class="p-6 text-center text-xs text-slate-500">Tidak ada ruangan dalam pengajuan ini.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                    <th class="py-3.5 px-5">RUANGAN</th>
                                    <th class="py-3.5 px-5">TANGGAL &amp; WAKTU</th>
                                    <th class="py-3.5 px-5 text-center">STATUS</th>

                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @foreach ($booking->rooms as $bookingRoom)
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="py-3.5 px-5">
                                            <div class="flex flex-col">
                                                <span
                                                    class="font-semibold text-slate-900 leading-snug">{{ $bookingRoom->room?->name ?? '-' }}</span>
                                                <span class="text-xs text-slate-500 font-normal">Kode:
                                                    {{ $bookingRoom->room?->code ?? '-' }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                                            {{ $bookingRoom->date?->format('d M Y') ?? '-' }}<br>
                                            {{ substr((string) $bookingRoom->time_start, 0, 5) }} -
                                            {{ substr((string) $bookingRoom->time_end, 0, 5) }}
                                        </td>
                                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                            @if ($bookingRoom->isReturned())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                  Kunci Dikembalikan
                                                </span>
                                            @elseif ($bookingRoom->isHandedOver())
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                   Kunci Diserahkan
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                    Kunci Belum Diserahkan
                                                </span>
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
