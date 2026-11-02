@extends('layouts.layout')
@section('content')

<x-page-header title="Permintaan Saya" description="Kelola permintaan barang persediaan yang Anda ajukan."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('dashboard')],
        ['label' => 'Persediaan', 'url' => route('data-my-supply')],
        ['label' => 'Permintaan Saya'],
    ]">
    <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
        href="{{ route('data-my-supply') }}">
        <i class="ri-add-line text-[19px]"></i>
        <span>Tambah Permintaan</span>
    </a>
</x-page-header>

<!-- Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @php
        $countPending = $requests->where('status', 'Pending')->count();
        $countOngoing = $requests->where('status', 'Ongoing')->count();
        $countCompleted = $requests->where('status', 'Completed')->count();
        $countRejected = $requests->where('status', 'Rejected')->count();
    @endphp

    <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Menunggu</span>
            <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $countPending }}</span>
            <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-time-line text-[14px]"></i>Belum diproses
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
            <i class="ri-time-line text-[24px]"></i>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Diproses</span>
            <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $countOngoing }}</span>
            <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-loader-4-line text-[14px]"></i>Sedang diproses
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
            <i class="ri-loader-4-line text-[24px]"></i>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Selesai</span>
            <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $countCompleted }}</span>
            <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-checkbox-circle-line text-[14px]"></i>Sudah selesai
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
            <i class="ri-checkbox-circle-line text-[24px]"></i>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-rose-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Ditolak</span>
            <span class="text-2xl font-bold text-rose-700 tracking-tight">{{ $countRejected }}</span>
            <span class="text-[11px] text-rose-600 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-close-circle-line text-[14px]"></i>Tidak disetujui
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 border border-rose-200">
            <i class="ri-close-circle-line text-[24px]"></i>
        </div>
    </div>
</div>

<!-- Table -->
<table data-table data-search-placeholder="Cari kode permintaan atau nama barang..."
    data-label="permintaan saya" data-total-label="Permintaan" data-page-size="10" data-page-sizes="10,25,50,100"
    class="w-full text-left border-collapse">
    <thead>
        <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
            <th class="py-3.5 px-5">KODE</th>
            <th class="py-3.5 px-5">BARANG</th>
            <th class="py-3.5 px-5">JUMLAH</th>
            <th class="py-3.5 px-5">TOTAL</th>
            <th class="py-3.5 px-5">TANGGAL</th>
            <th class="py-3.5 px-5 text-center">STATUS</th>
            <th class="py-3.5 px-5 text-right w-20">AKSI</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
        @forelse ($requests as $req)
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#{{ $req->code }}</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">{{ $req->supply?->name ?? '-' }}</span>
                        <span class="text-xs text-slate-500 font-normal">{{ $req->supply?->code ?? '-' }}</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    {{ $req->quantity }} {{ $req->unit }}
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                    Rp {{ number_format((float) $req->total_price, 0, ',', '.') }}
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                    {{ $req->created_at?->format('d M Y') }}
                </td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $req->statusColor() }}">
                        {{ $req->statusLabel() }}
                    </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <a href="{{ route('my-supply-request.show', $req) }}"
                        class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                        title="Lihat Detail">
                        <i class="ri-eye-line text-[18px]"></i>
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="py-16 px-5">
                    <div class="flex flex-col items-center justify-center text-center gap-3">
                        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                            <i class="ri-file-list-3-line text-[32px] text-slate-400"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[14px] font-semibold text-slate-900">Belum ada permintaan</span>
                            <span class="text-[12px] text-slate-500">Permintaan Anda akan muncul di sini setelah diajukan.</span>
                        </div>
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection