            <!-- Card: Info Ringkas -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Info Ringkas</h3>
                </div>
                <div class="flex flex-col gap-3 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Nomor Surat</span>
                        <span class="font-mono text-slate-800">{{ $archive->letter_number }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Tanggal Arsip</span>
                        <span class="text-slate-800">{{ $archive->date_archive?->format('d M Y') ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Berkas</span>
                        <span class="text-slate-800">{{ $archive->letter_file ? 'Tersedia' : '-' }}</span>
                    </div>
                </div>
            </div>
