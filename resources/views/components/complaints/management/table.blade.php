<thead>
            <tr
                class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE</th>
                <th class="py-3.5 px-5">PELAPOR / UNIT</th>
                <th class="py-3.5 px-5">RUANGAN</th>
                <th class="py-3.5 px-5">PESAN</th>
                <th class="py-3.5 px-5 text-center">STATUS</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($complaints as $complaint)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-slate-900 bg-yellow-400">#{{ $complaint->code }}</span>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span
                                class="font-semibold text-slate-900 leading-snug">{{ $complaint->user?->name ?? '-' }}</span>
                            <span class="text-xs text-slate-500 font-normal">{{ $complaint->unit?->name ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-slate-500">{{ $complaint->room?->name ?? '-' }}</span>
                    </td>
                    <td class="py-3.5 px-5">
                        <span class="line-clamp-2 text-slate-600">{{ $complaint->message_user }}</span>
                    </td>
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        @php
                            $statusStyle = match ($complaint->status) {
                                'Pending' => 'text-white bg-amber-500',
                                'In Progress' => 'text-white bg-blue-600',
                                'Completed' => 'text-white bg-emerald-500',
                                'Rejected' => 'text-white bg-red-500',
                                default => 'text-white bg-slate-500',
                            };
                        @endphp
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $statusStyle }}">{{ $complaint->status }}</span>
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <a href="{{ route('complaint.show', $complaint) }}"
                            class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                            title="Lihat Detail">
                            <i class="ri-eye-line text-[18px]"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-file-list-3-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data pengaduan</span>
                                <span class="text-[12px] text-slate-500">Data pengaduan dari pengguna akan muncul di
                                    sini.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>