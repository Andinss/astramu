<!-- Modal Detail Peran -->
    <div id="detailRoleModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" data-modal-close></div>
        <div class="relative flex items-center justify-center min-h-full p-4">
            <div class="bg-white w-full max-w-lg rounded-xl border border-slate-200 shadow-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="ri-shield-user-line text-blue-700 text-[20px]"></i>
                        <h3 class="text-[15px] font-bold text-slate-900" id="detailRoleTitle">Detail Peran</h3>
                    </div>
                    <button
                        class="p-1.5 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                        type="button" title="Tutup" data-modal-close>
                        <i class="ri-close-line text-[18px]"></i>
                    </button>
                </div>

                <div class="px-5 py-4 flex flex-col gap-3.5 text-[13px]">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kode
                                Peran</span>
                            <span class="font-semibold text-slate-900" id="detailRoleSlug">-</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</span>
                            <span class="font-semibold text-slate-900" id="detailRoleStatus">-</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Lembaga</span>
                            <span class="font-semibold text-slate-900" id="detailRoleInstitution">-</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jabatan</span>
                            <span class="font-semibold text-slate-900" id="detailRolePosition">-</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah
                                User</span>
                            <span class="font-semibold text-slate-900" id="detailRoleUsers">-</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Terakhir
                                Diperbarui</span>
                            <span class="font-semibold text-slate-900" id="detailRoleUpdated">-</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-0.5">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Deskripsi</span>
                        <span class="text-slate-700 leading-relaxed" id="detailRoleDescription">-</span>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Daftar
                            Hak Akses</span>
                        <div class="flex flex-wrap gap-1.5" id="detailRoleModules">
                            <span class="text-xs text-slate-400">-</span>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3 border-t border-slate-200 bg-slate-50 flex items-center justify-between gap-3">
                    <span class="text-[11px] text-slate-500" id="detailRoleCreated"></span>
                    <a id="detailRoleEdit" href="#"
                        class="px-4 h-9 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                        <i class="ri-edit-line text-[17px]"></i>
                        <span>Ubah Hak Akses</span>
                    </a>
                </div>
            </div>
        </div>
    </div>