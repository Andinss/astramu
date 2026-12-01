    <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Pengaduan</h2>
                    </div>
                    <span class="font-mono text-xs text-slate-500 bg-white px-2 py-1 border border-slate-200 rounded">#{{ $complaint->code }}</span>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6 mb-6">
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Pelapor</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5"><i class="ri-user-line text-slate-500 text-sm"></i>{{ $complaint->user?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Unit / Lembaga</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5"><i class="ri-building-2-line text-slate-500 text-sm"></i>{{ $complaint->unit?->name ?? '-' }}</dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Ruangan Bermasalah</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5"><i class="ri-door-line text-slate-500 text-sm"></i>{{ $complaint->room?->name ?? '-' }}</dd>
                        </div>
                    </dl>
                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex flex-col md:flex-row gap-5">
                            
                            <!-- Kolom Foto Bukti -->
                            @if ($complaint->image_complaint)
                                <div class="w-full md:w-5/12 shrink-0">
                                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-2">Foto Bukti:</span>
                                    <div class="w-full h-40 bg-slate-100 rounded-xl overflow-hidden border border-slate-200">
                                        <img class="w-full h-full object-cover cursor-pointer hover:scale-105 transition-transform" 
                                            src="{{ asset('storage/' . $complaint->image_complaint) }}" 
                                            onclick="window.open(this.src, '_blank')"
                                            title="Klik untuk memperbesar">
                                    </div>
                                </div>
                            @endif

                            <!-- Kolom Pesan -->
                            <div class="w-full {{ $complaint->image_complaint ? 'md:w-7/12' : '' }} flex flex-col">
                                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-2">Pesan dari Pengguna:</span>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-sm text-slate-700 leading-relaxed flex-1 overflow-y-auto">
                                    {{ $complaint->message_user }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>