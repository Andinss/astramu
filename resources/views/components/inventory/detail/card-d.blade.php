        <!-- Card: Generate QR Code -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Kode QR Inventaris</h3>
                    <span class="text-xs text-slate-400 font-mono">{{ $inventory->code }}</span>
                </div>
                <div class="p-5 flex flex-col items-center justify-center gap-4">
                    {{-- Preview QR: tampil permanen setelah pernah digenerate --}}
                    <div class="relative w-40 h-40 bg-white rounded-xl border border-slate-200 p-2 flex items-center justify-center shadow-sm"
                        id="qr-container">
                        @if ($inventory->hasQrFile())
                            <img id="qr-preview-image"
                                src="{{ Storage::disk('public')->url($inventory->qrStoragePath()) }}"
                                alt="QR Code {{ $inventory->code }}" class="w-full h-full object-contain" />
                        @else
                            <img id="qr-preview-image"
                                src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                                alt="QR Code {{ $inventory->code }}" class="w-full h-full object-contain" />
                        @endif
                        <span id="qr-loading" class="hidden absolute inset-0 items-center justify-center bg-white/80 rounded-xl">
                            <i class="ri-loader-4-line animate-spin text-[22px] text-blue-600"></i>
                        </span>
                    </div>

                    <p class="text-[11px] text-slate-500 text-center leading-relaxed">
                        Pindai QR ini untuk mengakses detail inventaris secara langsung.
                    </p>

                    {{-- Tombol Aksi --}}
                    <div class="w-full flex flex-col-2 gap-2 mt-1">
                        <button type="button" id="generate-qr-btn"
                            data-qr-url="{{ route('inventory.qr.generate', $inventory) }}"
                            class="w-full h-9 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                            <i class="ri-download-2-line text-[16px]"></i>
                            <span>Generate QR</span>
                        </button>
                        <button type="button"
                            onclick="window.open('{{ route('inventory.qr.print', $inventory) }}', '_blank')"
                            class="w-full h-9 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                            <i class="ri-printer-line text-[16px]"></i>
                            <span>Cetak QR (PDF)</span>
                        </button>
                    </div>
                </div>
            </div>