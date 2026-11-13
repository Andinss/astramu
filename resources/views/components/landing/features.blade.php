
<section id="features" class="stack-section bg-slate-50 border-t border-slate-200">
    <div class="stack-inner">
        <div class="section-shell max-w-6xl mx-auto px-6 py-24 w-full">
            <div class="section-head mb-16 text-center">
                <div class="reveal inline-flex items-center gap-2 text-xs font-bold text-brand-600 mb-3 tracking-widest uppercase">
                   Fitur
                </div>
                <h2 class="reveal text-3xl md:text-4xl font-bold mb-4 text-sun-300">
                    Semua Kebutuhan Sarana dalam Satu Platform.
                </h2>
             
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach ([
                    [
        'title' => 'Inventaris Aset', 
        'desc' => 'Catat seluruh aset per unit dan lokasi lengkap dengan kondisi serta riwayat pemakaian.', 
        'icon' => 'ri-archive-2-line'
    ],
    [
        'title' => 'Peminjaman Ruangan', 
        'desc' => 'Ajukan dan setujui pemakaian ruangan tanpa bentrok jadwal, semua tercatat rapi.', 
        'icon' => 'ri-building-4-line'
    ],
    [
        'title' => 'Pengaduan Sarpras', 
        'desc' => 'Laporkan kerusakan fasilitas dengan cepat dan pantau proses perbaikannya secara real-time.', 
        'icon' => 'ri-tools-line'
    ],
    [
        'title' => 'Jadwal Mata Kuliah', 
        'desc' => 'Kalender kegiatan kampus yang menyatukan seluruh pemakaian sarana dalam satu tampilan.', 
        'icon' => 'ri-calendar-2-line'
    ],
    [
        'title' => 'Pengajuan Pengadaan', 
        'desc' => 'Ajukan kebutuhan barang dengan alur persetujuan berjenjang (Biro Umum & Warek).', 
        'icon' => 'ri-shopping-cart-2-line'
    ],
    [
        'title' => 'Arsip Surat', 
        'desc' => 'Kelola dokumen dan surat kampus secara digital dengan pencarian yang cepat dan aman.', 
        'icon' => 'ri-folder-shield-2-line'
    ],
     ] as $feature)
                    <article class="reveal feature-card">
                        <div class="card-body">
                            {{-- Wajah ikon (animasi hover) --}}
                            <div class="card-icon" aria-hidden="true">
                                <i class="{{ $feature['icon'] }}"></i>
                            </div>

                            {{-- Konten (muncul saat hover / selalu tampil di mobile) --}}
                            <div class="card-content">
                                <h3 class="card-title">{{ $feature['title'] }}</h3>
                                <p class="card-desc">{{ $feature['desc'] }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
