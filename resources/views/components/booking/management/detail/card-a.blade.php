        <!-- Card A: Informasi Peminjaman -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Peminjaman</h2>
                    </div>
                </div>

                <div class="p-6">
                    <div
                        class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Booking</span>
                            <span
                                class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $booking->booking_code }}</span>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Kegiatan</span>
                            <span
                                class="text-base font-bold text-slate-900 tracking-tight">{{ $booking->activity_name }}</span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Peminjam</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-user-line text-slate-500 text-sm"></i>{{ $booking->user?->name ?? '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Unit / Lembaga
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-building-2-line text-slate-500 text-sm"></i>{{ $booking->unit?->name ?? '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-slate-500 text-sm"></i>{{ $booking->datesLabel() }}
                            </dd>
                        </div>


                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Waktu</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i
                                    class="ri-time-line text-slate-500 text-sm"></i>{{ substr((string) $booking->start_time, 0, 5) }}
                                - {{ substr((string) $booking->end_time, 0, 5) }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jumlah Peserta
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-group-line text-slate-500 text-sm"></i>{{ $booking->participants }} orang
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jenis Booking
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-price-tag-3-line text-slate-500 text-sm"></i>
                                {{ match ($booking->booking_mode) {
                                    'room' => 'Ruangan Saja',
                                    'item' => 'Barang Saja',
                                    'both' => 'Ruangan & Barang',
                                    default => ucfirst((string) $booking->booking_mode),
                                } }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Waktu Pengajuan
                                Peminjaman</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-slate-500 text-sm"></i>{{ $booking->created_at }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">
                                Status Peminjaman</dt>
                           <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $booking->statusBadgeStyle() }}">
                        {{ $booking->statusLabel() }} </span>
                        </div>
                    </dl>

                    @if ($booking->notes)
                        <div class="mt-6 pt-5 border-t border-slate-100">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-2">Catatan
                                Tambahan</span>
                            <p
                                class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3 leading-relaxed">
                                {{ $booking->notes }}
                            </p>
                        </div>
                    @endif

                    @if ($booking->status === 'rejected' && $booking->reject_reason)
                        <div class="mt-4 bg-red-50 border border-red-200 rounded-xl p-4 flex items-start gap-3">
                            <i class="ri-error-warning-line text-red-500 mt-0.5"></i>
                            <div class="text-sm text-red-700 leading-relaxed">
                                <span class="font-semibold block mb-1">Alasan Penolakan</span>
                                {{ $booking->reject_reason }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>