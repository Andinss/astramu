@extends('layouts.layout')
@section('content')
    <x-page-header title="Inventaris" description="Kelola inventaris barang, permintaan di sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Inventaris', 'url' => route('data-inventory')],
        ]">
        <div class="flex items-center gap-2">
            @if (auth()->user()?->hasPermission('inventories.export'))
            <button type="button" data-modal-open="modal-export-inventory"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                            <i class="ri-download-2-line text-[18px]"></i>
                            <span>Export</span>
                        </button>
            @endif
            <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
                href="{{ route('inventory.create') }}">
                <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                    <i class="ri-add-line"></i>
                </span>

                <span>Tambah Inventaris</span>
            </a>
        </div>
    </x-page-header>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Aset -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Aset</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $inventories->count() }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-archive-2-line text-[14px]"></i>Item terdaftar
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-archive-2-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Kondisi Baik -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Kondisi Baik</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">
                    {{ $inventories->where('condition', 'baik')->count() }}
                </span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-shield-check-line text-[14px]"></i>Siap pakai
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-shield-check-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Perlu Perbaikan -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Perlu Perbaikan</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">
                    {{ $inventories->whereIn('condition', ['rusak_ringan', 'rusak_berat'])->count() }}
                </span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-tools-line text-[14px]"></i>Rusak ringan/berat
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-tools-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Total Nilai -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Nilai Aset</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">
                    Rp {{ number_format($inventories->sum('price'), 0, ',', '.') }}
                </span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-money-cny-circle-line text-[14px]"></i>Nilai perolehan
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-money-cny-circle-line text-[24px]"></i>
            </div>
        </div>
    </div>

    <!-- Table -->
    <table data-table data-search-placeholder="Cari kode aset, nama, atau kategori..."
        data-label="data inventaris" data-total-label="Inventaris" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr
                class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE ASET</th>
                <th class="py-3.5 px-5">NAMA ASET</th>
                <th class="py-3.5 px-5">STOK</th>
                <th class="py-3.5 px-5">KATEGORI</th>
                <th class="py-3.5 px-5">LOKASI</th>
                <th class="py-3.5 px-5">NILAI</th>
                <th class="py-3.5 px-5 text-center">KONDISI</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($inventories as $inventory)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#{{ $inventory->code }}</span>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $inventory->name }}</span>
                            <span class="text-xs text-slate-500 font-normal">{{ $inventory->brand ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $inventory->quantity }} {{ $inventory->unit ?? '-' }}
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="px-2.5 capitalize py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">
                            {{ $inventory->category }}</span>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $inventory->room?->name ?? '-' }}
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        Rp {{ number_format($inventory->price, 0, ',', '.') }}
                    </td>
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        @if ($inventory->condition === 'baik')
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                Baik
                            </span>
                        @elseif ($inventory->condition === 'rusak_ringan')
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                                Rusak Ringan
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                Rusak Berat
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Lihat Detail" href="{{ route('inventory.show', $inventory) }}">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Ubah Inventaris" href="{{ route('inventory.edit', $inventory) }}">
                                <i class="ri-edit-line text-[18px]"></i>
                            </a>
                            <button
                                class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Hapus" type="button" data-url="{{ route('inventory.destroy', $inventory) }}"
                                data-confirm-message="Hapus inventaris ini beserta seluruh data terkait?">
                                <i class="ri-delete-bin-line text-[18px]"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-16 px-5">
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

    @if (auth()->user()?->hasPermission('inventories.export'))
    <x-export-modal id="modal-export-inventory" exportAction="{{ route('inventory.export') }}" printAction="{{ route('inventory.print') }}">
            <x-slot:exportFilters>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Kategori</label>
                    <select name="kategori"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Kategori</option>
                        <option value="elektronik">Peralatan Elektronik &amp; IT</option>
                        <option value="furnitur">Furnitur &amp; Meubelair Kampus</option>
                        <option value="laboratorium">Sarana Laboratorium &amp; Riset</option>
                        <option value="kendaraan">Kendaraan Operasional Dinas</option>
                        <option value="utilitas">Mesin, HVAC &amp; Utilitas Bangunan</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Lokasi</label>
                    <select name="lokasi"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Lokasi</option>
                        @foreach (\App\Models\Room::orderBy('code')->get() as $roomOption)
                            <option value="{{ $roomOption->code }}">{{ $roomOption->code }} — {{ $roomOption->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-slate-600">Kondisi</label>
                    <select name="kondisi"
                        class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px] bg-white">
                        <option value="">Semua Kondisi</option>
                        <option value="baik">Baik</option>
                        <option value="rusak_ringan">Rusak Ringan</option>
                        <option value="rusak_berat">Rusak Berat</option>
                    </select>
                </div>
            </x-slot:exportFilters>
        </x-export-modal>
    @endif
@endsection