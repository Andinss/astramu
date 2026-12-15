<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Inventaris | AstraMU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

    @vite(['resources/css/welcome.css'])
</head>

<body class="bg-slate-50 text-slate-800 antialiased selection:bg-brand-100 selection:text-brand-900">
    {{-- Latar animasi Vanta Topology (sama seperti hero landing) untuk sehalaman penuh. --}}
    <div id="hero-vanta"
        class="fixed inset-0 -z-10 pointer-events-none"
        aria-hidden="true"
        data-p5="{{ asset('asset/vanta/p5.min.js') }}"
        data-vanta="{{ asset('asset/vanta/vanta.topology.min.js') }}"></div>

    @php
        $conditionMap = [
            'baik' => ['label' => 'Baik', 'class' => 'bg-emerald-500 text-white', 'icon' => 'ri-checkbox-circle-line'],
            'diperbaiki' => ['label' => 'Diperbaiki', 'class' => 'bg-amber-500 text-white', 'icon' => 'ri-tools-line'],
            'rusak' => ['label' => 'Rusak', 'class' => 'bg-red-500 text-white', 'icon' => 'ri-close-circle-line'],
        ];
        $condition = $conditionMap[$inventory->condition] ?? [
            'label' => ucfirst($inventory->condition),
            'class' => 'bg-slate-500 text-white',
            'icon' => 'ri-information-line',
        ];
    @endphp
    <div class="relative max-w-6xl mx-auto px-6 pt-14 pb-28">

    <a href="{{ url('/') }}"
       class="inline-flex items-center justify-center w-10 h-10 bg-white border border-slate-200 text-slate-700 rounded-full hover:bg-slate-50 hover:text-brand-600 transition-colors shadow-sm mb-6"
       title="Kembali ke Beranda">
        <i class="ri-arrow-left-line text-[20px]"></i>
    </a>

    <p class="text-[11px] font-bold tracking-[0.25em] uppercase text-brand-600 mb-4">Detail Aset</p>
    <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight leading-tight max-w-3xl">
        {{ $inventory->name }}
    </h1>
</div>
    <!-- Content -->
    <main class="relative max-w-6xl mx-auto px-6 -mt-16 pb-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Main info -->
            <div class="lg:col-span-8 flex flex-col gap-6">
                <!-- Informasi Barang / Aset -->
                <div class="bg-white rounded-3xl border border-slate-200/60 shadow-xl shadow-slate-200/40 p-6 sm:p-8">

                    <!-- ================= SECTION 1: INFORMASI ASET ================= -->
                    <div>
                        <h2 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                            <i class="ri-archive-2-line text-sun-500 text-xl"></i>
                            Informasi Barang / Aset
                        </h2>

                        <!-- Nama Aset -->
                        <div class="mb-6 pb-5 border-b border-slate-100">
                            <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Nama Aset
                            </dt>
                            <dd class="text-lg font-bold text-slate-900 leading-snug">{{ $inventory->name }}</dd>
                        </div>

                        <!-- Grid Detail -->
                        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-6">
                            <!-- Baris 1 -->
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Kode
                                    Inventaris</dt>
                                <dd class="text-sm font-semibold text-slate-800 tracking-wide">#{{ $inventory->code }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">
                                    Kategori</dt>
                                <dd class="text-sm font-semibold text-slate-800">{{ ucfirst($inventory->category) }}
                                </dd>
                            </div>

                            <!-- Baris 2 -->
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Nomor
                                    Seri</dt>
                                <dd class="text-sm font-semibold text-slate-800 tracking-wide">
                                    {{ $inventory->serial_number ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">
                                    Kondisi</dt>
                                <dd>
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $condition['class'] }}">
                                        <i class="{{ $condition['icon'] }}"></i>{{ $condition['label'] }}
                                    </span>
                                </dd>
                            </div>

                            <!-- Baris 3: Merk & Jumlah (Sejajar) -->
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Merk /
                                    Spesifikasi</dt>
                                <dd class="text-sm font-semibold text-slate-800 leading-relaxed">
                                    {{ $inventory->brand ?? '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Jumlah
                                </dt>
                                <dd class="text-sm font-semibold text-slate-800">{{ $inventory->quantity }}
                                    {{ $inventory->unit }}</dd>
                            </div>

                            <!-- Baris 4: Tanggal & Nilai (Sejajar) -->
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">
                                    Tanggal Perolehan</dt>
                                <dd class="text-sm font-semibold text-slate-800">
                                    {{ $inventory->acquired_at ? $inventory->acquired_at->translatedFormat('d F Y') : '-' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">Nilai
                                    Perolehan</dt>
                                <dd class="text-sm font-bold text-brand-700">
                                    Rp {{ number_format((float) $inventory->price, 0, ',', '.') }}
                                </dd>
                            </div>


                        </dl>
                    </div>


                    <div class="mt-8 pt-8 border-t border-slate-100">
                        <h2 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                            <i class="ri-map-pin-2-line text-sun-500 text-xl"></i>
                            Lokasi & Penanggung Jawab
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-6">
                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">
                                    Ruangan Saat Ini</dt>
                                @if ($inventory->room)
                                    <div class="flex flex-col gap-1">
                                        <span class="text-sm font-bold text-slate-800 flex items-center gap-2">
                                            <i class="ri-door-open-line text-brand-600"></i>
                                            {{ $inventory->room->code }}
                                    </div>
                                @else
                                    <span class="text-sm font-medium text-slate-500 italic">Belum ditempatkan</span>
                                @endif
                            </div>

                            <div>
                                <dt class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1.5">
                                    Penanggung Jawab (PIC)</dt>
                                <dd class="text-sm font-semibold text-slate-800 flex items-center gap-2">
                                    <i class="ri-user-star-line text-slate-400"></i>
                                    {{ $inventory->pic_name ?? '-' }}
                                </dd>
                            </div>


                        </div>
                    </div>

                </div>


            </div>

            <!-- Side -->
            <div class="lg:col-span-4 flex flex-col gap-6">
                <!-- Foto -->
                <div class="bg-white rounded-3xl border border-slate-200/60 shadow-xl shadow-slate-200/40 p-6">
                    <h2 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                        <i class="ri-image-line text-sun-500 text-xl"></i>
                        Foto Aset
                    </h2>

                    @if ($inventory->image_inventory)
                        <div
                            class="w-full aspect-[4/3] rounded-2xl overflow-hidden bg-slate-100 border border-slate-100">
                            <img src="{{ asset('storage/' . $inventory->image_inventory) }}"
                                alt="Foto {{ $inventory->name }}" class="w-full h-full object-cover">
                        </div>
                    @else
                        <div
                            class="w-full aspect-[4/3] rounded-2xl bg-slate-100 border border-slate-100 flex flex-col items-center justify-center gap-2 text-slate-400">
                            <i class="ri-image-2-line text-[42px]"></i>
                            <span class="text-xs font-semibold">Belum ada foto aset</span>
                        </div>
                    @endif
                </div>

                <!-- Catatan -->
                <div class="bg-brand-800 text-white rounded-3xl p-6">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="ri-shield-check-line text-sun-400 text-[18px]"></i>
                        <span class="text-sm font-bold">Informasi Terverifikasi</span>
                    </div>
                    <p class="text-xs text-brand-100 leading-relaxed">
                      Informasi ini diambil langsung dari basis data pusat AstraMU. Jika terdapat ketidaksesuaian fisik, harap hubungi Biro Sarpras.
                    </p>
                </div>
            </div>
        </div>
    </main>

    @include('components.footer-landing')

    <script src="{{ asset('asset/js/hero-vanta.js') }}" defer></script>
</body>

</html>
