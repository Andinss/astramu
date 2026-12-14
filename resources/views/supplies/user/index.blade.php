@extends('layouts.layout')
@section('content')

<x-page-header title="Persediaan Barang" description="Daftar barang persediaan yang dapat Anda minta."
    :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('dashboard')],
        ['label' => 'Persediaan'],
    ]">
    <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
        href="{{ route('my-supply-request.index') }}">
        <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
            <i class="ri-history-line"></i>
        </span>
        <span>Riwayat Saya</span>
    </a>
</x-page-header>

@php
    $totalBarang = $supplies->count();
    $totalStok = $supplies->sum(fn($s) => $s->availableStock());
    $totalTersedia = $supplies->filter(fn($s) => $s->availableStock() > 0)->count();
    $totalHabis = $supplies->filter(fn($s) => $s->availableStock() <= 0)->count();
@endphp

<!-- Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Card 1: Total Barang -->
    <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Total Barang</span>
            <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalBarang }}</span>
            <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-archive-2-line text-[14px]"></i>Item terdaftar
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
            <i class="ri-archive-2-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 2: Total Stok -->
    <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Total Stok</span>
            <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $totalStok }}</span>
            <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-stack-line text-[14px]"></i>Unit tersedia
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
            <i class="ri-stack-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 3: Barang Tersedia -->
    <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Barang Tersedia</span>
            <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $totalTersedia }}</span>
            <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-checkbox-circle-line text-[14px]"></i>Siap diminta
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
            <i class="ri-checkbox-circle-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 4: Barang Habis -->
    <div class="bg-white rounded-xl border border-rose-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Barang Habis</span>
            <span class="text-2xl font-bold text-rose-700 tracking-tight">{{ $totalHabis }}</span>
            <span class="text-[11px] text-rose-600 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-close-circle-line text-[14px]"></i>Tidak ada stok
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 border border-rose-200">
            <i class="ri-close-circle-line text-[24px]"></i>
        </div>
    </div>
</div>

<!-- Toolbar: Search & Filter -->
<div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-4 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="flex flex-1 items-center gap-3">
        <div class="relative flex-1 max-w-md">
            <i class="ri-search-2-line absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-[19px] text-slate-400"></i>
            <input id="searchSupply"
                class="w-full h-10 pl-10 pr-4 bg-slate-50 text-slate-800 rounded-xl border border-slate-200 placeholder:text-slate-400 text-sm focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all font-medium"
                placeholder="Cari nama barang, kode, kategori..." type="text">
        </div>
    </div>

    <div class="flex items-center gap-2 text-sm text-slate-600 font-medium self-start md:self-auto shrink-0">
        <span class="w-2 h-2 rounded-full bg-amber-500 inline-block"></span>
        <span>Total: <strong class="text-slate-900 font-semibold">{{ $supplies->count() }} Barang</strong></span>
    </div>
</div>

<!-- Grid Item Cards -->
<div id="supplyGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

    @forelse ($supplies as $supply)
        @php
            $stock = $supply->availableStock();
            $hasStock = $stock > 0;
        @endphp
        <div class="supply-card bg-white rounded-xl border border-slate-200/80 hover:border-slate-300 hover:shadow-sm transition-all p-4 flex flex-col justify-between group"
             data-search="{{ strtolower($supply->name . ' ' . $supply->code . ' ' . $supply->category) }}">

            <div>
                <!-- Image -->
                <div class="relative w-full h-40 bg-slate-50 rounded-lg overflow-hidden flex items-center justify-center p-3 mb-3 border border-slate-100">
                    @if ($supply->image_supply)
                        <img alt="{{ $supply->name }}"
                            class="w-full h-full object-contain transition-transform duration-200 group-hover:scale-105"
                            src="{{ Str::startsWith($supply->image_supply, 'http') ? $supply->image_supply : asset('storage/' . $supply->image_supply) }}">
                    @else
                        <div class="flex flex-col items-center justify-center text-slate-400">
                            <i class="ri-image-2-line text-[40px]"></i>
                            <span class="text-[11px] mt-1">Tanpa foto</span>
                        </div>
                    @endif

                    @if ($hasStock)
                        <span class="absolute top-2.5 right-2.5 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-medium bg-white/90 text-emerald-700 shadow-sm border border-slate-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>Tersedia
                        </span>
                    @else
                        <span class="absolute top-2.5 right-2.5 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-medium bg-white/90 text-rose-700 shadow-sm border border-slate-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>Habis
                        </span>
                    @endif
                </div>

                <!-- Category + Code -->
                <div class="flex items-center justify-between gap-2 mb-1">
                    <span class="text-[11px] font-medium text-slate-400 uppercase tracking-wider truncate">{{ $supply->category }}</span>
                    <span class=" text-slate-400 text-[11px] shrink-0">{{ $supply->code }}</span>
                </div>

                <!-- Name -->
                <h3 class="text-sm font-semibold text-slate-800 line-clamp-1 group-hover:text-blue-600 transition-colors"
                    title="{{ $supply->name }}">{{ $supply->name }}</h3>

                <!-- Price + Stock -->
                <div class="flex items-baseline justify-between mt-2 pt-2 border-t border-slate-100">
                    <div>
                        <span class="text-sm font-bold text-slate-900">{{ $supply->formatted_price }}</span>
                        <span class="text-xs text-slate-400 font-normal">/ {{ $supply->unit }}</span>
                    </div>
                    <span class="text-xs font-medium text-slate-600 bg-slate-50 border border-slate-200 px-2 py-0.5 rounded-md">
                        Sisa: {{ $stock }} {{ $supply->unit }}
                    </span>
                </div>

                <!-- Brand/Lokasi -->
                <div class="flex items-center gap-1.5 text-xs text-slate-400 mt-2">
                    <i class="ri-price-tag-2-line text-[15px]"></i>
                    <span class="truncate">{{ $supply->brand ?? '-' }}</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100">
                <a href="{{ route('my-supply.show', $supply) }}"
                   class="flex-1 py-1.5 px-3 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors text-center">
                    Detail
                </a>

                @if ($hasStock)
                    <button type="button"
                        class="btn-minta flex-1 py-1.5 px-3 rounded-lg text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 transition-colors inline-flex items-center justify-center gap-1 shadow-sm"
                        data-id="{{ $supply->id }}"
                        data-code="{{ $supply->code }}"
                        data-name="{{ $supply->name }}"
                        data-unit="{{ $supply->unit }}"
                        data-stock="{{ $stock }}"
                        data-price="{{ $supply->formatted_price }}"
                        data-action="{{ route('my-supply.request', $supply) }}">
                        <i class="ri-add-line text-[15px]"></i>
                        <span>Minta</span>
                    </button>
                @else
                    <button type="button" disabled
                        class="flex-1 py-1.5 px-3 rounded-lg text-xs font-semibold text-slate-400 bg-slate-100 border border-slate-200 cursor-not-allowed inline-flex items-center justify-center gap-1">
                        <i class="ri-forbid-line text-[15px]"></i>
                        <span>Habis</span>
                    </button>
                @endif
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-xl border border-slate-200 p-10 flex flex-col items-center justify-center text-center gap-3">
            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-[14px] font-semibold text-slate-900">Belum ada data persediaan</span>
                <span class="text-[12px] text-slate-500">Data barang persediaan akan muncul di sini setelah ditambahkan admin.</span>
            </div>
        </div>
    @endforelse
</div>

<!-- Empty state untuk hasil search kosong -->
<div id="emptySearch" class="hidden col-span-full bg-white rounded-xl border border-slate-200 p-10 flex-col items-center justify-center text-center gap-3 mt-5">
    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
        <i class="ri-search-line text-[32px] text-slate-400"></i>
    </div>
    <span class="text-[13px] text-slate-500">Tidak ada barang yang cocok dengan pencarian.</span>
</div>

<!-- Modal Minta -->
<div id="mintaModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" id="mintaOverlay"></div>

    <div class="relative bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                <h2 class="text-[15px] font-bold text-slate-900">Ajukan Permintaan</h2>
            </div>
            <button type="button" id="mintaClose" class="text-slate-400 hover:text-slate-700 transition-colors">
                <i class="ri-close-line text-[20px]"></i>
            </button>
        </div>

        <form id="mintaForm" method="POST" class="p-6 flex flex-col gap-4">
            @csrf

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 flex flex-col gap-1">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Barang</span>
                <span class="text-[14px] font-bold text-slate-900" id="modalName">-</span>
                <div class="flex items-center justify-between mt-1 text-[12px]">
                    <span class="text-slate-500">Kode: <span class="font-mono text-slate-700" id="modalCode">-</span></span>
                    <span class="text-slate-500">Sisa: <strong class="text-slate-900" id="modalStock">-</strong></span>
                </div>
            </div>

            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="modalQuantity">
                    Jumlah Diminta <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all"
                        id="modalQuantity" name="quantity" type="number" min="1" max="100000" step="1" required
                        placeholder="Masukkan jumlah">
                    <i class="ri-stack-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                <span class="text-[11px] text-slate-500 mt-1 block" id="modalUnitHint">Satuan: -</span>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-200">
                <button type="button" id="mintaCancel"
                    class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                    <i class="ri-send-plane-line text-[18px]"></i>
                    <span>Kirim Permintaan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // === Search filter client-side ===
        const searchInput = document.getElementById('searchSupply');
        const cards = document.querySelectorAll('.supply-card');
        const emptySearch = document.getElementById('emptySearch');

        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const q = e.target.value.toLowerCase().trim();
                let visible = 0;
                cards.forEach(card => {
                    const match = card.dataset.search.includes(q);
                    card.style.display = match ? '' : 'none';
                    if (match) visible++;
                });
                if (visible === 0 && cards.length > 0) {
                    emptySearch.classList.remove('hidden');
                    emptySearch.classList.add('flex');
                } else {
                    emptySearch.classList.add('hidden');
                    emptySearch.classList.remove('flex');
                }
            });
        }

        // === Modal Minta ===
        const modal = document.getElementById('mintaModal');
        const form = document.getElementById('mintaForm');
        const overlay = document.getElementById('mintaOverlay');
        const closeBtn = document.getElementById('mintaClose');
        const cancelBtn = document.getElementById('mintaCancel');
        const qtyInput = document.getElementById('modalQuantity');
        const unitHint = document.getElementById('modalUnitHint');

        const openModal = (btn) => {
            const { name, code, unit, stock, action } = btn.dataset;
            document.getElementById('modalName').textContent = name;
            document.getElementById('modalCode').textContent = code;
            document.getElementById('modalStock').textContent = stock + ' ' + unit;
            unitHint.textContent = 'Satuan: ' + unit + ' (maks. ' + stock + ')';
            qtyInput.max = stock;
            qtyInput.value = '';
            form.action = action;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => qtyInput.focus(), 100);
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        document.querySelectorAll('.btn-minta').forEach(btn => {
            btn.addEventListener('click', () => openModal(btn));
        });

        closeBtn?.addEventListener('click', closeModal);
        cancelBtn?.addEventListener('click', closeModal);
        overlay?.addEventListener('click', closeModal);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
        });
    });
</script>

@endsection
