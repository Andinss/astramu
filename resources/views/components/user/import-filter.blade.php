                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600">Petunjuk Import</span>
                    <a href="{{ route('user.template') }}"
                        class="text-[12px] font-semibold text-blue-600 hover:underline">
                        Unduh Template Excel
                    </a>
                </div>
                <p class="text-[12px] text-slate-500">
                    Kolom wajib: <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">NAMA</code>,
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">USERNAME</code>,
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">EMAIL</code>,
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">ROLE</code> (kode role) &amp;
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">UNIT</code> (kode unit).
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">KODE PENGGUNA</code> boleh kosong
                    agar sistem generate otomatis. <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">STATUS</code>
                    isi Aktif / Nonaktif.
                </p>