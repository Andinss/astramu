@extends('layouts.layout')
@section('title', 'AstraMU | Notifikasi')
@section('content')
    <!-- Sleek Minimal Filter & Search Bar -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 py-1">
    <!-- Minimal Underlined Tabs -->
    <div class="flex items-center gap-6 overflow-x-auto">
        <button class="filter-tab text-xs font-semibold text-blue-700 pb-2 border-b-2 border-blue-600 whitespace-nowrap">
            Semua <span class="text-slate-400 font-normal ml-0.5">24</span>
        </button>
        <button class="filter-tab text-xs font-medium text-slate-500 hover:text-slate-800 pb-2 border-b-2 border-transparent hover:border-slate-300 transition-all whitespace-nowrap">
            Belum Dibaca <span class="text-amber-600 font-semibold ml-0.5">5</span>
        </button>
        <button class="filter-tab text-xs font-medium text-slate-500 hover:text-slate-800 pb-2 border-b-2 border-transparent hover:border-slate-300 transition-all whitespace-nowrap">
            Peminjaman
        </button>
        <button class="filter-tab text-xs font-medium text-slate-500 hover:text-slate-800 pb-2 border-b-2 border-transparent hover:border-slate-300 transition-all whitespace-nowrap">
            Persediaan &amp; Aset
        </button>
        <button class="filter-tab text-xs font-medium text-slate-500 hover:text-slate-800 pb-2 border-b-2 border-transparent hover:border-slate-300 transition-all whitespace-nowrap">
            Pengaduan Sarpras
        </button>
    </div>

    <!-- Subtle Search & Date Filter -->
    <div class="flex items-center gap-3">
        <div class="relative w-64">
            <i class="ri-search-2-line absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-[16px] pointer-events-none"></i>
            <input class="w-full pl-8 pr-3 py-1.5 text-xs rounded-lg border border-slate-200 bg-white placeholder:text-slate-400 text-slate-700 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all"
                placeholder="Cari notifikasi..." type="text"/>
        </div>
        <div class="relative">
            <select class="appearance-none text-xs py-1.5 pl-2.5 pr-8 rounded-lg border border-slate-200 bg-white text-slate-600 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 font-medium cursor-pointer transition-all">
                <option>Semua Waktu</option>
                <option>Hari Ini</option>
                <option>7 Hari Terakhir</option>
            </select>
            <i class="ri-arrow-down-s-line absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 text-[16px] pointer-events-none"></i>
        </div>
    </div>
</div>

<!-- Stream: Group Hari Ini -->
<div class="space-y-2">
    <div class="flex items-center justify-between text-xs text-slate-400 font-medium px-1 pt-2">
        <span class="uppercase tracking-wider text-[11px] font-semibold text-slate-500">Hari Ini</span>
        <span>22 Okt 2024</span>
    </div>

    <div class="bg-white rounded-lg border border-slate-200/80 divide-y divide-slate-100 shadow-sm">
        <!-- Item 1 -->
        <div class="notif-item unread flex items-start gap-4 p-4 hover:bg-slate-50/80 transition-colors group relative">
            <span class="w-2 h-2 rounded-full bg-amber-500 mt-2 shrink-0"></span>
            <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                <i class="ri-door-open-line text-[18px]"></i>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold text-slate-900 truncate">Peminjaman Ruang Auditorium Al-Ma'soem Disetujui</h2>
                    <span class="text-[11px] text-slate-400 shrink-0">10 mnt lalu</span>
                </div>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Pengajuan BEM Fasilkom "Seminar Nasional TI &amp; AI 2024" telah disetujui untuk pemakaian 25 Okt 2024 (08:00 - 16:00 WIB).</p>
                <div class="flex items-center gap-2 mt-2 text-[11px] text-slate-400">
                    <span>Deni Rustandi (Biro Sarpras)</span>
                    <span>•</span>
                    <span>Gedung Rektorat Lt. 3</span>
                    <span>•</span>
                    <span class="font-mono">#PIN-2024-1089</span>
                </div>
            </div>
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <button class="px-2.5 py-1 text-xs font-medium text-blue-700 bg-blue-50 rounded hover:bg-blue-100 transition-colors">Detail</button>
            </div>
        </div>

        <!-- Item 2 -->
        <div class="notif-item unread flex items-start gap-4 p-4 hover:bg-slate-50/80 transition-colors group relative">
            <span class="w-2 h-2 rounded-full bg-amber-500 mt-2 shrink-0"></span>
            <div class="w-9 h-9 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <i class="ri-archive-2-line text-[18px]"></i>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold text-slate-900 truncate">Stok Kertas HVS A4 80gr Menipis (Tersisa 4 Rim)</h2>
                    <span class="text-[11px] text-slate-400 shrink-0">09:15 WIB</span>
                </div>
                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Persediaan di Gudang Sentral berada di bawah batas minimum (15 Rim). Harap jadwalkan restock segera.</p>
                <div class="flex items-center gap-2 mt-2 text-[11px] text-slate-400">
                    <span>Gudang Sentral Kampus</span>
                    <span>•</span>
                    <span class="text-rose-600 font-medium">Sisa: 4 / Min: 15 Rim</span>
                    <span>•</span>
                    <span class="font-mono">#SKU-ATK-0042</span>
                </div>
            </div>
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <button class="px-2.5 py-1 text-xs font-medium text-slate-700 bg-slate-100 rounded hover:bg-slate-200 transition-colors">Stok</button>
            </div>
        </div>

        <!-- Item 3 -->
        <div class="notif-item flex items-start gap-4 p-4 hover:bg-slate-50/80 transition-colors group relative">
            <span class="w-2 h-2 rounded-full bg-transparent mt-2 shrink-0"></span>
            <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                <i class="ri-tools-line text-[18px]"></i>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-medium text-slate-800 truncate">Pengaduan Kerusakan Proyektor RK-302 Ditindaklanjuti</h2>
                    <span class="text-[11px] text-slate-400 shrink-0">07:45 WIB</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Teknisi Sarpras sedang melakukan penggantian modul lampu di RK-302. Estimasi selesai pukul 11:00 WIB.</p>
                <div class="flex items-center gap-2 mt-2 text-[11px] text-slate-400">
                    <span class="text-emerald-700 font-medium">Sedang Dikerjakan</span>
                    <span>•</span>
                    <span class="font-mono">#TIK-2024-0412</span>
                </div>
            </div>
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <button class="px-2.5 py-1 text-xs font-medium text-slate-700 bg-slate-100 rounded hover:bg-slate-200 transition-colors">Tiket</button>
            </div>
        </div>
    </div>
</div>
@endsection