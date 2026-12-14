        <!-- Card A: Informasi Surat -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Surat</h2>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-slate-700 bg-slate-100">
                        Arsip-Surat
                    </span>
                </div>

                <div class="p-6">
                    <div class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nomor Surat</span>
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $archive->letter_number }}</span>
                                @if ($archive->letter_file)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-emerald-500">
                                        Berkas Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-slate-500">
                                        Tanpa Berkas
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal Arsip</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">
                                {{ $archive->date_archive?->format('d F Y') ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Judul Surat</dt>
                            <dd class="text-base font-bold text-slate-900">{{ $archive->letter_title }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Arsip</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-slate-500 text-sm"></i>
                                {{ $archive->date_archive?->format('d F Y') ?? '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Status Berkas</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                @if ($archive->letter_file)
                                    <i class="ri-checkbox-circle-line text-emerald-600 text-sm"></i>Tersedia
                                @else
                                    <i class="ri-close-circle-line text-slate-500 text-sm"></i>Tidak ada berkas
                                @endif
                            </dd>
                        </div>

                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Ditambahkan Oleh</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-user-line text-slate-500 text-sm"></i>{{ $archive->user?->name ?? '-' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>