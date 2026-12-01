        <!-- Card Section A: Informasi Barang / Aset -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Barang / Aset</h2>
                    </div>
                    <span
                        class="font-mono text-xs text-slate-500 bg-white px-2 py-1 border border-slate-200 rounded">{{ strtoupper($inventory->category) }}</span>
                </div>

                <div class="p-6">
                    <div
                        class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode
                                Inventaris</span>
                            <div class="flex items-center gap-3">
                                <span
                                    class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $inventory->code }}</span>
                                @if ($inventory->condition === 'baik')
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-white bg-emerald-500">
                                        Baik
                                    </span>
                                @elseif ($inventory->condition === 'diperbaiki')
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-white bg-amber-500">
                                        Diperbaiki
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-white bg-red-500">
                                        Rusak
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nilai
                                Perolehan</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">Rp
                                {{ number_format($inventory->price, 0, ',', '.') }} <span
                                    class="text-xs font-normal text-slate-500">(Tahun
                                    {{ $inventory->acquired_at?->format('Y') ?? '-' }})</span></span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nama Barang
                                Lengkap</dt>
                            <dd class="text-base font-bold text-slate-900">{{ $inventory->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Kategori Aset
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-device-line text-slate-500 text-sm"></i>{{ $inventory->category }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nomor Seri
                                Pabrikan</dt>
                            <dd
                                class="font-mono text-sm font-semibold text-slate-800 bg-slate-50 border border-slate-200 px-2 py-1 rounded inline-block">
                                {{ $inventory->serial_number ?? '-' }}</dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Merk / Model /
                                Spesifikasi</dt>
                            <dd
                                class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3 leading-relaxed">
                                {{ $inventory->brand ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal
                                Pembelian / Masuk</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-slate-500 text-sm"></i>
                                {{ $inventory->acquired_at ? $inventory->acquired_at->format('d F Y') : '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Ditambahkan
                                Oleh</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-user-line text-slate-500 text-sm"></i>{{ $inventory->user?->name ?? '-' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>