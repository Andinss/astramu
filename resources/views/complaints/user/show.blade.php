@extends('layouts.layout')
@section('content')
    <x-page-header title="Detail Pengaduan" description="Status dan tanggapan dari laporan Anda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Pengaduan Saya', 'url' => route('data-my-complaint')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            
            <!-- Card Informasi Pengaduan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Pengaduan</h2>
                    </div>
                    <span class="font-mono text-xs text-slate-500 bg-white px-2 py-1 border border-slate-200 rounded">
                        #{{ $complaint->code }}
                    </span>
                </div>

                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6 mb-6">
                        <!-- Pelapor -->
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Pelapor</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-user-line text-slate-500 text-sm"></i>{{ $complaint->user?->name ?? '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Lapor</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-slate-500 text-sm"></i>{{ $complaint->created_at?->format('d F Y, H:i') ?? '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Unit / Lembaga</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-building-2-line text-slate-500 text-sm"></i>{{ $complaint->unit?->name ?? '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Ruangan</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-door-line text-slate-500 text-sm"></i>{{ $complaint->room?->name_building ?? '-' }}
                            </dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Status Saat Ini</dt>
                            <dd class="mt-1">
                                @php
                                    $statusStyle = match ($complaint->status) {
                                        'Pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'In Progress' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Rejected' => 'bg-red-50 text-red-700 border-red-200',
                                        default => 'bg-slate-100 text-slate-600 border-slate-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusStyle }}">
                                    {{ $complaint->status }}
                                </span>
                            </dd>
                        </div>
                    </dl>

                    <!-- Pesan & Foto User -->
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
                                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-2">Pesan Anda:</span>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-sm text-slate-700 leading-relaxed flex-1 overflow-y-auto">
                                    {{ $complaint->message_user }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            
            <!-- Card Informasi Tambahan (Balasan Admin) -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Informasi Tambahan</h3>
                    <i class="ri-customer-service-2-line text-blue-600 text-lg"></i>
                </div>

                @if ($complaint->message_admin || $complaint->image_response)
                    <!-- Tampilan Jika Admin Sudah Membalas -->
                    <div class="flex flex-col gap-4">
                        
                        @if ($complaint->status === 'Rejected')
                            <div class="bg-red-50 border border-red-200 rounded-xl p-3.5 flex items-start gap-3">
                                <i class="ri-error-warning-line text-red-600 mt-0.5"></i>
                                <div class="text-[12px] text-red-900 leading-relaxed">
                                    <strong class="font-semibold block mb-0.5">Pengaduan Ditolak</strong>
                                    Laporan ini ditolak oleh pihak Sarpras.
                                </div>
                            </div>
                        @endif

                        <div>
                            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-1.5">Catatan Admin:</span>
                            <div class="bg-blue-50 border border-blue-100 rounded-xl p-3.5 text-sm text-blue-900 leading-relaxed">
                                {{ $complaint->message_admin }}
                            </div>
                        </div>

                        @if ($complaint->image_response)
                            <div>
                                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-1.5">Foto Perbaikan:</span>
                                <div class="relative w-full h-40 bg-slate-100 rounded-xl overflow-hidden border border-slate-200">
                                    <img class="w-full h-full object-cover cursor-pointer hover:scale-105 transition-transform" 
                                        src="{{ asset('storage/' . $complaint->image_response) }}" 
                                        onclick="window.open(this.src, '_blank')"
                                        title="Klik untuk memperbesar">
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <!-- Tampilan Jika Admin Belum Membalas (Empty State) -->
                    <div class="flex flex-col items-center justify-center py-8 text-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-slate-50 flex items-center justify-center border border-slate-100">
                            <i class="ri-chat-off-line text-[24px] text-slate-400"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[13px] font-semibold text-slate-800">Belum ada tindak lanjut</span>
                            <span class="text-[11px] text-slate-500 leading-relaxed mt-1">Admin Sarpras belum memberikan catatan atau bukti perbaikan untuk laporan ini.</span>
                        </div>
                    </div>
                @endif
                
                <div class="mt-6 pt-4 border-t border-slate-100">
                    <a href="{{ route('data-my-complaint') }}" class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                        <i class="ri-arrow-left-line text-[18px]"></i>
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection