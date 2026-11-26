@extends('layouts.layout')
@section('content')
    <x-page-header title="Pengaduan Sarana & Prasarana" description="Kelola pengaduan fasilitas dari seluruh unit."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengaduan']]">
        @if (auth()->user()?->hasPermission('complaints.export'))
            <button type="button" data-modal-open="modal-export-complaint"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                <i class="ri-download-2-line text-[18px]"></i>
                <span>Export</span>
            </button>
        @endif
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

    <table data-table data-search-placeholder="Cari kode, pelapor, atau ruangan..." data-label="Pengaduan"
        data-page-size="10" class="w-full text-left border-collapse">
        @include('components.complaints.management.table')
    </table>

    @if (auth()->user()?->hasPermission('complaints.export'))
    <x-export-modal id="modal-export-complaint" exportAction="{{ route('complaint.export') }}" printAction="{{ route('complaint.print') }}">
            <x-slot:exportFilters>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Status</label>
                    <select name="status"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Status</option>
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                        <option value="Rejected">Rejected</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Ruangan</label>
                    <select name="ruangan"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Ruangan</option>
                        @foreach (\App\Models\Room::orderBy('code')->get() as $roomOption)
                            <option value="{{ $roomOption->code }}">{{ $roomOption->code }} — {{ $roomOption->name }}</option>
                        @endforeach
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
