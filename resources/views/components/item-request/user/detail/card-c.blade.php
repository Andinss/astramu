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