        <!-- Card Section B: Penempatan & Kondisi -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                        <h2 class="text-base font-bold text-slate-900">Penempatan &amp; Kondisi Terkini</h2>
                    </div>
                    <span class="text-xs text-slate-500 flex items-center gap-1">
                        <i class="ri-verified-badge-line text-emerald-600 text-sm"></i>
                        Terverifikasi Lapangan
                    </span>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6 mb-5">
                        <div>
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Gedung
                                &amp; Ruangan</span>
                            <p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                                <i
                                    class="ri-building-2-line text-blue-600 text-sm"></i>{{ $inventory->room?->name ?? '-' }}
                            </p>
                            <span class="text-xs text-slate-500 block ml-5">{{ $inventory->room?->code ?? '' }}</span>
                        </div>
                        <div>
                            <span
                                class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Penanggung
                                Jawab (PIC)</span>
                            <p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                                <i class="ri-id-card-line text-blue-600 text-sm"></i>{{ $inventory->pic_name ?? '-' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Kondisi
                                Fisik Saat Ini</span>
                            @if ($inventory->condition === 'baik')
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-emerald-500">
                                    <i class="ri-checkbox-circle-line text-sm mr-1"></i>Baik
                                </span>
                            @elseif ($inventory->condition === 'diperbaiki')
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-amber-500">
                                    <i class="ri-tools-line text-sm mr-1"></i>Diperbaiki
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-red-500">
                                    <i class="ri-close-circle-line text-sm mr-1"></i>Rusak
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>