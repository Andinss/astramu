            <!-- Card B: Jadwal & Prioritas -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                        <h2 class="text-base font-bold text-slate-900">Jadwal &amp; Prioritas</h2>
                    </div>
                    @php
                        $urgencyStyle = match ($itemRequest->urgency_level) {
                            'urgent_important'             => 'bg-red-50 text-red-700 border-red-200',
                            'important'                    => 'bg-amber-50 text-amber-800 border-amber-200',
                            'urgent'                       => 'bg-orange-50 text-orange-700 border-orange-200',
                            'neither_urgent_not_important' => 'bg-slate-100 text-slate-600 border-slate-200',
                            default                        => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                        $urgencyLabel = match ($itemRequest->urgency_level) {
                            'urgent_important'             => 'Urgent & Penting',
                            'important'                    => 'Penting',
                            'urgent'                       => 'Urgent',
                            'neither_urgent_not_important' => 'Biasa',
                            default                        => '-',
                        };
                    @endphp
                    <span class="text-xs px-2 py-0.5 rounded-full font-semibold border {{ $urgencyStyle }}">
                        {{ $urgencyLabel }}
                    </span>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div>
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Tanggal Pengajuan</span>
                            <p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-blue-600 text-sm"></i>
                                {{ $itemRequest->date_request?->format('d F Y') ?? '-' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Tanggal Diambil</span>
                            <p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-check-line text-blue-600 text-sm"></i>
                                {{ $itemRequest->date_retrieved?->format('d F Y') ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
