@extends('layouts.layout')

@section('content')
    <x-page-header title="Detail Ruangan" description="Informasi lengkap ruangan dan inventaris yang tersedia."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Ruangan', 'url' => route('data-room')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">

            <!-- Card A: Informasi Ruangan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Ruangan</h2>
                    </div>
                    @php
                        $statusBadge = $room->is_active
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                            : 'bg-slate-100 text-slate-600 border-slate-200';
                    @endphp
                    <span class="text-xs font-semibold px-2 py-1 rounded border {{ $statusBadge }}">
                        {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="p-6">
                    <div class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Ruangan</span>
                            <span class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $room->code }}</span>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Luas Ruangan</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">
                                {{ number_format($room->width * $room->height, 2, ',', '.') }} m²
                                <span class="text-xs font-normal text-slate-500">({{ $room->width }} × {{ $room->height }} m)</span>
                            </span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nama Gedung / Ruangan</dt>
                            <dd class="text-base font-bold text-slate-900">{{ $room->name_building }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Lebar</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-arrow-left-right-line text-slate-500 text-sm"></i>{{ $room->width }} m
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tinggi</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-arrow-up-down-line text-slate-500 text-sm"></i>{{ $room->height }} m
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jumlah Kursi</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-armchair-line text-slate-500 text-sm"></i>{{ $room->chair_total }} kursi
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Status</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-shield-check-line {{ $room->is_active ? 'text-emerald-600' : 'text-slate-500' }} text-sm"></i>
                                {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Card B: Inventaris Ruangan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table data-table data-search-placeholder="Cari kode inventaris, nama barang, atau kategori..."
                        data-label="inventaris ruangan" data-total-label="Inventaris" data-page-size="5"
                        data-page-sizes="5,10,25,50" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                <th class="py-3.5 px-5">KODE</th>
                                <th class="py-3.5 px-5">NAMA BARANG</th>
                                <th class="py-3.5 px-5">KATEGORI</th>
                                <th class="py-3.5 px-5">MERK</th>
                                <th class="py-3.5 px-5">JUMLAH</th>
                                <th class="py-3.5 px-5 text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse ($room->inventories as $inventory)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">
                                            #{{ $inventory->code }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900 leading-snug">{{ $inventory->name }}</span>
                                            <span class="text-xs text-slate-500 font-normal">{{ $inventory->description ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 bg-amber-50 border border-amber-200 rounded text-xs font-medium text-amber-800">
                                            {{ $inventory->category }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        {{ $inventory->brand ?? '-' }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        {{ $inventory->quantity }} {{ $inventory->unit }}
                                    </td>
                                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                        @if ($inventory->is_active)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-16 px-5">
                                        <div class="flex flex-col items-center justify-center text-center gap-3">
                                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-[14px] font-semibold text-slate-900">Belum ada inventaris</span>
                                                <span class="text-[12px] text-slate-500">Inventaris yang ditempatkan di ruangan ini akan muncul di sini.</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">

                      <!-- Card: Foto Ruangan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Foto Ruangan</h3>
                    @php
                        $images = $room->image_room ?? [];
                        if (is_string($images)) {
                            $images = json_decode($images, true) ?: [];
                        }
                    @endphp
                    <span class="text-xs text-slate-400">{{ count($images) }} Gambar</span>
                </div>
                <div class="p-4 flex flex-col gap-4">
                    @if (count($images) > 0)
                        <!-- Looping semua gambar secara vertikal -->
                        @foreach ($images as $image)
                            <div class="relative w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                                <img class="w-full h-full object-cover"
                                    data-alt="Foto {{ $room->name_building }}"
                                    src="{{ asset('storage/' . $image) }}">
                                <span class="absolute bottom-2 left-2 bg-slate-900/80 text-white text-[10px] font-medium px-2 py-0.5 rounded backdrop-blur-sm">
                                    Code: #{{ $room->code }}
                                </span>
                            </div>
                        @endforeach
                        
                        <p class="text-xs text-slate-500 text-center italic mt-1">
                            Foto Ruangan {{ $room->name_building }}
                        </p>
                    @else
                        <!-- Tampilan jika tidak ada gambar -->
                        <div class="w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex flex-col items-center justify-center gap-2">
                            <i class="ri-image-2-line text-[40px] text-slate-400"></i>
                            <span class="text-xs text-slate-500">Belum ada foto ruangan</span>
                        </div>
                    @endif
                </div>
            </div>
     


        </div>
    </div>
@endsection