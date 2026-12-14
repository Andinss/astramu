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
                                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('quantity') field-invalid @enderror"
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