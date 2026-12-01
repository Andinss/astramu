    <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">

            <!-- Card: Serah Terima & Pengembalian -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="pb-3 border-b border-slate-100 mb-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-900">Serah Terima &amp; Pengembalian</h3>
                        <i class="ri-camera-line text-blue-600"></i>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        Serah terima dicatat admin — bukti pengembalian diunggah oleh Anda di sini, per tanggal.
                    </p>
                </div>

                @php
                    // Gabungkan data ruangan & barang, lalu kelompokkan berdasarkan tanggal
                    $allDetails = $booking->rooms
                        ->map(
                            fn($row) => [
                                'type' => 'room',
                                'model' => $row,
                                'date' => $row->date,
                                'label' => $row->room?->name ?? 'Ruangan',
                                'sub' => 'Kode: ' . ($row->room?->code ?? '-'),
                            ],
                        )
                        ->concat(
                            $booking->items->map(
                                fn($row) => [
                                    'type' => 'item',
                                    'model' => $row,
                                    'date' => $row->date,
                                    'label' => $row->inventory?->name ?? 'Barang',
                                    'sub' => 'Kode: ' . ($row->inventory?->code ?? '-') . ' • Qty: ' . $row->quantity,
                                ],
                            ),
                        )
                        ->sortBy('date')
                        ->groupBy('date');
                @endphp

                @if ($allDetails->isEmpty())
                    <div class="text-center text-xs text-slate-500 py-4">Tidak ada detail peminjaman.</div>
                @else
                    <div class="flex flex-col gap-3">
                        @foreach ($allDetails as $date => $details)
                            @php
                                $formattedDate = \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y');
                                // Cek apakah SEMUA barang/ruangan di tanggal ini sudah dikembalikan
                                $allCompleted = $details->every(fn($d) => $d['model']->isReturned());
                            @endphp

                            <details
                                class="group  bg-slate-50 border border-slate-200 rounded-xl overflow-hidden [&_summary::-webkit-details-marker]:hidden"
                                {{ $loop->first ? 'open' : '' }}>
                                <summary
                                    class="flex items-center justify-between p-3.5 cursor-pointer hover:bg-slate-100 transition-colors">
                                    <div class="flex items-center gap-2">
                                        <i class="ri-calendar-event-line text-blue-600 text-[18px]"></i>
                                        <span class="text-[13px] font-semibold text-slate-900">{{ $formattedDate }}</span>
                                        <span class="text-[11px] text-slate-500">({{ $details->count() }} Item)</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if ($allCompleted)
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Selesai
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                                Belum Selesai
                                            </span>
                                        @endif
                                        <i
                                            class="ri-arrow-down-s-line text-slate-400 group-open:rotate-180 transition-transform"></i>
                                    </div>
                                </summary>

                                <div class="p-3.5 pt-0 flex flex-col gap-4 border-t border-slate-200/50 mt-1">
                                    @foreach ($details as $detail)
                                        @php
                                            $row = $detail['model'];
                                            $isRoom = $detail['type'] === 'room';
                                        @endphp
                                        @include('bookings.user.partials.return-detail', [
                                            'row'     => $row,
                                            'booking' => $booking,
                                            'isRoom'  => $isRoom,
                                            'label'   => $detail['label'],
                                            'sub'     => $detail['sub'],
                                        ])
                                    @endforeach
                                </div>
                            </details>
                        @endforeach
                    </div>
                @endif
            </div>
            
            <!-- Card: Aksi -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex flex-col gap-2.5">
                    @if ($booking->status === 'pending')
                        <a href="{{ route('my-booking.edit', $booking) }}"
                            class="w-full h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                            <i class="ri-edit-line text-[18px]"></i>
                            <span>Ubah Pengajuan</span>
                        </a>

                        <form action="{{ route('my-booking.destroy', $booking) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus pengajuan #{{ $booking->booking_code }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full h-10 rounded-xl border border-red-200 bg-white hover:bg-red-50 text-red-600 text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                                <i class="ri-delete-bin-line text-[18px]"></i>
                                <span>Hapus Pengajuan</span>
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('data-my-booking') }}"
                        class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                        <i class="ri-arrow-left-line text-[18px]"></i>
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </div>

        </div>
