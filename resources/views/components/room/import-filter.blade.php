                <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-600">Petunjuk Import</span>
                        <a href="{{ route('room.template') }}"
                            class="text-[12px] font-semibold text-blue-600 hover:underline">
                            Unduh Template Excel
                        </a>
                    </div>
                    <p class="text-[12px] text-slate-500">
                        Isi kolom <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">KODE</code> kosong agar
                        sistem
                        generate otomatis dari <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">GEDUNG</code> +
                        <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">TIPE_RUANGAN</code>.
                        <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">STATUS</code> isi
                        <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">Aktif</code> atau
                        <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">Nonaktif</code>.
                    </p>
                </div>