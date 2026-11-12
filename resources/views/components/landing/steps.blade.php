{{-- ============ CARA KERJA / VERTICAL TIMELINE (KUNING) ============ --}}
@php
    $steps = [
        ['icon' => 'ri-login-box-line', 'title' => 'Masuk dengan Akun', 'desc' => 'Gunakan akun kampus untuk mengakses dashboard AstraMU sesuai peran Anda.'],
        ['icon' => 'ri-search-line', 'title' => 'Pilih Sarana & Ruangan', 'desc' => 'Cari aset atau ruangan lewat daftar dan filter yang tersedia.'],
        ['icon' => 'ri-qr-scan-2-line', 'title' => 'Pindai QR Code', 'desc' => 'Scan QR pada aset atau ruangan untuk melihat detail secara instan.'],
        ['icon' => 'ri-send-plane-line', 'title' => 'Ajukan Peminjaman', 'desc' => 'Kirim pengajuan pemakaian atau laporkan kondisi aset dari sistem.'],
        ['icon' => 'ri-checkbox-circle-line', 'title' => 'Persetujuan & Jadwal', 'desc' => 'Pengajuan diverifikasi, lalu jadwal pemakaian tercatat otomatis.'],
        ['icon' => 'ri-dashboard-3-line', 'title' => 'Pantau & Riwayat', 'desc' => 'Ikuti status, riwayat pemakaian, dan audit log di dashboard.'],
    ];
@endphp

<section id="cara-kerja" class="relative bg-sun-400 text-slate-900 overflow-hidden">
    {{-- Dekorasi --}}
    <div class="pointer-events-none absolute -top-16 -right-16 w-72 h-72 rounded-full bg-white/20 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute bottom-0 -left-20 w-64 h-64 rounded-full bg-sun-300/50 blur-3xl" aria-hidden="true"></div>

    <div class="relative max-w-5xl mx-auto px-6 py-24">

        <div class="text-center mb-16">
            <div class="reveal inline-flex items-center gap-2 text-xs font-bold text-sun-800 mb-3 tracking-widest uppercase">
             
                Cara Kerja
           
            </div>
            <h2 class="reveal text-3xl md:text-4xl font-bold mb-4 text-slate-900">
                Enam Langkah Mulai Menggunakan AstraMU.
            </h2>
            <p class="reveal text-sun-900/80 text-base max-w-xl mx-auto leading-relaxed">
                Dari masuk hingga memantau riwayat, semuanya berjalan dalam satu alur yang sederhana.
            </p>
        </div>

        {{-- ===== MOBILE / TABLET: vertikal satu sisi ===== --}}
        <div class="relative lg:hidden">
            <div class="absolute left-6 top-2 bottom-12 w-0.5 bg-sun-700/40" aria-hidden="true"></div>
            <div class="timeline-progress absolute left-6 top-2 bottom-12 w-0.5 bg-sun-700 z-[1]" aria-hidden="true"></div>

            <div class="relative space-y-6">
                @foreach ($steps as $i => $step)
                    <div class="reveal relative z-10 flex items-start gap-6" data-timeline-row>
                        <div class="timeline-node relative z-10 w-12 h-12 shrink-0 rounded-full bg-white text-sun-700 text-lg font-extrabold grid place-items-center ring-4 ring-sun-300 shadow-md">
                            {{ $i + 1 }}
                        </div>

                        <div class="min-w-0 flex-1 bg-white/75 backdrop-blur border border-sun-500/40 rounded-2xl p-5 shadow-sm">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 shrink-0 rounded-lg bg-sun-100 text-sun-700 grid place-items-center">
                                    <i class="{{ $step['icon'] }} text-[18px]"></i>
                                </div>
                                <h3 class="font-bold text-slate-900 pt-1.5">{{ $step['title'] }}</h3>
                            </div>
                            <p class="text-sm text-sun-900/80 leading-relaxed mt-2.5">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ===== DESKTOP: vertikal zigzag kiri/kanan ===== --}}
        <div class="relative hidden lg:block">
            {{-- Garis vertikal tengah --}}
            <div class="absolute left-1/2 top-0 bottom-0 w-0.5 -translate-x-1/2 bg-sun-700/40" aria-hidden="true"></div>
            <div class="timeline-progress absolute left-1/2 top-0 bottom-0 w-0.5 -ml-px bg-sun-700 z-[1]" aria-hidden="true"></div>

            <div class="relative space-y-6">
                @foreach ($steps as $i => $step)
                    <div class="reveal relative z-10 grid grid-cols-[1fr_auto_1fr] items-center gap-x-6" data-timeline-row>

                        {{-- Kiri: kartu untuk langkah ganjil --}}
                        <div class="min-w-0">
                            @if ($i % 2 === 0)
                                <div class="bg-white/75 backdrop-blur border border-sun-500/40 rounded-2xl p-5 shadow-sm">
                                    <div class="flex items-start gap-3">
                                        <div class="w-9 h-9 shrink-0 rounded-lg bg-sun-100 text-sun-700 grid place-items-center">
                                            <i class="{{ $step['icon'] }} text-[18px]"></i>
                                        </div>
                                        <h3 class="font-bold text-slate-900 pt-1.5">{{ $step['title'] }}</h3>
                                    </div>
                                    <p class="text-sm text-sun-900/80 leading-relaxed mt-2.5">{{ $step['desc'] }}</p>
                                </div>
                            @endif
                        </div>

                        {{-- Node nomor di garis tengah --}}
                        <div class="relative flex justify-center">
                            <div class="timeline-node relative z-10 w-12 h-12 rounded-full bg-white text-sun-700 text-lg font-extrabold grid place-items-center ring-4 ring-sun-300 shadow-md">
                                {{ $i + 1 }}
                            </div>
                        </div>

                        {{-- Kanan: kartu untuk langkah genap --}}
                        <div class="min-w-0">
                            @if ($i % 2 === 1)
                                <div class="bg-white/75 backdrop-blur border border-sun-500/40 rounded-2xl p-5 shadow-sm">
                                    <div class="flex items-start gap-3">
                                        <div class="w-9 h-9 shrink-0 rounded-lg bg-sun-100 text-sun-700 grid place-items-center">
                                            <i class="{{ $step['icon'] }} text-[18px]"></i>
                                        </div>
                                        <h3 class="font-bold text-slate-900 pt-1.5">{{ $step['title'] }}</h3>
                                    </div>
                                    <p class="text-sm text-sun-900/80 leading-relaxed mt-2.5">{{ $step['desc'] }}</p>
                                </div>
                            @endif
                        </div>

                        {{-- Penghubung seragam: selalu 24px (sama dengan gap) --}}
                        <span class="timeline-connector absolute top-1/2 -translate-y-1/2 h-0.5 w-6 bg-sun-700/40 {{ $i % 2 === 0 ? 'left-[calc(50%_-_48px)] origin-right' : 'left-[calc(50%_+_24px)] origin-left' }}" aria-hidden="true"></span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="reveal mt-14 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('login.view') }}"
               class="inline-flex items-center justify-center gap-2 bg-blue-700 hover:bg-blue-800 text-white px-7 py-3.5 rounded-xl font-semibold transition shadow-lg shadow-slate-900/20">
                Masuk
                <i class="ri-arrow-right-line text-[16px]"></i>
            </a>
        
        </div>

    </div>
</section>
