<!-- Modal Minta -->
<div id="mintaModal" class="hidden fixed inset-0 z-50 items-center justify-center p-4">
    <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" id="mintaOverlay"></div>

    <div class="relative bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                <h2 class="text-[15px] font-bold text-slate-900">Ajukan Permintaan</h2>
            </div>
            <button type="button" id="mintaClose" class="text-slate-400 hover:text-slate-700 transition-colors">
                <i class="ri-close-line text-[20px]"></i>
            </button>
        </div>

        <form id="mintaForm" method="POST" class="p-6 flex flex-col gap-4">
            @csrf

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 flex flex-col gap-1">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Barang</span>
                <span class="text-[14px] font-bold text-slate-900" id="modalName">-</span>
                <div class="flex items-center justify-between mt-1 text-[12px]">
                    <span class="text-slate-500">Kode: <span class="font-mono text-slate-700" id="modalCode">-</span></span>
                    <span class="text-slate-500">Sisa: <strong class="text-slate-900" id="modalStock">-</strong></span>
                </div>
            </div>

            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="modalQuantity">
                    Jumlah Diminta <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all"
                        id="modalQuantity" name="quantity" type="number" min="1" max="100000" step="1" required
                        placeholder="Masukkan jumlah">
                    <i class="ri-stack-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                <span class="text-[11px] text-slate-500 mt-1 block" id="modalUnitHint">Satuan: -</span>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-200">
                <button type="button" id="mintaCancel"
                    class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                    <i class="ri-send-plane-line text-[18px]"></i>
                    <span>Kirim Permintaan</span>
                </button>
            </div>
        </form>
    </div>
</div>