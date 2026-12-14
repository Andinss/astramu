<!-- Table -->
<table data-table data-search-placeholder="Cari kode, pemohon, atau barang..."
    data-label="permintaan persediaan" data-total-label="Permintaan" data-page-size="10" data-page-sizes="10,25,50,100"
    class="w-full text-left border-collapse">
    <thead>
        <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
            <th class="py-3.5 px-5">KODE</th>
            <th class="py-3.5 px-5">PEMOHON</th>
            <th class="py-3.5 px-5">BARANG</th>
            <th class="py-3.5 px-5">JUMLAH</th>
            <th class="py-3.5 px-5">TANGGAL</th>
            <th class="py-3.5 px-5 text-center">STATUS</th>
            <th class="py-3.5 px-5 text-right w-20">AKSI</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
        @forelse ($requests as $req)
            <tr class="hover:bg-slate-50/60 transition-colors">
                <td class="py-3.5 px-5 whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-slate-900 bg-yellow-400">#{{ $req->code }}</span>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">{{ $req->user?->name ?? '-' }}</span>
                        <span class="text-xs text-slate-500 font-normal">{{ $req->user?->code_user ?? '-' }}</span>
                    </div>
                </td>
                <td class="py-3.5 px-5">
                    <div class="flex flex-col">
                        <span class="font-semibold text-slate-900 leading-snug">{{ $req->supply?->name ?? '-' }}</span>
                        <span class="text-xs text-slate-500 font-mono">{{ $req->supply?->code ?? '-' }}</span>
                    </div>
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">{{ $req->quantity }} {{ $req->unit }}</td>
                <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">{{ $req->created_at?->format('d M Y') }}</td>
                <td class="py-3.5 px-5 text-center whitespace-nowrap">
                    <span
                        class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $req->statusColor() }}">{{ $req->statusLabel() }}</span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                    <a href="{{ route('supply-request.show', $req) }}"
                        class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                        title="Lihat Detail">
                        <i class="ri-eye-line text-[18px]"></i>
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="py-16 px-5">
                    <div class="flex flex-col items-center justify-center text-center gap-3">
                        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                            <i class="ri-file-list-3-line text-[32px] text-slate-400"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[14px] font-semibold text-slate-900">Belum ada permintaan</span>
                            <span class="text-[12px] text-slate-500">Permintaan user akan muncul di sini.</span>
                        </div>
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>