@extends('layouts.layout')
@section('content')

<!-- Toolbar: Search & Filter -->
<div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-4 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div class="flex flex-1 items-center gap-3">
        <!-- Search -->
        <div class="relative flex-1 max-w-md">
            <i class="ri-search-2-line absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none text-[19px] text-slate-400"></i>
            <input
                class="w-full h-10 pl-10 pr-4 bg-slate-50 text-slate-800 rounded-xl border border-slate-200 placeholder:text-slate-400 text-sm focus:bg-white focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all font-medium"
                placeholder="Cari nama barang, SKU, kategori..." type="text">
        </div>

        <!-- Filter (hidden on mobile) -->
        <div class="hidden sm:flex items-center gap-2">
            <div class="relative">
                <select class="h-10 pl-3 pr-8 bg-slate-50 text-slate-700 rounded-xl border border-slate-200 text-xs font-medium focus:outline-none focus:bg-white focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                    <option>Semua Kategori</option>
                    <option>ATK &amp; Kertas</option>
                    <option>Kebersihan &amp; Sanitasi</option>
                    <option>Perlengkapan Komputer &amp; Lab</option>
                    <option>Sarana Kelas &amp; Pengajaran</option>
                </select>
                <i class="ri-arrow-down-s-line pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-[16px] text-slate-500"></i>
            </div>
            <div class="relative">
                <select class="h-10 pl-3 pr-8 bg-slate-50 text-slate-700 rounded-xl border border-slate-200 text-xs font-medium focus:outline-none focus:bg-white focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all">
                    <option>Semua Status</option>
                    <option>Tersedia (Aman)</option>
                    <option>Stok Menipis</option>
                    <option>Stok Habis</option>
                </select>
                <i class="ri-arrow-down-s-line pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-[16px] text-slate-500"></i>
            </div>
        </div>
    </div>

    <!-- Total Info -->
    <div class="flex items-center gap-2 text-sm text-slate-600 font-medium self-start md:self-auto shrink-0">
        <span class="w-2 h-2 rounded-full bg-amber-500 inline-block"></span>
        <span>Total: <strong class="text-slate-900 font-semibold">128 Barang</strong></span>
    </div>
</div>

<!-- Grid Item Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

    <!-- Item Card 1 -->
    <div class="bg-white rounded-xl border border-slate-200/80 hover:border-slate-300 hover:shadow-sm transition-all p-4 flex flex-col justify-between group">
        <div>
            <!-- Image -->
            <div class="relative w-full h-40 bg-slate-50 rounded-lg overflow-hidden flex items-center justify-center p-3 mb-3 border border-slate-100">
                <img alt="Spidol Boardmarker Snowman Hitam"
                    class="w-full h-full object-contain transition-transform duration-200 group-hover:scale-105"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAtIdgZDjqLlhZtPchRSGcsyD-C0O6MxjYxpNwZcbKWcT44uXwrEHpqtVzhLdomA2fTa84q5opCNKTgR3wH6EFJdWdcAltDqGdoNH7lUvtdIQNkcqpFrg7_lSGOTVHGQHtgsiE4jx0I2XdGBlzxGsi0bbjkZtNLoZl9ip9vBEhJYQIsmtSy4dQ5ZgBbjhM7JE0S8vhsWRcLFaPjPlqM-hpWEJUFtCCPKowCd7CgLMusEtUsDhXCSU8">
                <span class="absolute top-2.5 right-2.5 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-medium bg-white/90 text-emerald-700 shadow-sm border border-slate-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>Tersedia
                </span>
            </div>

            <!-- Category + SKU -->
            <div class="flex items-center justify-between gap-2 mb-1">
                <span class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Sarana Kelas</span>
                <span class="font-mono text-slate-400 text-[11px]">SKP-SNW-014</span>
            </div>

            <!-- Name -->
            <h3 class="text-sm font-semibold text-slate-800 line-clamp-1 group-hover:text-blue-600 transition-colors"
                title="Spidol Boardmarker Snowman Hitam">Spidol Boardmarker Snowman Hitam</h3>

            <!-- Price + Stock -->
            <div class="flex items-baseline justify-between mt-2 pt-2 border-t border-slate-100">
                <div>
                    <span class="text-sm font-bold text-slate-900">Rp 9.500</span>
                    <span class="text-xs text-slate-400 font-normal">/ Pcs</span>
                </div>
                <span class="text-xs font-medium text-slate-600 bg-slate-50 border border-slate-200 px-2 py-0.5 rounded-md">
                    Sisa: 112 Pcs
                </span>
            </div>

            <!-- Location -->
            <div class="flex items-center gap-1.5 text-xs text-slate-400 mt-2">
                <i class="ri-warehouse-line text-[15px]"></i>
                <span class="truncate">Lemari Logistik Akademik</span>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100">
            <button class="flex-1 py-1.5 px-3 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors text-center" type="button">
                Detail
            </button>
            <button class="flex-1 py-1.5 px-3 rounded-lg text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 transition-colors inline-flex items-center justify-center gap-1 shadow-sm" type="button">
                <i class="ri-add-line text-[15px]"></i>
                <span>Minta</span>
            </button>
        </div>
    </div>

    <!-- Item Card 2 (dengan tombol Order) -->
    <div class="bg-white rounded-xl border border-slate-200/80 hover:border-slate-300 hover:shadow-sm transition-all p-4 flex flex-col justify-between group">
        <div>
        </div>

        <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100">
            <button class="flex-1 py-1.5 px-3 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors text-center" type="button">
                Detail
            </button>
            <button class="flex-1 py-1.5 px-3 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-colors inline-flex items-center justify-center gap-1 shadow-sm" type="button">
                <i class="ri-shopping-cart-2-line text-[15px]"></i>
                <span>Order</span>
            </button>
        </div>
    </div>

</div>

<!-- Pagination Footer -->
<div class="mt-8 px-5 py-4 bg-white rounded-xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
    <div class="flex items-center gap-4 text-xs text-slate-500 font-medium">
        <span>Menampilkan <strong class="text-slate-800 font-semibold">1-8</strong> dari <strong class="text-slate-800 font-semibold">128</strong> data peminjaman</span>

        <div class="hidden sm:flex items-center gap-1.5">
            <label class="text-slate-500" for="rowLimitSelect">Tampilkan:</label>
            <select class="h-8 px-2 bg-white text-slate-700 rounded-md border border-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500"
                id="rowLimitSelect">
                <option selected value="8">8 per halaman</option>
                <option value="16">16 per halaman</option>
                <option value="32">32 per halaman</option>
            </select>
        </div>
    </div>

    <div class="flex items-center gap-1">
        <!-- Prev -->
        <button aria-label="Halaman Sebelumnya" disabled
            class="flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-400 opacity-60 cursor-not-allowed">
            <i class="ri-arrow-left-s-line text-[18px]"></i>
        </button>

        <!-- Page 1 (aktif) -->
        <button class="w-8 h-8 rounded-lg bg-blue-600 text-white text-xs font-semibold flex items-center justify-center shadow-sm">
            1
        </button>

        <!-- Page 2, 3 -->
        <button class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-medium flex items-center justify-center transition-colors">
            2
        </button>
        <button class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-medium flex items-center justify-center transition-colors">
            3
        </button>

        <!-- Ellipsis -->
        <span class="w-8 h-8 flex items-center justify-center text-slate-400 text-xs font-medium">...</span>

       
        <button class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-xs font-medium flex items-center justify-center transition-colors">
            16
        </button>

        <!-- Next -->
        <button aria-label="Halaman Berikutnya"
            class="flex items-center justify-center w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 transition-colors">
            <i class="ri-arrow-right-s-line text-[18px]"></i>
        </button>
    </div>
</div>

@endsection