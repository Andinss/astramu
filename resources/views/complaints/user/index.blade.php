@extends('layouts.layout')
@section('content')
    <x-page-header title="Pengaduan Saya" description="Kelola laporan kerusakan sarana dan prasarana Anda."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengaduan Saya']]">
        <a href="{{ route('my-complaint.create') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99] inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                <i class="ri-add-line"></i>
            </span>
            <span>Buat Pengaduan</span>
        </a>
    </x-page-header>

    <!-- Stat Cards -->
    @php
        $totalComplaints = $complaints->count();
        $pendingComplaints = $complaints->where('status', 'Pending')->count();
        $ongoingComplaints = $complaints->where('status', 'In Progress')->count();
        $completedComplaints = $complaints->where('status', 'Completed')->count();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Pengaduan</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalComplaints }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-chat-3-line text-[14px]"></i>Semua laporan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-chat-3-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Pending -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Menunggu</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $pendingComplaints }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-time-line text-[14px]"></i>Belum diproses
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-time-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: In Progress -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Diproses</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $ongoingComplaints }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-loader-4-line text-[14px]"></i>Sedang dikerjakan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-loader-4-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Completed -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Selesai</span>
                <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $completedComplaints }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-checkbox-circle-line text-[14px]"></i>Tuntas
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-checkbox-circle-line text-[24px]"></i>
            </div>
        </div>
    </div>

    <table data-table data-search-placeholder="Cari kode atau ruangan..." data-label="data pengaduan" data-page-size="10" class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE</th>
                <th class="py-3.5 px-5">RUANGAN</th>
                <th class="py-3.5 px-5">PESAN ANDA</th>
                <th class="py-3.5 px-5">TANGGAL</th>
                <th class="py-3.5 px-5 text-center">STATUS</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($complaints as $complaint)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#{{ $complaint->code }}</span>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $complaint->room?->name_building ?? '-' }}</span>
                            <span class="text-xs text-slate-500 font-normal">{{ $complaint->unit?->name ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5"><span class="line-clamp-2 text-slate-600">{{ $complaint->message_user }}</span></td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">{{ $complaint->created_at?->format('d M Y') ?? '-' }}</td>
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        @php
                            $statusStyle = match ($complaint->status) {
                                'Pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                                'In Progress' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Rejected' => 'bg-red-50 text-red-700 border-red-200',
                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusStyle }}">{{ $complaint->status }}</span>
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <!-- Tombol Lihat Detail -->
                            <a href="{{ route('my-complaint.show', $complaint) }}" class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex" title="Lihat Detail">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>

                            <!-- Tombol Hapus (Hanya jika Pending / Rejected) -->
                            @if (in_array($complaint->status, ['Pending', 'Rejected']))
                                <button type="button" 
                                    class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors" 
                                    title="Hapus Pengaduan" 
                                    data-url="{{ route('my-complaint.destroy', $complaint) }}" 
                                    data-confirm-message="Hapus pengaduan ini beserta seluruh riwayat balasannya?">
                                    <i class="ri-delete-bin-line text-[18px]"></i>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-chat-3-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data pengaduan</span>
                                <span class="text-[12px] text-slate-500">Data pengaduan akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection