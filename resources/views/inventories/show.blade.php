@extends('layouts.layout')

@section('content')
    <x-page-header title="" description="" :breadcrumbs="[
        ['label' => 'Beranda', 'url' => route('dashboard')],
        ['label' => 'Inventaris', 'url' => route('data-inventory')],
        ['label' => 'Detail'],
    ]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Column (8 cols): Specifications -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <!-- Card Section A: Informasi Barang / Aset -->
            @include('components.inventory.detail.card-a')

            <!-- Card Section B: Penempatan & Kondisi -->
            @include('components.inventory.detail.card-b')

            <!-- Card Section E: Depresiasi -->
            @include('components.inventory.detail.card-e')
        </div>

        <!-- Right Column (4 cols): Media -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <!-- Card: Foto Aset -->
            @include('components.inventory.detail.card-c')

            <!-- Card: Generate QR Code -->
            @include('components.inventory.detail.card-d')
        </div>

    </div>
    
@push('scripts')
    <script>
        (function () {
            var qrImage = document.getElementById('qr-preview-image');
            var qrLoading = document.getElementById('qr-loading');
            var generateBtn = document.getElementById('generate-qr-btn');

            if (!qrImage || !generateBtn) return;

            var qrObjectUrl = null;

            // Ambil SVG QR dari server lewat axios, lalu tampilkan di
            // preview tanpa refresh halaman.
            var loadQrPreview = async function () {
                qrLoading.classList.remove('hidden');
                qrLoading.classList.add('flex');

                try {
                    var response = await window.axios.get(generateBtn.dataset.qrUrl, {
                        responseType: 'blob',
                    });

                    var nextUrl = URL.createObjectURL(response.data);

                    if (qrObjectUrl) URL.revokeObjectURL(qrObjectUrl);
                    qrObjectUrl = nextUrl;
                    qrImage.src = nextUrl;

                    return true;
                } catch (error) {
                    if (window.toastMagic) {
                        window.toastMagic.error('Gagal', 'Gagal memuat QR inventaris.');
                    }

                    return false;
                } finally {
                    qrLoading.classList.add('hidden');
                    qrLoading.classList.remove('flex');
                }
            };

            // QR baru dimuat setelah tombol Generate ditekan.

            generateBtn.addEventListener('click', async function () {
                var original = generateBtn.innerHTML;
                generateBtn.disabled = true;
                generateBtn.innerHTML = '<i class="ri-loader-4-line animate-spin text-[16px]"></i><span>Menyimpan...</span>';

                try {
                    var ok = await loadQrPreview();
                    if (ok && window.toastMagic) {
                        window.toastMagic.success('QR Diperbarui', 'Kode QR berhasil dibuat ulang.');
                    }
                } finally {
                    generateBtn.disabled = false;
                    generateBtn.innerHTML = original;
                }
            });
        })();
    </script>
@endpush
@endsection