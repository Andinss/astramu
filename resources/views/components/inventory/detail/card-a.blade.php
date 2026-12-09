        <!-- Card Section A: Informasi Barang / Aset -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Barang / Aset</h2>
                    </div>

                </div>

                <div class="p-6">
                    <div
                        class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode
                                Inventaris</span>
                            <div class="flex items-center gap-3">
                                <span
                                    class=" text-lg font-bold text-slate-900 tracking-tight">#{{ $inventory->code }}</span>

                            </div>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Harga
                                Perolehan</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">Rp
                                {{ number_format((float) $inventory->acquisition_cost, 0, ',', '.') }} <span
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
                            <dd class="text-sm font-medium text-slate-800 capitalize flex items-center gap-1.5">
                                <i class="ri-device-line  text-slate-500 text-sm"></i>{{ $inventory->category }}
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
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Harga Beli
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-money-dollar-circle-line text-slate-500 text-sm"></i>Rp
                                {{ number_format((float) $inventory->price, 0, ',', '.') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Biaya
                                Lain-lain</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-wallet-3-line text-slate-500 text-sm"></i>Rp
                                {{ number_format((float) $inventory->other_expenses, 0, ',', '.') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Umur
                                Ekonomis</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-time-line text-slate-500 text-sm"></i>
                                {{ \App\Models\Inventory::USE_LIFE_OPTIONS[(int) $inventory->use_life_months] ?? '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nilai Buku
                                Saat Ini</dt>
                            <dd class="text-sm font-semibold text-slate-900 flex items-center gap-1.5">
                                <i class="ri-line-chart-line text-slate-500 text-sm"></i>Rp
                                {{ number_format((float) $inventory->book_value, 0, ',', '.') }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
