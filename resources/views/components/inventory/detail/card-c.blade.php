        <!-- Card: Foto Aset -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Foto &amp; Tampilan Fisik</h3>
                    <span class="text-xs text-slate-400">1 Unit</span>
                </div>
                <div class="p-4">
                    @if ($inventory->image_inventory)
                        <div
                            class="relative w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                            <img class="w-full h-full object-cover" data-alt="Foto {{ $inventory->name }}"
                                src="{{ asset('storage/' . $inventory->image_inventory) }}">
                            <span
                                class="absolute bottom-2 left-2 bg-slate-900/80 text-white text-[10px] font-medium px-2 py-0.5 rounded backdrop-blur-sm">
                                Live Unit ID: #{{ $inventory->code }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 text-center mt-2.5 italic">
                            Foto Fisik Unit {{ $inventory->name }}
                        </p>
                    @else
                        <div
                            class="w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex flex-col items-center justify-center gap-2">
                            <i class="ri-image-2-line text-[40px] text-slate-400"></i>
                            <span class="text-xs text-slate-500">Belum ada foto aset</span>
                        </div>
                    @endif
                </div>
            </div>