        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">

            <!-- Card: URL Referensi -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">URL Referensi Barang</h3>
                    <span class="text-xs text-slate-400">Opsional</span>
                </div>
                <div class="p-4">
                    @if ($itemRequest->reference_url)
                        <a href="{{ $itemRequest->reference_url }}" target="_blank"
                            class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition-colors">
                            <div
                                class="w-9 h-9 rounded-lg bg-blue-50 border border-blue-200 text-blue-600 flex items-center justify-center shrink-0">
                                <i class="ri-global-line text-lg"></i>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span
                                    class="text-xs font-semibold text-slate-800 truncate">{{ $itemRequest->reference_url }}</span>
                                <span class="text-[11px] text-slate-400">Klik untuk membuka</span>
                            </div>
                            <i class="ri-external-link-line text-slate-400 text-[18px]"></i>
                        </a>
                    @else
                        <div class="flex flex-col items-center justify-center py-6 text-center">
                            <i class="ri-link-unlink-m text-[32px] text-slate-300 mb-1"></i>
                            <span class="text-xs text-slate-500">Tidak ada URL referensi</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Card: Status & Aksi -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Status Pengajuan</h3>
                    <i class="ri-information-line text-blue-600"></i>
                </div>

                @if ($itemRequest->status === 'Pending')
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 flex items-start gap-3 mb-4">
                        <i class="ri-time-line text-amber-600 mt-0.5"></i>
                        <div class="text-[12px] text-amber-900 leading-relaxed">
                            <strong class="font-semibold block mb-0.5">Menunggu Persetujuan</strong>
                            Pengajuan Anda sedang ditinjau oleh Biro Sarpras. Anda masih dapat mengubah atau menghapus
                            pengajuan ini.
                        </div>
                    </div>

                    <div class="flex flex-col gap-2.5">
                        <a href="{{ route('my-item-request.edit', $itemRequest) }}"
                            class="w-full h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                            <i class="ri-edit-line text-[18px]"></i>
                            <span>Ubah Pengajuan</span>
                        </a>

                        <form action="{{ route('my-item-request.destroy', $itemRequest) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full h-10 rounded-xl border border-red-200 bg-white hover:bg-red-50 text-red-600 text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                                <i class="ri-delete-bin-line text-[18px]"></i>
                                <span>Hapus Pengajuan</span>
                            </button>
                        </form>
                    </div>
                @elseif ($itemRequest->status === 'Rejected')
                    <div class="bg-red-50 border border-red-200 rounded-xl p-3.5 flex items-start gap-3 mb-4">
                        <i class="ri-close-circle-line text-red-600 mt-0.5"></i>
                        <div class="text-[12px] text-red-900 leading-relaxed flex-1">
                            <strong class="font-semibold block mb-0.5">Pengajuan Ditolak</strong>
                            Pengajuan Anda tidak disetujui. Silakan hubungi Biro Sarpras untuk informasi lebih lanjut.

                            @if ($itemRequest->reject_reason)
                                <div class="mt-2.5">
                                    <span
                                        class="text-[11px] font-semibold text-red-800 uppercase tracking-wider block mb-1">Alasan
                                        Penolakan</span>
                                    <p
                                        class="text-[12px] text-slate-700 bg-white border border-red-200 rounded-lg p-3 leading-relaxed">
                                        {{ $itemRequest->reject_reason }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($itemRequest->approval_note)
                        <div class="mb-4">
                            <span
                                class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-1">Catatan
                                Approver</span>
                            <p
                                class="text-[12px] text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3 leading-relaxed">
                                {{ $itemRequest->approval_note }}
                            </p>
                        </div>
                    @endif
                @elseif ($itemRequest->status === 'Approved')
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-3.5 flex items-start gap-3 mb-4">
                        <i class="ri-checkbox-circle-line text-blue-600 mt-0.5"></i>
                        <div class="text-[12px] text-blue-900 leading-relaxed">
                            <strong class="font-semibold block mb-0.5">Sudah Di-ACC Tahap 1</strong>
                            Pengajuan Anda sudah di-approve pada tahap pertama dan sedang menunggu ACC tahap kedua
                            (Warek).
                            @if ($itemRequest->biro_approved_at)
                                <span class="block mt-1 text-[11px] text-blue-800">Di-ACC oleh
                                    {{ $itemRequest->biroApprover?->name ?? '-' }}
                                    pada {{ $itemRequest->biro_approved_at->format('d M Y H:i') }}.</span>
                            @endif
                        </div>
                    </div>
                @elseif ($itemRequest->status === 'Ongoing')
                    <div class="bg-orange-50 border border-orange-200 rounded-xl p-3.5 flex items-start gap-3 mb-4">
                        <i class="ri-loader-4-line text-orange-600 mt-0.5"></i>
                        <div class="text-[12px] text-orange-900 leading-relaxed">
                            <strong class="font-semibold block mb-0.5">Disetujui — Menunggu Pengambilan</strong>
                            Pengajuan sudah di-ACC penuh. Silakan ambil barang sesuai jadwal.
                            @if ($itemRequest->warek_approved_at)
                                <span class="block mt-1 text-[11px] text-orange-800">Di-ACC tahap 2 oleh
                                    {{ $itemRequest->warekApprover?->name ?? '-' }}
                                    pada {{ $itemRequest->warek_approved_at->format('d M Y H:i') }}.</span>
                            @endif
                        </div>
                    </div>
                @elseif ($itemRequest->status === 'Completed')
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3.5 flex items-start gap-3 mb-4">
                        <i class="ri-check-double-line text-emerald-600 mt-0.5"></i>
                        <div class="text-[12px] text-emerald-900 leading-relaxed">
                            <strong class="font-semibold block mb-0.5">Selesai</strong>
                            Barang telah diambil dan tercatat ke inventaris.
                            @if ($itemRequest->date_retrieved)
                                <span class="block mt-1 text-[11px] text-emerald-800">Diambil pada
                                    {{ $itemRequest->date_retrieved->format('d M Y') }}.</span>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="pt-3 border-t border-slate-100">
                    <a href="{{ route('data-my-item-request') }}"
                        class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                        <i class="ri-arrow-left-line text-[18px]"></i>
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </div>
        </div>
