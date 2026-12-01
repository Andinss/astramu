        <!-- Card B: Berkas Dokumen (dengan preview) -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                        <h2 class="text-base font-bold text-slate-900">Berkas Dokumen</h2>
                    </div>
                    <span class="text-xs text-slate-500 flex items-center gap-1">
                        <i class="ri-attachment-2 text-slate-500 text-sm"></i>
                        {{ $archive->letter_file ? '1 Berkas' : '0 Berkas' }}
                    </span>
                </div>

                <div class="p-6">
                    @if ($archive->letter_file)
                        @php
                            $fileName  = basename($archive->letter_file);
                            $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                            $isPdf     = $extension === 'pdf';
                            $fileUrl   = asset('storage/' . $archive->letter_file);
                        @endphp

                        <!-- File Info Bar -->
                        <div class="flex items-center justify-between p-4 rounded-xl border border-slate-200 bg-slate-50/50 mb-4">
                            <div class="flex items-center gap-3 overflow-hidden">
                                <div class="w-12 h-12 rounded-lg {{ $isPdf ? 'bg-red-50 border-red-200 text-red-600' : 'bg-blue-50 border-blue-200 text-blue-600' }} border flex items-center justify-center shrink-0">
                                    <i class="{{ $isPdf ? 'ri-file-pdf-2-line' : 'ri-file-word-2-line' }} text-[24px]"></i>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="text-sm font-semibold text-slate-900 truncate">{{ $fileName }}</span>
                                    <span class="text-[11px] text-slate-500 uppercase">{{ $extension }} Document</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1">
                                <a href="{{ $fileUrl }}" target="_blank"
                                    class="p-1.5 text-slate-500 hover:text-blue-600 rounded-lg hover:bg-slate-100 transition-colors"
                                    title="Buka di tab baru">
                                    <i class="ri-external-link-line text-[18px]"></i>
                                </a>
                                <a href="{{ $fileUrl }}" download
                                    class="p-1.5 text-slate-500 hover:text-blue-600 rounded-lg hover:bg-slate-100 transition-colors"
                                    title="Unduh Berkas">
                                    <i class="ri-download-2-line text-[18px]"></i>
                                </a>
                            </div>
                        </div>

                        <!-- PREVIEW -->
                        @if ($isPdf)
                            <!-- PDF: render inline via iframe -->
                            <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-100">
                                <iframe src="{{ $fileUrl }}#toolbar=1&navpanes=0&view=FitH"
                                    class="w-full h-[600px]" title="Preview {{ $fileName }}">
                                    <div class="p-8 text-center">
                                        <p class="text-sm text-slate-600 mb-2">Browser kamu tidak mendukung preview PDF.</p>
                                        <a href="{{ $fileUrl }}" target="_blank"
                                            class="inline-flex items-center gap-1.5 text-blue-700 hover:underline text-sm font-semibold">
                                            <i class="ri-external-link-line"></i> Buka PDF di tab baru
                                        </a>
                                    </div>
                                </iframe>
                            </div>
                        @elseif (in_array($extension, ['doc', 'docx']))
                            <!-- DOC / DOCX: tidak bisa di-preview inline -->
                            <div class="border border-slate-200 rounded-xl bg-slate-50 p-8 flex flex-col items-center justify-center text-center gap-3">
                                <div class="w-14 h-14 rounded-full bg-blue-50 border border-blue-200 text-blue-600 flex items-center justify-center">
                                    <i class="ri-file-word-2-line text-[28px]"></i>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-semibold text-slate-900">Preview tidak tersedia</span>
                                    <span class="text-xs text-slate-500">Dokumen Word perlu diunduh untuk dilihat.</span>
                                </div>
                                <a href="{{ $fileUrl }}" download
                                    class="mt-2 inline-flex items-center gap-2 px-4 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold transition-colors">
                                    <i class="ri-download-2-line text-[18px]"></i>
                                    <span>Unduh Dokumen</span>
                                </a>
                            </div>
                        @else
                            <!-- Tipe file lain -->
                            <div class="border border-slate-200 rounded-xl bg-slate-50 p-8 flex flex-col items-center justify-center text-center gap-3">
                                <div class="w-14 h-14 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center">
                                    <i class="ri-file-unknow-line text-[28px]"></i>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-semibold text-slate-900">Preview tidak tersedia</span>
                                    <span class="text-xs text-slate-500">Format file ini tidak dapat ditampilkan langsung.</span>
                                </div>
                                <a href="{{ $fileUrl }}" download
                                    class="mt-2 inline-flex items-center gap-2 px-4 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold transition-colors">
                                    <i class="ri-download-2-line text-[18px]"></i>
                                    <span>Unduh Berkas</span>
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="flex flex-col items-center justify-center py-12 text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-file-unknow-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Tidak ada berkas</span>
                                <span class="text-[12px] text-slate-500">Arsip ini tidak memiliki berkas dokumen terlampir.</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
