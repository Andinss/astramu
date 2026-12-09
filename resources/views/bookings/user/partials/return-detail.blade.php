{{-- Satu baris detail pengembalian (dipakai render awal & response AJAX). --}}
<div class="bg-white border border-slate-200 rounded-lg p-3 mt-5 flex flex-col gap-3"
    data-detail-row data-detail-type="{{ $isRoom ? 'room' : 'item' }}"
    data-detail-id="{{ $row->id }}" data-returned="{{ $row->isReturned() ? '1' : '0' }}">
    <div class="flex items-start justify-between gap-2">
        <div class="flex flex-col min-w-0">
            <span class="text-[13px] font-semibold text-slate-900 truncate">{{ $label }}</span>
            <span class="text-[11px] text-slate-500">{{ $sub }}</span>
        </div>

        @if ($row->isReturned())
            <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-500 text-white">
                Dikembalikan
            </span>
        @else
            <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-500 text-white ">
                Belum Dikembalikan
            </span>
        @endif
    </div>

    @php
        $canReturnNow = $row->date
            && $row->date->copy()->startOfDay()->lessThanOrEqualTo(now()->startOfDay());
    @endphp

    @if ($row->isReturned())
        <div class="text-[11px] text-slate-500 flex items-center gap-1.5">
            <i class="ri-checkbox-circle-line text-emerald-500"></i>
            Dikembalikan oleh {{ $row->returned_by ?? '-' }} &middot;
            {{ $row->returned_at?->format('d M Y, H:i') ?? '-' }}
        </div>

        @if ($row->return_image)
            <a href="{{ asset('storage/' . $row->return_image) }}" target="_blank"
                class="block h-20 w-20 rounded-lg overflow-hidden border border-slate-200" title="Foto pengembalian">
                <img class="w-full h-full object-cover" src="{{ asset('storage/' . $row->return_image) }}"
                    alt="Pengembalian">
            </a>
        @endif

        @if ($booking->status === 'approved')
            <details class="pt-3 border-t border-slate-100" {{ $errors->has('return_image') ? 'open' : '' }}>
                <summary class="cursor-pointer select-none text-[11px] font-semibold text-blue-700">
                    Ganti bukti pengembalian
                </summary>
                <form action="{{ route($isRoom ? 'my-booking.return-room' : 'my-booking.return-item', [$booking, $row]) }}"
                    method="POST" enctype="multipart/form-data"
                    class="flex flex-col gap-2.5 pt-2.5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                            Foto Bukti Pengembalian Baru <span class="text-red-600">*</span>
                        </label>
                        <input type="file" name="return_image" accept="image/jpeg,image/png,image/webp" required
                            class="w-full text-[12px] text-slate-600 file:me-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[12px] file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 file:cursor-pointer border border-slate-200 rounded-lg p-1.5">
                        @error('return_image')
                            <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full h-9 rounded-lg bg-blue-600 text-white hover:bg-blue-700 text-[12px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                        <i class="ri-save-3-line text-[15px]"></i>
                        <span>Simpan Bukti Baru</span>
                    </button>
                </form>
            </details>
        @endif
    @elseif ($booking->status === 'approved' && $canReturnNow)
        <form action="{{ route($isRoom ? 'my-booking.return-room' : 'my-booking.return-item', [$booking, $row]) }}"
            method="POST" enctype="multipart/form-data"
            class="flex flex-col gap-2.5 pt-3 border-t border-slate-100">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                    Foto Bukti Pengembalian <span class="text-red-600">*</span>
                </label>
                <input type="file" name="return_image" accept="image/jpeg,image/png,image/webp" required
                    class="w-full text-[12px] text-slate-600 file:me-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[12px] file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 file:cursor-pointer border border-slate-200 rounded-lg p-1.5">
                @error('return_image')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit"
                class="w-full h-9 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 text-[12px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                <i class="ri-upload-cloud-2-line text-[15px]"></i>
                <span>Unggah Bukti Pengembalian</span>
            </button>
        </form>
    @elseif ($booking->status === 'approved')
        <div class="text-[11px] text-slate-500 flex items-center gap-1.5">
            <i class="ri-calendar-line text-slate-400"></i>
            Pengembalian dapat diunggah pada tanggal
            {{ $row->date?->translatedFormat('d F Y') ?? '-' }}
        </div>
    @else
        <div class="text-[11px] text-slate-500 flex items-center gap-1.5">
            <i class="ri-hourglass-line text-slate-400"></i>
            Pengembalian dapat diunggah setelah pengajuan disetujui
        </div>
    @endif
</div>
