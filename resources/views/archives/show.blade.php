@extends('layouts.layout')
@section('content')
    <x-page-header title="" description="" :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('dashboard')],
        ['label' => 'Arsip', 'url' => route('data-archive')],
        ['label' => 'Detail'],
    ]" />
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols): Specifications & Logs -->
        <div class="lg:col-span-8 flex flex-col gap-6">

            <!-- Card Section A: Informasi Barang / Aset -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Barang / Aset</h2>
                    </div>
                    <span
                        class="font-mono text-xs text-slate-500 bg-white px-2 py-1 border border-slate-200 rounded">KATEGORI-ELK</span>
                </div>

                <div class="p-6">
                    <div
                        class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode
                                Inventaris</span>
                            <div class="flex items-center gap-3">
                                <span
                                    class="font-mono text-lg font-bold text-slate-900 tracking-tight">#AST-2024-ELK-0482</span>
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>Aktif / Siap Pakai
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nilai
                                Perolehan</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">Rp 14.850.000 <span
                                    class="text-xs font-normal text-slate-500">(Tahun 2024)</span></span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nama Barang
                                Lengkap</dt>
                            <dd class="text-base font-bold text-slate-900">Proyektor Laser Epson EB-L210W 4500 Lumens</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Kategori Aset
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-device-line text-slate-500 text-sm"></i>Peralatan Elektronik &amp; IT
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nomor Seri
                                Pabrikan</dt>
                            <dd
                                class="font-mono text-sm font-semibold text-slate-800 bg-slate-50 border border-slate-200 px-2 py-1 rounded inline-block">
                                SN-9821387491-X</dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Merk / Model /
                                Spesifikasi</dt>
                            <dd
                                class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3 leading-relaxed">
                                Epson EB-L210W (Laser 3LCD, WXGA 1280x800, 4500 ANSI Lumens, Contrast Ratio 2.500.000:1,
                                Dual HDMI, Built-in Wireless LAN, Speaker 16W).</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Pembelian
                                / Masuk</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-slate-500 text-sm"></i>24 Oktober 2024
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Sumber Dana /
                                Anggaran</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-wallet-line text-amber-600 text-sm"></i>RKAT Universitas Ma'soem 2024
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Card Section B: Penempatan & Kondisi Terkini -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                        <h2 class="text-base font-bold text-slate-900">Penempatan &amp; Kondisi Terkini</h2>
                    </div>
                    <span class="text-xs text-slate-500 flex items-center gap-1">
                        <i class="ri-verified-badge-line text-emerald-600 text-sm"></i>
                        Terverifikasi Lapangan
                    </span>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6 mb-5">
                        <div>
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Gedung
                                &amp; Ruangan</span>
                            <p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                                <i class="ri-building-2-line text-blue-600 text-sm"></i>Smart Classroom 201 (Lt. 2)
                            </p>
                            <span class="text-xs text-slate-500 block ml-5">Gedung Rektorat Terpadu</span>
                        </div>
                        <div>
                            <span
                                class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Penanggung
                                Jawab (PIC)</span>
                            <p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                                <i class="ri-id-card-line text-blue-600 text-sm"></i>Ahmad Fauzi, S.Kom
                            </p>
                            <span class="text-xs text-slate-500 block ml-5">Biro Sarpras Ma'soem • NIP:
                                198804152014021003</span>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Kondisi
                                Fisik Saat Ini</span>
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-md text-xs font-bold bg-emerald-600 text-white">
                                <i class="ri-checkbox-circle-line text-sm mr-1"></i>Baik (100% Berfungsi)
                            </span>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Status
                                Verifikasi</span>
                            <span class="text-xs text-emerald-700 font-medium flex items-center gap-1.5 mt-1">
                                <i class="ri-verified-badge-line text-emerald-600 text-sm"></i>Terverifikasi Fisik Lapangan
                            </span>
                        </div>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 flex items-start gap-3">
                        <i class="ri-information-line text-amber-600 mt-0.5"></i>
                        <div class="text-xs text-slate-600 leading-relaxed">
                            <strong class="font-semibold text-slate-800 block mb-0.5">Catatan Pemantauan
                                Terakhir:</strong>Uji kalibrasi lensa dan tes wireless display beroperasi normal tanpa
                            kendala fisik.
                        </div>
                    </div>
                </div>
            </div>


        </div>

        <!-- Right Column (4 cols): Media & Related Documents -->
        <div class="lg:col-span-4 flex flex-col gap-6">

            <!-- Card: Foto & Tampilan Fisik -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Foto &amp; Tampilan Fisik</h3>
                    <span class="text-xs text-slate-400">1 Unit Terpasang</span>
                </div>
                <div class="p-4">
                    <div
                        class="relative w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                        <img class="w-full h-full object-cover"
                            data-alt="A clean, professional modern Epson white laser classroom projector mounted on ceiling with blue and warm ambient lighting in an academic university lecture hall"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDSzg7IkqJO_rNlVaE6iihdTYkbFcITq7NpsbgUlLOoEEH2n2xt9dtRW-nW1gtTHm9AjozBiXeNnfNS0LRrCUTdnkKKePis8yBuVZZ3lnHM969iaRA63bJ-G8KAJk4XvenCNC2fK0BFJaqUNzZO9CtF9hLBZYCqM289FBIl0zmzQAUcIVlwA0X0oUa2Iov5p-zABTVxwefCB2sAZCO5AlSUfQxLqwld74G-cN8lyWD0xfIr-mqwJG4">
                        <span
                            class="absolute bottom-2 left-2 bg-slate-900/80 text-white text-[10px] font-medium px-2 py-0.5 rounded backdrop-blur-sm">
                            Live Unit ID: #AST-0482
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 text-center mt-2.5 italic">
                        Foto Fisik Unit Tampak Depan &amp; Nomor Seri Terkalibrasi
                    </p>
                </div>
            </div>

            <!-- Card: Dokumen Terkait -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Dokumen Terkait</h3>
                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">2 Berkas</span>
                </div>

                <div class="flex flex-col gap-2.5">
                    <!-- Document Item 1 -->
                    <div
                        class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition-colors">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div
                                class="w-9 h-9 rounded-lg bg-red-50 border border-red-200 text-red-600 flex items-center justify-center shrink-0">
                                <i class="ri-file-pdf-2-line text-lg"></i>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span
                                    class="text-xs font-semibold text-slate-800 truncate">BAST_Pengadaan_Proyektor_2024.pdf</span>
                                <span class="text-[11px] text-slate-400">PDF • 1.8 MB</span>
                            </div>
                        </div>
                        <a class="p-1.5 text-slate-500 hover:text-blue-600 rounded-lg hover:bg-slate-100" href="#"
                            title="Unduh Berkas">
                            <i class="ri-download-2-line text-[18px]"></i>
                        </a>
                    </div>

                    <!-- Document Item 2 -->
                    <div
                        class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition-colors">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div
                                class="w-9 h-9 rounded-lg bg-red-50 border border-red-200 text-red-600 flex items-center justify-center shrink-0">
                                <i class="ri-file-pdf-2-line text-lg"></i>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span
                                    class="text-xs font-semibold text-slate-800 truncate">Faktur_Garansi_Resmi_Epson.pdf</span>
                                <span class="text-[11px] text-slate-400">PDF • 950 KB</span>
                            </div>
                        </div>
                        <a class="p-1.5 text-slate-500 hover:text-blue-600 rounded-lg hover:bg-slate-100" href="#"
                            title="Unduh Berkas">
                            <i class="ri-download-2-line text-[18px]"></i>
                        </a>
                    </div>
                </div>

                <button
                    class="mt-4 w-full border border-dashed border-slate-200 text-slate-600 hover:text-slate-900 hover:border-slate-300 text-xs font-medium py-2 rounded-xl flex items-center justify-center gap-1.5 transition-colors"
                    type="button">
                    <i class="ri-upload-2-line text-sm"></i>
                    Unggah Dokumen Tambahan
                </button>
            </div>
        </div>
    </div>
@endsection
