@if ($latestBookings !== null)
    <div>
        <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-blue-600 bg-blue-600 text-white">
                    <i class="ri-calendar-check-line text-[20px]"></i>
                </div>
                <div>
                    <h2 class="text-[15px] font-bold text-slate-900">Peminjaman Terbaru</h2>
                    <p class="mt-0.5 text-[12px] text-slate-500">5 pengajuan peminjaman terbaru</p>
                </div>
            </div>
            @if ($bookingUrl)
                <a href="{{ $bookingUrl }}"
                    class="inline-flex items-center gap-1 text-[12px] font-semibold text-blue-700 hover:underline">
                    Lihat semua <i class="ri-arrow-right-line text-[14px]"></i>
                </a>
            @endif
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-[11px] font-semibold uppercase tracking-wider">
                        <th class="py-3 px-4">KODE</th>
                        <th class="py-3 px-4">PEMINJAM</th>
                        <th class="py-3 px-4">KEGIATAN / JADWAL</th>
                        <th class="py-3 px-4 text-center">STATUS</th>
                        <th class="py-3 px-4 text-right w-14">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse ($latestBookings as $booking)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-slate-900 bg-yellow-400">#{{ $booking['code'] }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-col">
                                    <span class="font-semibold text-slate-900 leading-snug">{{ $booking['requester'] }}</span>
                                    <span class="text-xs text-slate-500 font-normal">{{ $booking['unit'] }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex flex-col">
                                    <span class="font-semibold text-slate-900 leading-snug">{{ $booking['activity'] }}</span>
                                    <span class="text-xs text-slate-500 font-normal">{{ $booking['date'] }} • {{ $booking['time'] }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $booking['status_class'] }}">{{ $booking['status'] }}</span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                @if ($booking['url'])
                                    <a href="{{ $booking['url'] }}"
                                        class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                        title="Lihat Detail">
                                        <i class="ri-eye-line text-[18px]"></i>
                                    </a>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-4">
                                <div class="flex flex-col items-center justify-center text-center gap-3">
                                    <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center">
                                        <i class="ri-calendar-line text-[28px] text-slate-400"></i>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[14px] font-semibold text-slate-900">Belum ada pengajuan peminjaman</span>
                                        <span class="text-[12px] text-slate-500">Pengajuan peminjaman akan muncul di sini.</span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
