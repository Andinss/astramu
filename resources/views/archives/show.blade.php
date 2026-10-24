@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Arsip Surat" description="Informasi lengkap arsip surat dan berkas dokumen."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Arsip', 'url' => route('data-archive')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">

            <!-- Card A: Informasi Surat -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Surat</h2>
                    </div>
                    <span class="font-mono text-xs text-slate-500 bg-white px-2 py-1 border border-slate-200 rounded">
                        ARSIP-SURAT
                    </span>
                </div>

                <div class="p-6">
                    <div class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nomor Surat</span>
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $archive->letter_number }}</span>
                                @if ($archive->letter_file)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>Berkas Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5"></span>Tanpa Berkas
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

        </div>

        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">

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


        </div>
    </div>
@endsection