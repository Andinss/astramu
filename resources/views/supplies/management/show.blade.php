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
            @include('components.supplies.detail.card-a')

            {{-- Card B: Riwayat Permintaan --}}
            @include('components.supplies.detail.card-b')


            {{-- Card C: Riwayat Transaksi Stok --}}
            @include('components.supplies.detail.card-c')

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
