{{-- ============ FEATURES (PUTIH) ============ --}}
<section id="features" class="stack-section bg-slate-50 border-t border-slate-200">
    <div class="stack-inner">
        <div class="section-shell max-w-6xl mx-auto px-6 py-24 w-full">
            <div class="section-head mb-16 text-center">
                <div class="reveal inline-flex items-center gap-2 text-xs font-bold text-brand-600 mb-3 tracking-widest uppercase">
                    <span class="w-6 h-px bg-brand-600"></span>
                    Fitur
                    <span class="w-6 h-px bg-brand-600"></span>
                </div>
                <h2 class="reveal text-3xl md:text-4xl font-bold mb-4 text-slate-900">
                    Semua Kebutuhan Sarana dalam Satu Platform.
                </h2>
                <p class="reveal text-slate-600 text-base max-w-2xl mx-auto leading-relaxed">
                    Dirancang untuk memudahkan pengelolaan aset, ruangan, dan jadwal kegiatan kampus tanpa pencatatan manual.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach ([
                    ['title' => 'Inventaris Aset', 'desc' => 'Catat seluruh aset per unit dan lokasi lengkap dengan kondisi serta riwayat pemakaian.', 'icon' => 'ri-archive-2-line'],
                    ['title' => 'Peminjaman Ruangan', 'desc' => 'Ajukan dan setujui pemakaian ruangan tanpa bentrok jadwal, semua tercatat rapi.', 'icon' => 'ri-building-4-line'],
                    ['title' => 'Akses QR Code', 'desc' => 'Setiap aset dan ruangan memiliki QR unik untuk check-in dan detail instan.', 'icon' => 'ri-qr-scan-2-line'],
                    ['title' => 'Jadwal Terpusat', 'desc' => 'Kalender kegiatan kampus yang menyatukan seluruh pemakaian sarana dalam satu tampilan.', 'icon' => 'ri-calendar-2-line'],
                    ['title' => 'Notifikasi & Persetujuan', 'desc' => 'Pengingat otomatis dan alur persetujuan yang jelas untuk setiap pengajuan.', 'icon' => 'ri-notification-3-line'],
                    ['title' => 'Peran & Audit Log', 'desc' => 'Hak akses per peran serta riwayat perubahan yang dapat ditelusuri kapan saja.', 'icon' => 'ri-shield-keyhole-line'],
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
