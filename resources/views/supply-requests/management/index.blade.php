@extends('layouts.layout')

@section('content')

<x-page-header title="Permintaan Persediaan" description="Kelola permintaan barang persediaan dari pengguna."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('dashboard')],
        ['label' => 'Persediaan', 'url' => route('data-supplie')],
        ['label' => 'Permintaan'],
    ]">
    @if (auth()->user()?->hasPermission('supplies.export'))
    <button type="button" data-modal-open="modal-export-supply-request"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
            <i class="ri-download-2-line text-[18px]"></i>
            <span>Export</span>
        </button>
    @endif
</x-page-header>

<!-- Stat Cards -->
@php
    $countPending = $requests->where('status', 'Pending')->count();
    $countCompleted = $requests->where('status', 'Completed')->count();
    $totalRequests = $requests->count();
    $totalQty = $requests->sum('quantity');
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Card 1: Menunggu -->
    <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Menunggu</span>
            <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $countPending }}</span>
            <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-time-line text-[14px]"></i>Perlu diproses
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
            <i class="ri-time-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 2: Selesai -->
    <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Selesai</span>
            <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $countCompleted }}</span>
            <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-checkbox-circle-line text-[14px]"></i>Tuntas
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
            <i class="ri-checkbox-circle-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 3: Total Permintaan -->
    <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Total Permintaan</span>
            <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalRequests }}</span>
            <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-file-list-3-line text-[14px]"></i>Seluruh data
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
            <i class="ri-file-list-3-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 4: Barang Diminta -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Barang Diminta</span>
            <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $totalQty }}</span>
            <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                <i class="ri-stack-line text-[14px]"></i>Total kuantitas
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
            <i class="ri-stack-line text-[24px]"></i>
        </div>
    </div>
</div>

<!-- Table -->
<table data-table data-search-placeholder="Cari kode, pemohon, atau barang..."
    data-label="permintaan persediaan" data-total-label="Permintaan" data-page-size="10" data-page-sizes="10,25,50,100"
    class="w-full text-left border-collapse">
    <thead>
        <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
            <th class="py-3.5 px-5">KODE</th>
            <th class="py-3.5 px-5">PEMOHON</th>
            <th class="py-3.5 px-5">BARANG</th>
            <th class="py-3.5 px-5">JUMLAH</th>
            <th class="py-3.5 px-5">TANGGAL</th>
            <th class="py-3.5 px-5 text-center">STATUS</th>
            <th class="py-3.5 px-5 text-right w-20">AKSI</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
        @forelse ($requests as $req)
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-slate-900 bg-yellow-400">#{{ $req->code }}</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">{{ $req->user?->name ?? '-' }}</span>
                        <span class="text-xs text-slate-500 font-normal">{{ $req->user?->code_user ?? '-' }}</span>
                    </div>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">{{ $req->supply?->name ?? '-' }}</span>
                        <span class="text-xs text-slate-500 font-mono">{{ $req->supply?->code ?? '-' }}</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">{{ $req->quantity }} {{ $req->unit }}</td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">{{ $req->created_at?->format('d M Y') }}</td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $req->statusColor() }}">{{ $req->statusLabel() }}</span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <a href="{{ route('supply-request.show', $req) }}"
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
                            <span class="text-[12px] text-slate-500">Permintaan user akan muncul di sini.</span>
                        </div>
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@if (auth()->user()?->hasPermission('supplies.export'))
<x-export-modal id="modal-export-supply-request" exportAction="{{ route('supply-request.export') }}" printAction="{{ route('supply-request.print') }}">
    <x-slot:exportFilters>
        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-slate-600">Status</label>
            <select name="status"
                class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                <option value="">Semua Status</option>
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
                <option value="Rejected">Rejected</option>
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
        <div class="grid grid-cols-2 gap-3">
            <div class="flex flex-col gap-1.5">
                <label for="export-tanggal-awal-supply-request" class="text-xs font-semibold text-slate-600">Tanggal Awal</label>
                <input id="export-tanggal-awal-supply-request" name="tanggal_awal" type="date"
                    class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
            </div>
            <div class="flex flex-col gap-1.5">
                <label for="export-tanggal-akhir-supply-request" class="text-xs font-semibold text-slate-600">Tanggal Akhir</label>
                <input id="export-tanggal-akhir-supply-request" name="tanggal_akhir" type="date"
                    class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
            </div>
        </div>
    </x-slot:exportFilters>
</x-export-modal>
@endif
@endsection