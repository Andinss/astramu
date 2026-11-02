@extends('layouts.layout')
@section('content')
    <x-page-header title="Detail Persediaan" description="Informasi lengkap barang persediaan dan riwayat permintaan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan', 'url' => route('data-supplie')],
            ['label' => 'Detail'],
        ]">
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">

            {{-- Card A: Informasi Barang --}}
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Barang</h2>
                    </div>
                    <span class="font-mono text-xs text-slate-500 bg-white px-2 py-1 border border-slate-200 rounded">{{ $supply->category }}</span>
                </div>

                <div class="p-6">
                    <div class="mb-6 pb-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode Barang</span>
                            <span class="font-mono text-lg font-bold text-slate-900 tracking-tight">#{{ $supply->code }}</span>
                        </div>
                        <div class="flex flex-col md:items-end gap-0.5">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Harga Rata-Rata</span>
                            <span class="text-base font-bold text-slate-900 tracking-tight">{{ $supply->formatted_price }}</span>
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6">
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Nama Barang Lengkap</dt>
                            <dd class="text-base font-bold text-slate-900">{{ $supply->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Kategori</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-price-tag-3-line text-slate-500 text-sm"></i>{{ $supply->category }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Merk / Brand</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-price-tag-2-line text-slate-500 text-sm"></i>{{ $supply->brand ?? '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jumlah / Stok</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-stack-line text-slate-500 text-sm"></i>{{ $supply->quantity }} {{ $supply->unit }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Satuan</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-scales-3-line text-slate-500 text-sm"></i>{{ $supply->unit }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Tanggal Perolehan</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-calendar-line text-slate-500 text-sm"></i>
                                {{ $supply->acquired_at ? $supply->acquired_at->format('d F Y') : '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Ditambahkan Oleh</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5">
                                <i class="ri-user-line text-slate-500 text-sm"></i>{{ $supply->user?->name ?? '-' }}
                            </dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Deskripsi</dt>
                            <dd class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-xl p-3 leading-relaxed">
                                {{ $supply->description ?? 'Tidak ada deskripsi.' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            {{-- Card B: Riwayat Permintaan --}}
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                        <h2 class="text-base font-bold text-slate-900">Riwayat Permintaan</h2>
                    </div>
                    <span class="text-xs text-slate-500 flex items-center gap-1">
                        <i class="ri-history-line text-slate-500 text-sm"></i>
                        {{ $supply->supplyRequests->count() }} Permintaan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table data-table data-search-placeholder="Cari kode permintaan, pemohon..."
                        data-label="riwayat permintaan" data-total-label="Permintaan" data-page-size="5"
                        data-page-sizes="5,10,25,50" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                <th class="py-3.5 px-5">KODE</th>
                                <th class="py-3.5 px-5">PEMOHON</th>
                                <th class="py-3.5 px-5">JUMLAH</th>
                                <th class="py-3.5 px-5">TANGGAL</th>
                                <th class="py-3.5 px-5 text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse ($supply->supplyRequests as $req)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">#{{ $req->code }}</span>
                                    </td>
                                    <td class="py-3.5 px-5">
                                        <div class="flex flex-col">
                                            <span class="font-semibold text-slate-900 leading-snug">{{ $req->user?->name ?? '-' }}</span>
                                            <span class="text-xs text-slate-500 font-normal">{{ $req->user?->code_user ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        {{ $req->quantity }} {{ $req->unit }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium text-xs">
                                        {{ $req->created_at?->format('d M Y') }}
                                    </td>
                                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $req->statusColor() }}">
                                            {{ $req->statusLabel() }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 px-5">
                                        <div class="flex flex-col items-center justify-center text-center gap-2">
                                            <i class="ri-inbox-line text-[28px] text-slate-400"></i>
                                            <span class="text-[13px] text-slate-500">Belum ada permintaan untuk barang ini.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Card C: Riwayat Transaksi Stok --}}
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-emerald-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Riwayat Transaksi Stok</h2>
                    </div>
                    <span class="text-xs text-slate-500 flex items-center gap-1">
                        <i class="ri-exchange-line text-slate-500 text-sm"></i>
                        {{ $supply->transactions->count() }} Transaksi
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                <th class="py-3.5 px-5">TANGGAL</th>
                                <th class="py-3.5 px-5">TIPE</th>
                                <th class="py-3.5 px-5">JUMLAH</th>
                                <th class="py-3.5 px-5">HARGA / UNIT</th>
                                <th class="py-3.5 px-5">TOTAL</th>
                                <th class="py-3.5 px-5">KETERANGAN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse ($supply->transactions as $trx)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                                        {{ $trx->transaction_date?->format('d M Y') }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $trx->typeColor() }}">
                                            {{ $trx->typeLabel() }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        {{ $trx->transaction_type === 'in' ? '+' : '-' }}{{ $trx->quantity }} {{ $supply->unit }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        Rp {{ number_format((float) $trx->reserve_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        Rp {{ number_format((float) $trx->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-5 text-xs text-slate-600">
                                        {{ $trx->description ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 px-5">
                                        <div class="flex flex-col items-center justify-center text-center gap-2">
                                            <i class="ri-exchange-line text-[28px] text-slate-400"></i>
                                            <span class="text-[13px] text-slate-500">Belum ada transaksi stok.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column (4 cols): Foto -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Foto Barang</h3>
                </div>
                <div class="p-4">
                    @if ($supply->image_supply)
                        <div class="relative w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                            <img class="w-full h-full object-cover" alt="Foto {{ $supply->name }}"
                                src="{{ Str::startsWith($supply->image_supply, 'http') ? $supply->image_supply : asset('storage/' . $supply->image_supply) }}">
                            <span class="absolute bottom-2 left-2 bg-slate-900/80 text-white text-[10px] font-medium px-2 py-0.5 rounded backdrop-blur-sm">
                                ID: #{{ $supply->code }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 text-center mt-2.5 italic">Foto Barang {{ $supply->name }}</p>
                    @else
                        <div class="w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex flex-col items-center justify-center gap-2">
                            <i class="ri-image-2-line text-[40px] text-slate-400"></i>
                            <span class="text-xs text-slate-500">Belum ada foto barang</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection