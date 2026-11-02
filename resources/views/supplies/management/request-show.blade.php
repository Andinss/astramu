@extends('layouts.layout')
@section('content')
    <x-page-header title="Detail Permintaan" description="Kelola permintaan barang persediaan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan', 'url' => route('data-supplie')],
            ['label' => 'Permintaan', 'url' => route('data-supply-request')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left: Detail -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Permintaan</h2>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $supplyRequest->statusColor() }}">
                        {{ $supplyRequest->statusLabel() }}
                    </span>
                </div>

                <div class="p-6">
                    <div class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Permintaan</span>
                            <span class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $supplyRequest->code }}</span>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">Rp {{ number_format((float) $supplyRequest->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Pemohon</dt>
                            <dd class="text-sm font-semibold text-slate-900">{{ $supplyRequest->user?->name ?? '-' }}</dd>
                            <dd class="text-xs text-slate-500 mt-0.5">{{ $supplyRequest->user?->code_user ?? '-' }}</dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Barang Diminta</dt>
                            <dd class="text-base font-bold text-slate-900">
                                {{ $supplyRequest->supply?->name ?? '-' }}
                                <span class="text-xs font-mono text-slate-500 font-normal ml-1">({{ $supplyRequest->supply?->code ?? '-' }})</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jumlah</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-stack-line text-slate-500 text-sm"></i>{{ $supplyRequest->quantity }} {{ $supplyRequest->unit }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Harga Saat Minta</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-money-cny-circle-line text-slate-500 text-sm"></i>
                                Rp {{ number_format((float) $supplyRequest->price_at_request, 0, ',', '.') }} / {{ $supplyRequest->unit }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Diajukan</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-slate-500 text-sm"></i>{{ $supplyRequest->created_at?->format('d F Y, H:i') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Diselesaikan Oleh</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-user-line text-slate-500 text-sm"></i>{{ $supplyRequest->approvedBy?->name ?? '-' }}
                            </dd>
                        </div>
                        @if ($supplyRequest->completed_at)
                            <div>
                                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Selesai</dt>
                                <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                    <i class="ri-checkbox-circle-line text-slate-500 text-sm"></i>{{ $supplyRequest->completed_at->format('d F Y, H:i') }}
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <!-- Right: Aksi -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50">
                    <h3 class="text-sm font-bold text-slate-900">Aksi</h3>
                </div>
                <div class="p-5 flex flex-col gap-3">

                    @if ($supplyRequest->status === 'Pending')
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-[12px] text-amber-800 flex items-start gap-2 mb-1">
                            <i class="ri-information-line text-[16px] mt-0.5"></i>
                            <span>Klik tombol di bawah jika barang sudah diserahkan ke pemohon. Stok akan otomatis berkurang.</span>
                        </div>
                        <form method="POST" action="{{ route('supply-request.complete', $supplyRequest) }}" class="w-full">
                            @csrf @method('PUT')
                            <button type="submit"
                                class="w-full h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                                <i class="ri-check-double-line text-[18px]"></i>
                                <span>Selesaikan & Ambil Barang</span>
                            </button>
                        </form>
                    @endif

                    @if ($supplyRequest->status === 'Completed')
                        <div class="text-center py-2">
                            <span class="text-[12px] text-slate-500">Permintaan sudah selesai.</span>
                        </div>
                    @endif

                    @if ($supplyRequest->status === 'Rejected')
                         <div class="text-center py-2">
                            <span class="text-[12px] text-slate-500">Permintaan ditolak.</span>
                        </div>
                    @endif

                    <a href="{{ route('data-supply-request') }}"
                        class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors">
                        Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection