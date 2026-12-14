    <table data-table data-search-placeholder="Cari kode barang, nama, atau kategori..."
        data-label="data persediaan" data-total-label="Persediaan" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE</th>
                <th class="py-3.5 px-5">NAMA BARANG</th>
                <th class="py-3.5 px-5">KATEGORI</th>
                <th class="py-3.5 px-5">STOK</th>
                <th class="py-3.5 px-5">HARGA</th>
                <th class="py-3.5 px-5">TANGGAL PEROLEHAN</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($supplies as $supply)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-slate-900 bg-yellow-400">#{{ $supply->code }}</span>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $supply->name }}</span>
                            <span class="text-xs text-slate-500 font-normal">{{ $supply->brand ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium capitalize text-white bg-blue-600">
                            {{ $supply->category }}</span>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $supply->quantity }} {{ $supply->unit }}
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $supply->formatted_price }}
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                        {{ $supply->acquired_at ? $supply->acquired_at->format('d M Y') : '-' }}
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Lihat Detail" href="{{ route('supplie.show', $supply) }}">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Ubah Persediaan" href="{{ route('supplie.edit', $supply) }}">
                                <i class="ri-edit-line text-[18px]"></i>
                            </a>
                            <button
                                class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Hapus" type="button" data-url="{{ route('supplie.destroy', $supply) }}"
                                data-confirm-message="Hapus persediaan ini beserta seluruh riwayat permintaannya?">
                                <i class="ri-delete-bin-line text-[18px]"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data persediaan</span>
                                <span class="text-[12px] text-slate-500">Data persediaan akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>