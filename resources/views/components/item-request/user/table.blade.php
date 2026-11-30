    <table data-table data-search-placeholder="Cari kode booking, nama peminjam, atau ruangan..."
        data-label="data peminjaman" data-total-label="Peminjaman" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr
                class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE</th>
                <th class="py-3.5 px-5">UNIT / PEMOHON</th>
                <th class="py-3.5 px-5">TANGGAL</th>
                <th class="py-3.5 px-5 text-center">STATUS</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($itemRequests as $itemRequest)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <!-- Kode -->
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="text-xs font-semibold text-blue-700 bg-blue-50 px-2 py-1 rounded border border-blue-100/80">
                            #{{ $itemRequest->code }}
                        </span>
                    </td>

                    <!-- Unit / Lembaga -->
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">
                                {{ $itemRequest->unit?->name ?? '-' }}
                            </span>
                            <span class="text-xs text-slate-500 font-normal">
                                {{ $itemRequest->functional }}
                            </span>
                        </div>
                    </td>

                    <!-- Tanggal Pengajuan -->
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $itemRequest->date_request?->format('d M Y') ?? '-' }}
                    </td>

                    <!-- Status -->
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        @php
                            $statusStyle = match ($itemRequest->status) {
                                'Pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                                'Approved' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'Rejected' => 'bg-red-50 text-red-700 border-red-200',
                                'Ongoing' => 'bg-orange-50 text-orange-700 border-orange-200',
                                'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                        @endphp
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $itemRequest->statusColor() }}">
                            {{ $itemRequest->statusLabel() }}
                        </span>
                    </td>

                    <!-- Aksi -->
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <!-- Lihat Detail -->
                            <a href="{{ route('my-item-request.show', $itemRequest) }}"
                                class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                title="Lihat Detail">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>

                            <!-- Ubah -->
                            <a href="{{ route('my-item-request.edit', $itemRequest) }}"
                                class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                title="Ubah Pengajuan">
                                <i class="ri-edit-line text-[18px]"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data pengajuan</span>
                                <span class="text-[12px] text-slate-500">Data pengajuan akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
