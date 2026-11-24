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

    <table data-table data-search-placeholder="Cari kode, pelapor, atau ruangan..." data-label="Pengaduan"
        data-page-size="10" class="w-full text-left border-collapse">
        @include('components.complaints.management.table')
    </table>
 

    @if (auth()->user()?->hasPermission('complaints.export'))
    <x-export-modal id="modal-export-complaint" :uiOnly="true">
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
