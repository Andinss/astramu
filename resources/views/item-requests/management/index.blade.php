@extends('layouts.layout')
   @section('content')
       <x-page-header title="Pengajuan Pengadaan"
           description="Kelola pengajuan kebutuhan barang hingga proses persetujuan pengadaan." :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengajuan Pengadaan']]">
            @if (auth()->user()?->hasPermission('item-requests.export'))
                <button type="button" data-modal-open="modal-export-item-request"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                    <i class="ri-download-2-line text-[18px]"></i>
                    <span>Export</span>
                </button>
            @endif
        </x-page-header>

    <!-- Stat Cards -->
    @php
        $totalRequests = $itemRequests->count();
        $pendingStep1 = $itemRequests->where('status', 'Pending')->count();
        $pendingStep2 = $itemRequests->where('status', 'Approved')->count();
        $completedRequests = $itemRequests->where('status', 'Completed')->count();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Pengajuan -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Pengajuan</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalRequests }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-file-list-3-line text-[14px]"></i>Semua pengajuan masuk
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-file-list-3-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Menunggu ACC Tahap 1 -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Menunggu ACC Tahap 1</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $pendingStep1 }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-time-line text-[14px]"></i>Perlu review tahap 1
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-time-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Menunggu ACC Tahap 2 -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Menunggu ACC Tahap 2</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $pendingStep2 }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-shield-check-line text-[14px]"></i>Perlu review tahap 2
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-shield-check-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Selesai -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Selesai</span>
                <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $completedRequests }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-checkbox-circle-line text-[14px]"></i>Sudah diterima pemohon
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-checkbox-circle-line text-[24px]"></i>
            </div>
        </div>
    </div>

    <table data-table data-search-placeholder="Cari kode pengajuan, nama pemohon ..."
        data-label="data pengajuan" data-total-label="Pengajuan" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr
                class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                    <th class="py-3.5 px-5">KODE</th>
                    <th class="py-3.5 px-5">UNIT / PEMOHON</th>
                    <th class="py-3.5 px-5">TANGGAL</th>
                    <th class="py-3.5 px-5 text-center">STATUS</th>
                    <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            <!-- Row 1 -->
                  @forelse ($itemRequests as $itemRequest)
                   <tr class="hover:bg-slate-50/60 transition-colors">
                       <!-- Kode -->
                       <td class="py-3.5 px-5 whitespace-nowrap">
                           <span
                               class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">
                               #{{ $itemRequest->code }}
                           </span>
                       </td>

                       <!-- Unit / Lembaga -->
                       <td class="py-3.5 px-5">
                           <div class="flex flex-col">
                               <span class="font-semibold text-slate-900 leading-snug">
                                   {{ $itemRequest->unit?->name ?? '-' }}
                               </span>
                               <span class="text-xs text-slate-500 font-normal">
                                   {{ $itemRequest->functional }}
                               </span>
                           </div>
                       </td>
                       <!-- Tanggal Pengajuan -->
                       <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                           {{ $itemRequest->date_request?->format('d M Y') ?? '-' }}
                       </td>
                       <!-- Status -->
                       <td class="py-3.5 px-5 text-center whitespace-nowrap">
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
                           <span
                               class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $itemRequest->statusColor() }}">
                               {{ $itemRequest->statusLabel() }}
                           </span>
                       </td>

                       <!-- Aksi -->
                       <td class="py-3.5 px-5 text-right whitespace-nowrap">
                           <div class="inline-flex items-center gap-1 justify-end">
                               <!-- Lihat Detail -->
                               <a href="{{ route('item-request.show', $itemRequest) }}"
                                   class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                   title="Lihat Detail">
                                   <i class="ri-eye-line text-[18px]"></i>
                               </a>

                           </div>
                       </td>
                   </tr>

               @empty
                 <tr>
                    <td colspan="7" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data inventaris</span>
                                <span class="text-[12px] text-slate-500">Data inventaris akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
               @endforelse
        </tbody>
    </table>

    @if (auth()->user()?->hasPermission('item-requests.export'))
    <x-export-modal id="modal-export-item-request" exportAction="{{ route('item-request.export') }}" printAction="{{ route('item-request.print') }}">
            <x-slot:exportFilters>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Status</label>
                    <select name="status"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Status</option>
                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Rejected">Rejected</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Unit</label>
                    <select name="unit"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Unit</option>
                        @foreach (\App\Models\Unit::orderBy('name')->pluck('name') as $unitOption)
                            <option value="{{ $unitOption }}">{{ $unitOption }}</option>
                        @endforeach
                    </select>
                </div>
            </x-slot:exportFilters>
        </x-export-modal>
    @endif
   @endsection
