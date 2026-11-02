@extends('layouts.layout')
@section('content')
    <x-page-header title="Detail Persediaan" description="Informasi lengkap barang persediaan."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Persediaan', 'url' => route('data-my-supply')],
            ['label' => 'Detail'],
        ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols): Info Barang -->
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

            {{-- Card B: Riwayat Permintaan Saya --}}
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
                        <h2 class="text-base font-bold text-slate-900">Riwayat Permintaan Saya</h2>
                    </div>
                    <a href="{{ route('data-my-supply-request') }}" class="text-xs text-blue-600 hover:text-blue-700 font-semibold flex items-center gap-1">
                        <i class="ri-history-line text-sm"></i>
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                <th class="py-3.5 px-5">KODE</th>
                                <th class="py-3.5 px-5">JUMLAH</th>
                                <th class="py-3.5 px-5">TANGGAL</th>
                                <th class="py-3.5 px-5 text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            @forelse ($myRequests as $req)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-3.5 px-5 whitespace-nowrap">
                                        <a href="{{ route('my-supply-request.show', $req) }}" class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80 hover:bg-blue-100 transition-colors">#{{ $req->code }}</a>
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                                        {{ $req->quantity }} {{ $req->unit }}
                                    </td>
                                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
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
                                    <td colspan="4" class="py-10 px-5">
                                        <div class="flex flex-col items-center justify-center text-center gap-2">
                                            <i class="ri-inbox-line text-[28px] text-slate-400"></i>
                                            <span class="text-[13px] text-slate-500">Anda belum pernah meminta barang ini.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column (4 cols): Foto & Form Minta -->
        <div class="lg:col-span-4 flex flex-col gap-6">

            {{-- Foto Barang --}}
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
                    @else
                        <div class="w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex flex-col items-center justify-center gap-2">
                            <i class="ri-image-2-line text-[40px] text-slate-400"></i>
                            <span class="text-xs text-slate-500">Belum ada foto barang</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Form Minta --}}
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Ajukan Permintaan</h3>
                    @if ($supply->hasStock())
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>Tersedia
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-medium bg-rose-50 text-rose-700 border border-rose-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>Habis
                        </span>
                    @endif
                </div>

                <div class="p-5">
                    @if ($supply->hasStock())
                        <form method="POST" action="{{ route('my-supply.request', $supply) }}" class="flex flex-col gap-4">
                            @csrf

                            <div>
                                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="quantity">
                                    Jumlah Diminta <span class="text-red-600">*</span>
                                </label>
                                <div class="relative">
                                    <input
                                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('quantity') border-red-400 @enderror"
                                        id="quantity" name="quantity" type="number" min="1" max="{{ $supply->availableStock() }}" required
                                        placeholder="Masukkan jumlah"
                                        value="{{ old('quantity') }}">
                                    <i class="ri-stack-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                                </div>
                                @error('quantity')
                                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                                @else
                                    <span class="text-[11px] text-slate-500 mt-1 block">
                                        Satuan: {{ $supply->unit }} (maks. {{ $supply->availableStock() }})
                                    </span>
                                @enderror
                            </div>

                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 flex items-center justify-between text-[12px]">
                                <span class="text-slate-500">Harga rata-rata</span>
                                <span class="font-semibold text-slate-900">{{ $supply->formatted_price }} / {{ $supply->unit }}</span>
                            </div>

                            <button type="submit"
                                class="w-full h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                                <i class="ri-send-plane-line text-[18px]"></i>
                                <span>Kirim Permintaan</span>
                            </button>
                        </form>
                    @else
                        <div class="flex flex-col items-center justify-center text-center py-4 gap-2">
                            <div class="w-14 h-14 rounded-full bg-rose-50 flex items-center justify-center border border-rose-200">
                                <i class="ri-forbid-2-line text-[28px] text-rose-500"></i>
                            </div>
                            <span class="text-[13px] font-semibold text-slate-900">Stok Habis</span>
                            <span class="text-[12px] text-slate-500">Barang ini sedang tidak tersedia untuk diminta.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection