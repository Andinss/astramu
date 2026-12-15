    <!-- Left: Detail -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Permintaan</h2>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $supplyRequest->statusColor() }}">
                        {{ $supplyRequest->statusLabel() }}
                    </span>
                </div>

                <div class="p-6">
                    <div class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Permintaan</span>
                            <span class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $supplyRequest->code }}</span>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">Rp {{ number_format((float) $supplyRequest->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Pemohon</dt>
                            <dd class="text-sm font-semibold text-slate-900">{{ $supplyRequest->user?->name ?? '-' }}</dd>
                            <dd class="text-xs text-slate-500 mt-0.5">{{ $supplyRequest->user?->code_user ?? '-' }}</dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Barang Diminta</dt>
                            <dd class="text-base font-bold text-slate-900">
                                {{ $supplyRequest->supply?->name ?? '-' }}
                                <span class="text-xs font-mono text-slate-500 font-normal ml-1">({{ $supplyRequest->supply?->code ?? '-' }})</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jumlah</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-stack-line text-slate-500 text-sm"></i>{{ $supplyRequest->quantity }} {{ $supplyRequest->unit }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Harga Saat Minta</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-money-cny-circle-line text-slate-500 text-sm"></i>
                                Rp {{ number_format((float) $supplyRequest->price_at_request, 0, ',', '.') }} / {{ $supplyRequest->unit }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Diajukan</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-slate-500 text-sm"></i>{{ $supplyRequest->created_at?->format('d F Y, H:i') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Diselesaikan Oleh</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-user-line text-slate-500 text-sm"></i>{{ $supplyRequest->approvedBy?->name ?? '-' }}
                            </dd>
                        </div>
                        @if ($supplyRequest->completed_at)
                            <div>
                                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Selesai</dt>
                                <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                    <i class="ri-checkbox-circle-line text-slate-500 text-sm"></i>{{ $supplyRequest->completed_at->format('d F Y, H:i') }}
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>