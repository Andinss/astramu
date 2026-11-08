@extends('layouts.layout')
@section('content')
    <x-page-header title="" description="" :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('dashboard')],
        ['label' => 'Inventaris', 'url' => route('data-inventory')],
        ['label' => 'Detail'],
    ]" />
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols): Specifications -->
        <div class="lg:col-span-8 flex flex-col gap-6">

            <!-- Card Section A: Informasi Barang / Aset -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Barang / Aset</h2>
                    </div>
                    <span
                        class="font-mono text-xs text-slate-500 bg-white px-2 py-1 border border-slate-200 rounded">{{ strtoupper($inventory->category) }}</span>
                </div>

                <div class="p-6">
                    <div
                        class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode
                                Inventaris</span>
                            <div class="flex items-center gap-3">
                                <span
                                    class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $inventory->code }}</span>
                                @if ($inventory->condition === 'baik')
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>Aktif / Siap
                                        Pakai
                                    </span>
                                @elseif ($inventory->condition === 'rusak_ringan')
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>Rusak Ringan
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span>Rusak Berat
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Nilai
                                Perolehan</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">Rp
                                {{ number_format($inventory->price, 0, ',', '.') }} <span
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
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-device-line text-slate-500 text-sm"></i>{{ $inventory->category }}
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
                    </dl>
                </div>
            </div>

            <!-- Card Section B: Penempatan & Kondisi -->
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
                                <i
                                    class="ri-building-2-line text-blue-600 text-sm"></i>{{ $inventory->room?->name_building ?? '-' }}
                            </p>
                            <span class="text-xs text-slate-500 block ml-5">{{ $inventory->room?->code ?? '' }}</span>
                        </div>
                        <div>
                            <span
                                class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Penanggung
                                Jawab (PIC)</span>
                            <p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                                <i class="ri-id-card-line text-blue-600 text-sm"></i>{{ $inventory->pic_name ?? '-' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Kondisi
                                Fisik Saat Ini</span>
                            @if ($inventory->condition === 'baik')
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-md text-xs font-bold bg-emerald-600 text-white">
                                    <i class="ri-checkbox-circle-line text-sm mr-1"></i>Baik
                                </span>
                            @elseif ($inventory->condition === 'rusak_ringan')
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-md text-xs font-bold bg-amber-500 text-white">
                                    <i class="ri-error-warning-line text-sm mr-1"></i>Rusak Ringan
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-md text-xs font-bold bg-red-600 text-white">
                                    <i class="ri-close-circle-line text-sm mr-1"></i>Rusak Berat
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column (4 cols): Media -->
        <div class="lg:col-span-4 flex flex-col gap-6">

            <!-- Card: Foto Aset -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Foto &amp; Tampilan Fisik</h3>
                    <span class="text-xs text-slate-400">1 Unit</span>
                </div>
                <div class="p-4">
                    @if ($inventory->image_inventory)
                        <div
                            class="relative w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                            <img class="w-full h-full object-cover" data-alt="Foto {{ $inventory->name }}"
                                src="{{ asset('storage/' . $inventory->image_inventory) }}">
                            <span
                                class="absolute bottom-2 left-2 bg-slate-900/80 text-white text-[10px] font-medium px-2 py-0.5 rounded backdrop-blur-sm">
                                Live Unit ID: #{{ $inventory->code }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 text-center mt-2.5 italic">
                            Foto Fisik Unit {{ $inventory->name }}
                        </p>
                    @else
                        <div
                            class="w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex flex-col items-center justify-center gap-2">
                            <i class="ri-image-2-line text-[40px] text-slate-400"></i>
                            <span class="text-xs text-slate-500">Belum ada foto aset</span>
                        </div>
                    @endif
                </div>
            </div>


            <!-- Card: Generate QR Code -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Kode QR Inventaris</h3>
                    <span class="text-xs text-slate-400 font-mono">{{ $inventory->code }}</span>
                </div>
                <div class="p-5 flex flex-col items-center justify-center gap-4">
                    {{-- Preview QR: tampil permanen setelah pernah digenerate --}}
                    <div class="relative w-40 h-40 bg-white rounded-xl border border-slate-200 p-2 flex items-center justify-center shadow-sm"
                        id="qr-container">
                        @if ($inventory->hasQrFile())
                            <img id="qr-preview-image"
                                src="{{ Storage::disk('public')->url($inventory->qrStoragePath()) }}"
                                alt="QR Code {{ $inventory->code }}" class="w-full h-full object-contain" />
                        @else
                            <img id="qr-preview-image"
                                src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                                alt="QR Code {{ $inventory->code }}" class="w-full h-full object-contain" />
                        @endif
                        <span id="qr-loading" class="hidden absolute inset-0 items-center justify-center bg-white/80 rounded-xl">
                            <i class="ri-loader-4-line animate-spin text-[22px] text-blue-600"></i>
                        </span>
                    </div>

                    <p class="text-[11px] text-slate-500 text-center leading-relaxed">
                        Pindai QR ini untuk mengakses detail inventaris secara langsung.
                    </p>

                    {{-- Tombol Aksi --}}
                    <div class="w-full flex flex-col-2 gap-2 mt-1">
                        <button type="button" id="generate-qr-btn"
                            data-qr-url="{{ route('inventory.qr.generate', $inventory) }}"
                            class="w-full h-9 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                            <i class="ri-download-2-line text-[16px]"></i>
                            <span>Generate QR</span>
                        </button>
                        <button type="button"
                            onclick="window.open('{{ route('inventory.qr.print', $inventory) }}', '_blank')"
                            class="w-full h-9 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                            <i class="ri-printer-line text-[16px]"></i>
                            <span>Cetak QR (PDF)</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@push('scripts')
    <script>
        (function () {
            var qrImage = document.getElementById('qr-preview-image');
            var qrLoading = document.getElementById('qr-loading');
            var generateBtn = document.getElementById('generate-qr-btn');

            if (!qrImage || !generateBtn) return;

            var qrObjectUrl = null;

            // Ambil SVG QR dari server lewat axios, lalu tampilkan di
            // preview tanpa refresh halaman.
            var loadQrPreview = async function () {
                qrLoading.classList.remove('hidden');
                qrLoading.classList.add('flex');

                try {
                    var response = await window.axios.get(generateBtn.dataset.qrUrl, {
                        responseType: 'blob',
                    });

                    var nextUrl = URL.createObjectURL(response.data);

                    if (qrObjectUrl) URL.revokeObjectURL(qrObjectUrl);
                    qrObjectUrl = nextUrl;
                    qrImage.src = nextUrl;

                    return true;
                } catch (error) {
                    if (window.toastMagic) {
                        window.toastMagic.error('Gagal', 'Gagal memuat QR inventaris.');
                    }

                    return false;
                } finally {
                    qrLoading.classList.add('hidden');
                    qrLoading.classList.remove('flex');
                }
            };

            // QR baru dimuat setelah tombol Generate ditekan.

            generateBtn.addEventListener('click', async function () {
                var original = generateBtn.innerHTML;
                generateBtn.disabled = true;
                generateBtn.innerHTML = '<i class="ri-loader-4-line animate-spin text-[16px]"></i><span>Menyimpan...</span>';

                try {
                    var ok = await loadQrPreview();
                    if (ok && window.toastMagic) {
                        window.toastMagic.success('QR Diperbarui', 'Kode QR berhasil dibuat ulang.');
                    }
                } finally {
                    generateBtn.disabled = false;
                    generateBtn.innerHTML = original;
                }
            });
        })();
    </script>
@endpush
@endsection
