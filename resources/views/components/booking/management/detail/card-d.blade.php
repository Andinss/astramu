   <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">

            <!-- Card: Keputusan Approver -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Keputusan Persetujuan</h3>
                    <i class="ri-shield-check-line text-blue-600"></i>
                </div>

                @if ($booking->status !== 'pending')
                    @php
                        $status = strtolower($booking->status);

                        // Ambil style dari model
                        $badgeStyle = $booking->statusBadgeStyle();

                        // Tentukan ikon & teks berdasarkan status
                        $statusConfig = match ($status) {
                            'pending' => [
                                'icon' => 'ri-time-line',
                                'title' => 'Menunggu Persetujuan',
                                'message' =>
                                    'Pengajuan Anda sedang ditinjau. Mohon tunggu perubahan status atau cek notifikasi.',
                            ],
                            'approved' => [
                                'icon' => 'ri-checkbox-circle-line',
                                'title' => 'Disetujui',
                                'message' =>
                                    'Menunggu bukti pengembalian dari peminjam. Setelah semua bukti diperiksa, tandai peminjaman selesai.',
                            ],
                            'completed' => [
                                'icon' => 'ri-check-double-line',
                                'title' => 'Selesai',
                                'message' => 'Proses peminjaman/pengajuan ini telah selesai.',
                            ],
                            'rejected' => [
                                'icon' => 'ri-close-circle-line',
                                'title' => 'Ditolak',
                                'message' => 'Mohon maaf, pengajuan Anda ditolak. Silahakan buat pengajuan baru.',
                            ],
                            'cancelled' => [
                                'icon' => 'ri-forbid-line',
                                'title' => 'Dibatalkan',
                                'message' => 'Pengajuan ini telah dibatalkan.',
                            ],
                            default => [
                                'icon' => 'ri-information-line',
                                'title' => 'Status Tidak Diketahui',
                                'message' => 'Status pengajuan tidak dikenali.',
                            ],
                        };
                    @endphp

                    <!-- Kotak Informasi menggunakan style dari Model -->
                    <div class="{{ $badgeStyle }} border rounded-xl p-4 flex items-start gap-3">
                        <i class="{{ $statusConfig['icon'] }} mt-0.5 text-[18px]"></i>
                        <div class="text-[13px] leading-relaxed">
                            <strong class="font-semibold block mb-0.5">{{ $statusConfig['title'] }}</strong>
                            {{ $statusConfig['message'] }}
                        </div>
                    </div>
                @endif

                @if ($booking->status !== 'completed')
                    <form action="{{ route('booking.approve', $booking) }}" method="POST"
                        class="flex flex-col gap-3 {{ $booking->status !== 'pending' ? 'mt-4 pt-4 border-t border-slate-100' : '' }}">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-[12px] font-semibold text-slate-700 mb-1.5" for="rejectReason">
                                {{ $booking->status === 'pending' ? 'Alasan Penolakan' : 'Catatan / Alasan Penolakan' }}
                                <span class="text-slate-400 font-normal">(wajib diisi saat menolak)</span>
                            </label>
                            <textarea
                                class="w-full min-h-[80px] px-3 py-2 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('reject_reason') field-invalid @enderror"
                                id="rejectReason" name="reject_reason" maxlength="500" placeholder="Tambahkan alasan untuk pemohon...">{{ old('reject_reason', $booking->reject_reason) }}</textarea>
                            @error('reject_reason')
                                <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        @if ($booking->status !== 'approved')
                            <button type="submit" name="status" value="approved"
                                class="w-full h-10 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                                <i class="ri-check-line text-[18px]"></i>
                                <span>Setujui Pengajuan</span>
                            </button>
                        @endif

                        <button type="submit" name="status" value="rejected"
                            class="w-full h-10 rounded-xl bg-red-500 text-white hover:bg-red-600 text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                            <i class="ri-close-line text-[18px]"></i>
                            <span>Tolak Pengajuan</span>
                        </button>
                    </form>
                @endif

                @if ($booking->status === 'approved')
                    @php
                        $totalDetails = $booking->rooms()->count() + $booking->items()->count();

                        $proofCount =
                            $booking->rooms()->whereNotNull('returned_at')->whereNotNull('return_image')->count() +
                            $booking->items()->whereNotNull('returned_at')->whereNotNull('return_image')->count();

                        $allProofsReady = $totalDetails > 0 && $proofCount === $totalDetails;
                    @endphp

                    <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col gap-3">
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Periksa foto bukti pengembalian pada card "Pengembalian", lalu tandai selesai.
                        </p>

                        @unless ($allProofsReady)
                            <div class="text-[11px] text-white bg-yellow-500 rounded-lg px-3 py-2">
                                Masih ada {{ max(0, $totalDetails - $proofCount) }} baris yang belum memiliki bukti
                                pengembalian.
                            </div>
                        @endunless

                        <form action="{{ route('booking.complete', $booking) }}" method="POST"
                            class="flex flex-col gap-2.5">
                            @csrf
                            @method('PUT')

                            <label class="flex items-start gap-2 text-[12px] text-slate-700 cursor-pointer @error('verified') field-invalid-group @enderror">
                                <input type="checkbox" name="verified" value="1"
                                    class="mt-0.5 accent-emerald-600 w-4 h-4" required>
                                <span>Saya sudah memeriksa bukti pengembalian dan menyatakan peminjaman selesai.</span>
                            </label>
                            @error('verified')
                                <span class="text-[11px] text-red-600 block">{{ $message }}</span>
                            @enderror

                            <button type="submit" @disabled(!$allProofsReady)
                                class="w-full h-10 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                                <i class="ri-check-double-line text-[18px]"></i>
                                <span>Tandai Selesai</span>
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Card: Pengembalian (bukti gambar dari peminjam) -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="pb-3 border-b border-slate-100 mb-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-slate-900">Pengembalian</h3>
                        <i class="ri-camera-line text-blue-600"></i>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        Bukti pengembalian diunggah oleh peminjam lewat halaman "Peminjaman Saya", per tanggal.
                    </p>
                </div>

                @php
                    $groupedDetails = $booking->rooms
                        ->map(
                            fn($row) => [
                                'type' => 'room',
                                'model' => $row,
                                'date' => $row->date,
                                'label' => $row->room?->name ?? 'Ruangan',
                                'sub' => $row->room?->code ?? '-',
                            ],
                        )
                        ->concat(
                            $booking->items->map(
                                fn($row) => [
                                    'type' => 'item',
                                    'model' => $row,
                                    'date' => $row->date,
                                    'label' => $row->inventory?->name ?? 'Barang',
                                    'sub' => $row->inventory?->code . ' • Qty: ' . $row->quantity,
                                ],
                            ),
                        )
                        ->sortBy('date')
                        ->groupBy('date'); // Urutkan berdasarkan tanggal dan kelompokkan

                    $hasEvidence =
                        $booking->rooms->contains(fn($d) => $d->return_image) ||
                        $booking->items->contains(fn($d) => $d->return_image);
                @endphp

                @if ($booking->status !== 'approved' && !$hasEvidence)
                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 flex items-start gap-3">
                        <i class="ri-information-line text-slate-500 mt-0.5"></i>
                        <div class="text-[12px] text-slate-600 leading-relaxed">
                            Pengembalian dapat diunggah setelah pengajuan disetujui.
                        </div>
                    </div>
                @else
                    <div class="flex flex-col gap-3">
                        @forelse ($groupedDetails as $date => $details)
                            @php
                                $formattedDate = \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y');

                                $allCompleted = $details->every(fn($d) => $d['model']->isReturned());
                            @endphp

                            <!-- Accordion Item per Tanggal -->
                            <details data-date-group
                                class="group bg-slate-50 border border-slate-200 rounded-xl overflow-hidden [&_summary::-webkit-details-marker]:hidden"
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
                                            <span data-group-badge
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-500 text-white">
                                                Selesai
                                            </span>
                                        @else
                                            <span data-group-badge
                                                class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-500 text-white">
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
                                        @include('bookings.management.partials.return-detail', [
                                            'row' => $row,
                                            'isRoom' => $isRoom,
                                            'label' => $detail['label'],
                                            'sub' => $detail['sub'],
                                        ])
                                    @endforeach
                                </div>
                            </details>
                        @empty
                            <div class="text-center text-xs text-slate-500 py-4">Tidak ada detail peminjaman.</div>
                        @endforelse
                    </div>
                @endif
            </div>

            <!-- Card: Kembali -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <a href="{{ route('data-booking') }}"
                    class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                    <i class="ri-arrow-left-line text-[18px]"></i>
                    <span>Kembali ke Daftar</span>
                </a>
            </div>

        </div>
