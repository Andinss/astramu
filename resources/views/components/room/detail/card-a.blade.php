            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Ruangan</h2>
                    </div>
                    @php
                        $statusBadge = $room->is_active
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                            : 'bg-slate-100 text-slate-600 border-slate-200';
                    @endphp
                    <span class="text-xs font-semibold px-2 py-1 rounded border {{ $statusBadge }}">
                        {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="p-6">
                    <div class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Ruangan</span>
                            <span class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $room->code }}</span>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Luas Ruangan</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">
                                {{ number_format($room->width * $room->height, 2, ',', '.') }} m²
                                <span class="text-xs font-normal text-slate-500">({{ $room->width }} × {{ $room->height }} m)</span>
                            </span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tipe Ruangan</dt>
                            <dd class="text-base font-bold text-slate-900">{{ $room->type_label }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Lebar</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-arrow-left-right-line text-slate-500 text-sm"></i>{{ $room->width }} m
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tinggi</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-arrow-up-down-line text-slate-500 text-sm"></i>{{ $room->height }} m
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jumlah Kursi</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-armchair-line text-slate-500 text-sm"></i>{{ $room->chair_total }} kursi
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Status</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-shield-check-line {{ $room->is_active ? 'text-emerald-600' : 'text-slate-500' }} text-sm"></i>
                                {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
