@extends('layouts.layout')
@section('content')
    <x-page-header title="Detail Permintaan" description="Informasi lengkap permintaan barang persediaan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan', 'url' => route('data-my-supply')],
            ['label' => 'Permintaan Saya', 'url' => route('data-my-supply-request')],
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
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Diproses Oleh</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-user-line text-slate-500 text-sm"></i>{{ $supplyRequest->approvedBy?->name ?? '-' }}
                            </dd>
                        </div>
                        @if ($supplyRequest->processed_at)
                            <div>
                                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Diproses</dt>
                                <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                    <i class="ri-time-line text-slate-500 text-sm"></i>{{ $supplyRequest->processed_at->format('d F Y, H:i') }}
                                </dd>
                            </div>
                        @endif
                        @if ($supplyRequest->completed_at)
                            <div>
                                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Selesai</dt>
                                <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                    <i class="ri-checkbox-circle-line text-slate-500 text-sm"></i>{{ $supplyRequest->completed_at->format('d F Y, H:i') }}
                                </dd>
                            </div>
                        @endif

                        @if ($supplyRequest->reason)
                            <div class="md:col-span-2">
                                <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Catatan / Alasan</dt>
                                <dd class="text-sm text-slate-700 bg-rose-50 border border-rose-200 rounded-xl p-3 leading-relaxed">
                                    {{ $supplyRequest->reason }}
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <!-- Right: Timeline Status -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50">
                    <h3 class="text-sm font-bold text-slate-900">Status Permintaan</h3>
                </div>
                <div class="p-5">
                    <ol class="relative border-l border-slate-200 ml-2 flex flex-col gap-5">
                        {{-- Step 1: Diajukan --}}
                        <li class="ml-4">
                            <span class="absolute -left-[9px] w-[18px] h-[18px] rounded-full bg-emerald-500 flex items-center justify-center ring-4 ring-white">
                                <i class="ri-check-line text-white text-[10px]"></i>
                            </span>
                            <div class="flex flex-col">
                                <span class="text-[13px] font-semibold text-slate-900">Diajukan</span>
                                <span class="text-[11px] text-slate-500">{{ $supplyRequest->created_at?->format('d M Y, H:i') }}</span>
                            </div>
                        </li>

                        {{-- Step 2: Diproses --}}
                        @php
                            $isProcessed = in_array($supplyRequest->status, ['Ongoing', 'Completed']);
                            $isRejected = $supplyRequest->status === 'Rejected';
                        @endphp
                        <li class="ml-4">
                            <span class="absolute -left-[9px] w-[18px] h-[18px] rounded-full flex items-center justify-center ring-4 ring-white
                                {{ $isRejected ? 'bg-rose-500' : ($isProcessed ? 'bg-emerald-500' : 'bg-slate-300') }}">
                                @if ($isRejected)
                                    <i class="ri-close-line text-white text-[10px]"></i>
                                @elseif ($isProcessed)
                                    <i class="ri-check-line text-white text-[10px]"></i>
                                @else
                                    <span class="w-2 h-2 rounded-full bg-white"></span>
                                @endif
                            </span>
                            <div class="flex flex-col">
                                <span class="text-[13px] font-semibold {{ $isRejected ? 'text-rose-700' : ($isProcessed ? 'text-slate-900' : 'text-slate-400') }}">
                                    {{ $isRejected ? 'Ditolak' : 'Diproses Admin' }}
                                </span>
                                <span class="text-[11px] text-slate-500">
                                    @if ($isRejected)
                                        {{ $supplyRequest->processed_at?->format('d M Y, H:i') ?? 'Ditolak' }}
                                    @elseif ($isProcessed)
                                        {{ $supplyRequest->processed_at?->format('d M Y, H:i') }}
                                    @else
                                        Menunggu verifikasi admin
                                    @endif
                                </span>
                            </div>
                        </li>

                        {{-- Step 3: Selesai --}}
                        <li class="ml-4">
                            <span class="absolute -left-[9px] w-[18px] h-[18px] rounded-full flex items-center justify-center ring-4 ring-white
                                {{ $supplyRequest->status === 'Completed' ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                @if ($supplyRequest->status === 'Completed')
                                    <i class="ri-check-line text-white text-[10px]"></i>
                                @else
                                    <span class="w-2 h-2 rounded-full bg-white"></span>
                                @endif
                            </span>
                            <div class="flex flex-col">
                                <span class="text-[13px] font-semibold {{ $supplyRequest->status === 'Completed' ? 'text-slate-900' : 'text-slate-400' }}">
                                    Selesai
                                </span>
                                <span class="text-[11px] text-slate-500">
                                    {{ $supplyRequest->completed_at?->format('d M Y, H:i') ?? 'Belum selesai' }}
                                </span>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection