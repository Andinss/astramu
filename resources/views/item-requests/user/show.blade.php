@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Pengajuan Barang" description="Informasi lengkap pengajuan kebutuhan barang Anda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Pengajuan Saya', 'url' => route('data-my-item-request')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">

            <!-- Card A: Informasi Pengajuan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Pengajuan</h2>
                    </div>
                    <span class="font-mono text-xs text-slate-500 bg-white px-2 py-1 border border-slate-200 rounded">
                        {{ $itemRequest->spesification }}
                    </span>
                </div>

                <div class="p-6">
                    @php
                        $statusStyle = match ($itemRequest->status) {
                            'Pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                            'Approved' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'Rejected' => 'bg-red-50 text-red-700 border-red-200',
                            'Ongoing' => 'bg-orange-50 text-orange-700 border-orange-200',
                            'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                    @endphp

                    <div
                        class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode
                                Pengajuan</span>
                            <div class="flex items-center gap-3">
                                <span
                                    class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $itemRequest->code }}</span>
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border {{ $itemRequest->statusColor() }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full bg-current mr-1.5 opacity-70"></span>{{ $itemRequest->statusLabel() }}
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Harga</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">
                                Rp {{ $itemRequest->total_price }}
                                <span class="text-xs font-normal text-slate-500">({{ $itemRequest->quantity }}
                                    {{ $itemRequest->uom }})</span>
                            </span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Spesifikasi /
                                Kategori Barang</dt>
                            <dd class="text-base font-bold text-slate-900">{{ $itemRequest->spesification }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Unit / Lembaga
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i
                                    class="ri-building-2-line text-slate-500 text-sm"></i>{{ $itemRequest->unit?->name ?? '-' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jenis Pengajuan
                            </dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-price-tag-3-line text-slate-500 text-sm"></i>
                                {{ $itemRequest->item_type === 'new' ? 'Baru (New)' : 'Penggantian (Replacement)' }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Harga Satuan</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-money-dollar-circle-line text-slate-500 text-sm"></i>Rp
                                {{ $itemRequest->price }}
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jumlah</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-stack-line text-slate-500 text-sm"></i>{{ $itemRequest->quantity }}
                                {{ $itemRequest->uom }}
                            </dd>
                        </div>

                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Fungsi / Kegunaan
                            </dt>
                            <dd
                                class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3 leading-relaxed">
                                {{ $itemRequest->functional }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Card B: Jadwal & Prioritas -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                        <h2 class="text-base font-bold text-slate-900">Jadwal &amp; Prioritas</h2>
                    </div>
                    @php
                        $urgencyStyle = match ($itemRequest->urgency_level) {
                            'urgent_important' => 'bg-red-50 text-red-700 border-red-200',
                            'important' => 'bg-amber-50 text-amber-800 border-amber-200',
                            'urgent' => 'bg-orange-50 text-orange-700 border-orange-200',
                            'neither_urgent_not_important' => 'bg-slate-100 text-slate-600 border-slate-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                        $urgencyLabel = match ($itemRequest->urgency_level) {
                            'urgent_important' => 'Urgent & Penting',
                            'important' => 'Penting',
                            'urgent' => 'Urgent',
                            'neither_urgent_not_important' => 'Biasa',
                            default => '-',
                        };
                    @endphp
                    <span class="text-xs px-2 py-0.5 rounded-full font-semibold border {{ $urgencyStyle }}">
                        {{ $urgencyLabel }}
                    </span>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div>
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Tanggal
                                Pengajuan</span>
                            <p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-blue-600 text-sm"></i>
                                {{ $itemRequest->date_request?->format('d F Y') ?? '-' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-1">Tanggal
                                Diambil</span>
                            <p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-check-line text-blue-600 text-sm"></i>
                                {{ $itemRequest->date_retrieved?->format('d F Y') ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">

            <!-- Card: URL Referensi -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">URL Referensi Barang</h3>
                    <span class="text-xs text-slate-400">Opsional</span>
                </div>
                <div class="p-4">
                    @if ($itemRequest->reference_url)
                        <a href="{{ $itemRequest->reference_url }}" target="_blank"
                            class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:bg-slate-50 transition-colors">
                            <div
                                class="w-9 h-9 rounded-lg bg-blue-50 border border-blue-200 text-blue-600 flex items-center justify-center shrink-0">
                                <i class="ri-global-line text-lg"></i>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span
                                    class="text-xs font-semibold text-slate-800 truncate">{{ $itemRequest->reference_url }}</span>
                                <span class="text-[11px] text-slate-400">Klik untuk membuka</span>
                            </div>
                            <i class="ri-external-link-line text-slate-400 text-[18px]"></i>
                        </a>
                    @else
                        <div class="flex flex-col items-center justify-center py-6 text-center">
                            <i class="ri-link-unlink-m text-[32px] text-slate-300 mb-1"></i>
                            <span class="text-xs text-slate-500">Tidak ada URL referensi</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Card: Status & Aksi -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Status Pengajuan</h3>
                    <i class="ri-information-line text-blue-600"></i>
                </div>

                @if ($itemRequest->status === 'Pending')
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 flex items-start gap-3 mb-4">
                        <i class="ri-time-line text-amber-600 mt-0.5"></i>
                        <div class="text-[12px] text-amber-900 leading-relaxed">
                            <strong class="font-semibold block mb-0.5">Menunggu Persetujuan</strong>
                            Pengajuan Anda sedang ditinjau oleh Biro Sarpras. Anda masih dapat mengubah atau menghapus
                            pengajuan ini.
                        </div>
                    </div>

                    <div class="flex flex-col gap-2.5">
                        <a href="{{ route('my-item-request.edit', $itemRequest) }}"
                            class="w-full h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                            <i class="ri-edit-line text-[18px]"></i>
                            <span>Ubah Pengajuan</span>
                        </a>

                        <form action="{{ route('my-item-request.destroy', $itemRequest) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full h-10 rounded-xl border border-red-200 bg-white hover:bg-red-50 text-red-600 text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
                                <i class="ri-delete-bin-line text-[18px]"></i>
                                <span>Hapus Pengajuan</span>
                            </button>
                        </form>
                    </div>
                @elseif ($itemRequest->status === 'Rejected')
                    <div class="bg-red-50 border border-red-200 rounded-xl p-3.5 flex items-start gap-3 mb-4">
                        <i class="ri-close-circle-line text-red-600 mt-0.5"></i>
                        <div class="text-[12px] text-red-900 leading-relaxed flex-1">
                            <strong class="font-semibold block mb-0.5">Pengajuan Ditolak</strong>
                            Pengajuan Anda tidak disetujui. Silakan hubungi Biro Sarpras untuk informasi lebih lanjut.

                            @if ($itemRequest->reject_reason)
                                <div class="mt-2.5">
                                    <span
                                        class="text-[11px] font-semibold text-red-800 uppercase tracking-wider block mb-1">Alasan
                                        Penolakan</span>
                                    <p
                                        class="text-[12px] text-slate-700 bg-white border border-red-200 rounded-lg p-3 leading-relaxed">
                                        {{ $itemRequest->reject_reason }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($itemRequest->approval_note)
                        <div class="mb-4">
                            <span
                                class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-1">Catatan
                                Approver</span>
                            <p
                                class="text-[12px] text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3 leading-relaxed">
                                {{ $itemRequest->approval_note }}
                            </p>
                        </div>
                    @endif
                @elseif ($itemRequest->status === 'Approved')
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-3.5 flex items-start gap-3 mb-4">
                        <i class="ri-checkbox-circle-line text-blue-600 mt-0.5"></i>
                        <div class="text-[12px] text-blue-900 leading-relaxed">
                            <strong class="font-semibold block mb-0.5">Sudah Di-ACC Tahap 1</strong>
                            Pengajuan Anda sudah di-approve pada tahap pertama dan sedang menunggu ACC tahap kedua
                            (Warek).
                            @if ($itemRequest->biro_approved_at)
                                <span class="block mt-1 text-[11px] text-blue-800">Di-ACC oleh
                                    {{ $itemRequest->biroApprover?->name ?? '-' }}
                                    pada {{ $itemRequest->biro_approved_at->format('d M Y H:i') }}.</span>
                            @endif
                        </div>
                    </div>
                @elseif ($itemRequest->status === 'Ongoing')
                    <div class="bg-orange-50 border border-orange-200 rounded-xl p-3.5 flex items-start gap-3 mb-4">
                        <i class="ri-loader-4-line text-orange-600 mt-0.5"></i>
                        <div class="text-[12px] text-orange-900 leading-relaxed">
                            <strong class="font-semibold block mb-0.5">Disetujui — Menunggu Pengambilan</strong>
                            Pengajuan sudah di-ACC penuh. Silakan ambil barang sesuai jadwal.
                            @if ($itemRequest->warek_approved_at)
                                <span class="block mt-1 text-[11px] text-orange-800">Di-ACC tahap 2 oleh
                                    {{ $itemRequest->warekApprover?->name ?? '-' }}
                                    pada {{ $itemRequest->warek_approved_at->format('d M Y H:i') }}.</span>
                            @endif
                        </div>
                    </div>
                @elseif ($itemRequest->status === 'Completed')
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3.5 flex items-start gap-3 mb-4">
                        <i class="ri-check-double-line text-emerald-600 mt-0.5"></i>
                        <div class="text-[12px] text-emerald-900 leading-relaxed">
                            <strong class="font-semibold block mb-0.5">Selesai</strong>
                            Barang telah diambil dan tercatat ke inventaris.
                            @if ($itemRequest->date_retrieved)
                                <span class="block mt-1 text-[11px] text-emerald-800">Diambil pada
                                    {{ $itemRequest->date_retrieved->format('d M Y') }}.</span>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="pt-3 border-t border-slate-100">
                    <a href="{{ route('data-my-item-request') }}"
                        class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                        <i class="ri-arrow-left-line text-[18px]"></i>
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
