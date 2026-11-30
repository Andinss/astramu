            <!-- Card A: Informasi Pengajuan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Pengajuan</h2>
                    </div>
                    <span class="font-mono text-xs text-slate-500 bg-white px-2 py-1 border border-slate-200 rounded">
                        {{ $itemRequest->spesification }}
                    </span>
                </div>

                <div class="p-6">
                    <div class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Pengajuan</span>
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $itemRequest->code }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border {{ $itemRequest->statusColor() }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current mr-1.5 opacity-70"></span>{{ $itemRequest->statusLabel() }}
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Harga</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">
                                Rp {{ $itemRequest->total_price }}
                                <span class="text-xs font-normal text-slate-500">({{ $itemRequest->quantity }} {{ $itemRequest->uom }})</span>
                            </span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nama Barang</dt>
                            <dd class="text-base font-bold text-slate-900">{{ $itemRequest->name ?? '-' }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Merk</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-award-line text-slate-500 text-sm"></i>{{ $itemRequest->brand ?? '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Spesifikasi / Kategori Barang</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-price-tag-3-line text-slate-500 text-sm"></i>{{ $itemRequest->spesification }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Unit / Lembaga</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-building-2-line text-slate-500 text-sm"></i>{{ $itemRequest->unit?->name ?? '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Pemohon</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-user-line text-slate-500 text-sm"></i>{{ $itemRequest->user?->name ?? '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jenis Pengajuan</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-price-tag-3-line text-slate-500 text-sm"></i>
                                {{ $itemRequest->item_type === 'new' ? 'Baru (New)' : 'Penggantian (Replacement)' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Harga Satuan</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-money-dollar-circle-line text-slate-500 text-sm"></i>Rp {{ $itemRequest->price }}
                            </dd>
                        </div>

                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Fungsi / Kegunaan</dt>
                            <dd class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3 leading-relaxed">
                                {{ $itemRequest->functional }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
