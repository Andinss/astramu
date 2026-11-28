    <table data-table data-search-placeholder="Cari kode booking, nama kegiatan, atau unit..."
        data-label="data peminjaman" data-total-label="Peminjaman" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE</th>
                <th class="py-3.5 px-5">KEGIATAN</th>
                <th class="py-3.5 px-5">UNIT</th>
                <th class="py-3.5 px-5">PEMINJAMAN</th>
                <th class="py-3.5 px-5">TANGGAL</th>
                <th class="py-3.5 px-5">WAKTU</th>
                <th class="py-3.5 px-5 text-center">STATUS</th>
                <th class="py-3.5 px-5 text-right w-24">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($bookings as $booking)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <!-- Kode -->
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">
                            #{{ $booking->booking_code }}
                        </span>
                    </td>

                    <!-- Kegiatan -->
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $booking->activity_name }}</span>
                            <span class="text-xs text-slate-500 font-normal">{{ $booking->participants }} peserta</span>
                        </div>
                    </td>

                    <!-- Unit -->
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">
                            {{ $booking->unit?->name ?? '-' }}
                        </span>
                    </td>

                    <!-- Peminjaman: ruangan & barang -->
                    <td class="py-3.5 px-5">
                        @php
                            $roomNames = $booking->rooms->pluck('room.name')->filter();
                            $itemNames = $booking->items->pluck('inventory.name')->filter();
                        @endphp
                        <div class="flex flex-col gap-0.5">
                            <span class="text-xs font-medium text-slate-700 leading-snug">
                                @if ($roomNames->isNotEmpty())
                                    <i class="ri-door-open-line text-slate-400"></i>
                                    {{ $roomNames->take(2)->implode(', ') }}{{ $roomNames->count() > 2 ? ' +' . ($roomNames->count() - 2) . ' lagi' : '' }}
                                @endif
                                @if ($itemNames->isNotEmpty())
                                    <span class="block text-xs font-medium text-slate-700 leading-snug">
                                        <i class="ri-archive-2-line text-slate-400"></i>
                                        {{ $itemNames->take(2)->implode(', ') }}{{ $itemNames->count() > 2 ? ' +' . ($itemNames->count() - 2) . ' lagi' : '' }}
                                    </span>
                                @endif
                                @if ($roomNames->isEmpty() && $itemNames->isEmpty())
                                    <span class="text-slate-400">-</span>
                                @endif
                            </span>
                        </div>
                    </td>

                    <!-- Tanggal -->
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $booking->datesLabel() }}
                    </td>

                    <!-- Waktu -->
                    <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                        {{ substr((string) $booking->start_time, 0, 5) }} - {{ substr((string) $booking->end_time, 0, 5) }}
                    </td>

                    <!-- Status -->
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $booking->statusBadgeStyle() }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current mr-1.5 opacity-70"></span>{{ $booking->statusLabel() }}
                        </span>
                    </td>

                    <!-- Aksi -->
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <!-- Lihat Detail -->
                            <a href="{{ route('my-booking.show', $booking) }}"
                                class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                title="Lihat Detail">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>

                            <!-- Ubah (hanya Pending) -->
                            @if ($booking->status === 'pending')
                                <a href="{{ route('my-booking.edit', $booking) }}"
                                    class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                    title="Ubah Pengajuan">
                                    <i class="ri-edit-line text-[18px]"></i>
                                </a>

                                <!-- Hapus (hanya Pending) -->
                                <form action="{{ route('my-booking.destroy', $booking) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pengajuan #{{ $booking->booking_code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                        title="Hapus">
                                        <i class="ri-delete-bin-line text-[18px]"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-calendar-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data peminjaman</span>
                                <span class="text-[12px] text-slate-500">Data peminjaman akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
