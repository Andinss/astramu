{{-- Card B: Riwayat Permintaan Saya --}}
<div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>
            <h2 class="text-base font-bold text-slate-900">Riwayat Permintaan Saya</h2>
        </div>
        <a href="{{ route('my-supply-request.index') }}" class="text-xs text-blue-600 hover:text-blue-700 font-semibold flex items-center gap-1">
            <i class="ri-history-line text-sm"></i>
            Lihat Semua
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                    <th class="py-3.5 px-5">KODE</th>
                    <th class="py-3.5 px-5">JUMLAH</th>
                    <th class="py-3.5 px-5">TANGGAL</th>
                    <th class="py-3.5 px-5 text-center">STATUS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @forelse ($myRequests as $req)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <a href="{{ route('my-supply-request.show', $req) }}" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-slate-900 bg-yellow-400 hover:bg-yellow-500 transition-colors">
                                #{{ $req->code }}
                            </a>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                            {{ $req->quantity }} {{ $req->unit }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                            {{ $req->created_at?->format('d M Y') }}
                        </td>
                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $req->statusColor() }}">
                                {{ $req->statusLabel() }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-10 px-5">
                            <div class="flex flex-col items-center justify-center text-center gap-2">
                                <i class="ri-inbox-line text-[28px] text-slate-400"></i>
                                <span class="text-[13px] text-slate-500">Anda belum pernah meminta barang ini.</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>