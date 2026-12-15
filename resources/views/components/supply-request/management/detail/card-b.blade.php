    <!-- Right: Aksi -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50">
                    <h3 class="text-sm font-bold text-slate-900">Aksi</h3>
                </div>
                <div class="p-5 flex flex-col gap-3">

                    @if ($supplyRequest->status === 'Pending')
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-[12px] text-amber-800 flex items-start gap-2 mb-1">
                            <i class="ri-information-line text-[16px] mt-0.5"></i>
                            <span>Klik tombol di bawah jika barang sudah diserahkan ke pemohon. Stok akan otomatis berkurang.</span>
                        </div>
                        <form method="POST" action="{{ route('supply-request.complete', $supplyRequest) }}" class="w-full">
                            @csrf @method('PUT')
                            <button type="submit"
                                class="w-full h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                                <i class="ri-check-double-line text-[18px]"></i>
                                <span>Selesaikan & Ambil Barang</span>
                            </button>
                        </form>
                    @endif

                    @if ($supplyRequest->status === 'Completed')
                        <div class="text-center py-2">
                            <span class="text-[12px] text-slate-500">Permintaan sudah selesai.</span>
                        </div>
                    @endif

                    @if ($supplyRequest->status === 'Rejected')
                         <div class="text-center py-2">
                            <span class="text-[12px] text-slate-500">Permintaan ditolak.</span>
                        </div>
                    @endif

                    <a href="{{ route('supply-request.index') }}" 
                        class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors">
                        Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>