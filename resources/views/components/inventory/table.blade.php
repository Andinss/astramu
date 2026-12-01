<!-- Table -->
    <table data-table data-search-placeholder="Cari kode aset, nama, atau kategori..."
        data-label="data inventaris" data-total-label="Inventaris" data-page-size="10" data-page-sizes="10,25,50,100"
        class="w-full text-left border-collapse">
        <thead>
            <tr
                class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                <th class="py-3.5 px-5">KODE ASET</th>
                <th class="py-3.5 px-5">NAMA ASET</th>
                <th class="py-3.5 px-5">STOK</th>
                <th class="py-3.5 px-5">KATEGORI</th>
                <th class="py-3.5 px-5">LOKASI</th>
                <th class="py-3.5 px-5">NILAI</th>
                <th class="py-3.5 px-5 text-center">KONDISI</th>
                <th class="py-3.5 px-5 text-right w-20">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
            @forelse ($inventories as $inventory)
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold text-slate-900 bg-yellow-400">#{{ $inventory->code }}</span>
                    </td>
                    <td class="py-3.5 px-5">
                        <div class="flex flex-col">
                            <span class="font-semibold text-slate-900 leading-snug">{{ $inventory->name }}</span>
                            <span class="text-xs text-slate-500 font-normal">{{ $inventory->brand ?? '-' }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $inventory->quantity }} {{ $inventory->unit ?? '-' }}
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap">
                        <span
                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium capitalize text-white bg-blue-600">
                            {{ $inventory->category }}</span>
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        {{ $inventory->room?->name ?? '-' }}
                    </td>
                    <td class="py-3.5 px-5 whitespace-nowrap text-slate-700 font-medium">
                        Rp {{ number_format($inventory->price, 0, ',', '.') }}
                    </td>
                    <td class="py-3.5 px-5 text-center whitespace-nowrap">
                        @if ($inventory->condition === 'baik')
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-emerald-500">
                                Baik
                            </span>
                        @elseif ($inventory->condition === 'diperbaiki')
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-amber-500">
                                Diperbaiki
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-red-500">
                                Rusak
                            </span>
                        @endif
                    </td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1 justify-end">
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Lihat Detail" href="{{ route('inventory.show', $inventory) }}">
                                <i class="ri-eye-line text-[18px]"></i>
                            </a>
                            <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                title="Ubah Inventaris" href="{{ route('inventory.edit', $inventory) }}">
                                <i class="ri-edit-line text-[18px]"></i>
                            </a>
                            <button
                                class="btn-ajax-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                title="Hapus" type="button" data-url="{{ route('inventory.destroy', $inventory) }}"
                                data-confirm-message="Hapus inventaris ini beserta seluruh data terkait?">
                                <i class="ri-delete-bin-line text-[18px]"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="py-16 px-5">
                        <div class="flex flex-col items-center justify-center text-center gap-3">
                            <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center">
                                <i class="ri-archive-2-line text-[32px] text-slate-400"></i>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[14px] font-semibold text-slate-900">Belum ada data inventaris</span>
                                <span class="text-[12px] text-slate-500">Data inventaris akan muncul di sini setelah ditambahkan.</span>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>