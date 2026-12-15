        <!-- Card Informasi Tambahan (Balasan Admin) -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Informasi Tambahan</h3>
                    <i class="ri-customer-service-2-line text-blue-600 text-lg"></i>
                </div>

                @if ($complaint->message_admin || $complaint->image_response)
                    <!-- Tampilan Jika Admin Sudah Membalas -->
                    <div class="flex flex-col gap-4">
                        
                        @if ($complaint->status === 'Rejected')
                            <div class="bg-red-50 border border-red-200 rounded-xl p-3.5 flex items-start gap-3">
                                <i class="ri-error-warning-line text-red-600 mt-0.5"></i>
                                <div class="text-[12px] text-red-900 leading-relaxed">
                                    <strong class="font-semibold block mb-0.5">Pengaduan Ditolak</strong>
                                    Laporan ini ditolak oleh pihak Sarpras.
                                </div>
                            </div>
                        @endif

                        <div>
                            <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-1.5">Catatan Admin:</span>
                            <div class="bg-blue-50 border border-blue-100 rounded-xl p-3.5 text-sm text-blue-900 leading-relaxed">
                                {{ $complaint->message_admin }}
                            </div>
                        </div>

                        @if ($complaint->image_response)
                            <div>
                                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block mb-1.5">Foto Perbaikan:</span>
                                <div class="relative w-full h-40 bg-slate-100 rounded-xl overflow-hidden border border-slate-200">
                                    <img class="w-full h-full object-cover cursor-pointer hover:scale-105 transition-transform" 
                                        src="{{ asset('storage/' . $complaint->image_response) }}" 
                                        onclick="window.open(this.src, '_blank')"
                                        title="Klik untuk memperbesar">
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <!-- Tampilan Jika Admin Belum Membalas (Empty State) -->
                    <div class="flex flex-col items-center justify-center py-8 text-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-slate-50 flex items-center justify-center border border-slate-100">
                            <i class="ri-chat-off-line text-[24px] text-slate-400"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[13px] font-semibold text-slate-800">Belum ada tindak lanjut</span>
                            <span class="text-[11px] text-slate-500 leading-relaxed mt-1">Admin Sarpras belum memberikan catatan atau bukti perbaikan untuk laporan ini.</span>
                        </div>
                    </div>
                @endif
                
                <div class="mt-6 pt-4 border-t border-slate-100">
                    <a href="{{ route('data-my-complaint') }}" class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center gap-2 transition-colors">
                        <i class="ri-arrow-left-line text-[18px]"></i>
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </div>