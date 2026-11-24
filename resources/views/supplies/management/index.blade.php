@extends('layouts.layout')
@section('content')
    <x-page-header
        title="Persediaan"
        description="Kelola data persediaan barang untuk sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan'],
        ]"
    >
        <div class="flex items-center gap-2">
            @if (auth()->user()?->hasPermission('supplies.export'))
            <button type="button" data-modal-open="modal-export-supply"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                            <i class="ri-download-2-line text-[18px]"></i>
                            <span>Export</span>
                        </button>
            @endif
            <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
                href="{{ route('supplie.create') }}">
                <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                    <i class="ri-add-line"></i>
                </span>
                <span>Tambah Persediaan</span>
            </a>
        </div>
    </x-page-header>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Barang</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $supplies->count() }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-archive-2-line text-[14px]"></i>Item terdaftar
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-archive-2-line text-[24px]"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Stok</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">
                    {{ $supplies->sum(fn($s) => $s->availableStock()) }}
                </span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-stack-line text-[14px]"></i>Unit tersedia
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-stack-line text-[24px]"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Nilai</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">
                    Rp {{ number_format($supplies->sum(fn($s) => (float) $s->price), 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-money-cny-circle-line text-[14px]"></i>Nilai persediaan
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-money-cny-circle-line text-[24px]"></i>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Kategori</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">
                    {{ $supplies->pluck('category')->unique()->count() }}
                </span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-price-tag-3-line text-[14px]"></i>Jenis kategori
                </span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-price-tag-3-line text-[24px]"></i>
            </div>
        </div>
    </div>

    <!-- Table -->
    <table data-table data-search-placeholder="Cari kode barang, nama, atau kategori..."
        data-label="data persediaan" data-total-label="Persediaan" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE</th>
                <th class="py-3.5 px-5">NAMA BARANG</th>
                <th class="py-3.5 px-5">KATEGORI</th>
                <th class="py-3.5 px-5">STOK</th>
                <th class="py-3.5 px-5">HARGA</th>
                <th class="py-3.5 px-5">TANGGAL PEROLEHAN</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($supplies as $supply)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#{{ $supply->code }}</span>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $supply->name }}</span>
                            <span class="text-xs text-slate-500 font-normal">{{ $supply->brand ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">
                            {{ $supply->category }}</span>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $supply->quantity }} {{ $supply->unit }}
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $supply->formatted_price }}
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                        {{ $supply->acquired_at ? $supply->acquired_at->format('d M Y') : '-' }}
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Lihat Detail" href="{{ route('supplie.show', $supply) }}">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Ubah Persediaan" href="{{ route('supplie.edit', $supply) }}">
                                <i class="ri-edit-line text-[18px]"></i>
                            </a>
                            <button
                                class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Hapus" type="button" data-url="{{ route('supplie.destroy', $supply) }}"
                                data-confirm-message="Hapus persediaan ini beserta seluruh riwayat permintaannya?">
                                <i class="ri-delete-bin-line text-[18px]"></i>
                            </button>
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
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data persediaan</span>
                                <span class="text-[12px] text-slate-500">Data persediaan akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if (auth()->user()?->hasPermission('supplies.export'))
    <x-export-modal id="modal-export-supply" exportAction="{{ route('supplie.export') }}" printAction="{{ route('supplie.print') }}">
            <x-slot:exportFilters>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Kategori</label>
                    <select name="kategori"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Kategori</option>
                        @foreach (\App\Models\Supplie::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category') as $kategoriOption)
                            <option value="{{ $kategoriOption }}">{{ $kategoriOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1.5">
                        <label for="export-tanggal-awal-supply" class="text-xs font-semibold text-slate-600">Tanggal Awal</label>
                        <input id="export-tanggal-awal-supply" name="tanggal_awal" type="date"
                            class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label for="export-tanggal-akhir-supply" class="text-xs font-semibold text-slate-600">Tanggal Akhir</label>
                        <input id="export-tanggal-akhir-supply" name="tanggal_akhir" type="date"
                            class="w-full h-10 rounded-xl px-3 text-[13px] bg-white">
                    </div>
                </div>
            </x-slot:exportFilters>
        </x-export-modal>
    @endif
@endsection