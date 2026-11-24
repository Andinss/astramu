{{-- Satu baris detail serah terima (dipakai render awal & response AJAX). --}}
<div class="bg-white border border-slate-200 rounded-lg p-3 flex mt-5 flex-col gap-3"
    data-detail-row data-detail-type="{{ $isRoom ? 'room' : 'item' }}"
    data-detail-id="{{ $row->id }}" data-returned="{{ $row->isReturned() ? '1' : '0' }}">
    <div class="flex items-start justify-between gap-2">
        <div class="flex flex-col min-w-0">
            <span class="text-[13px] font-semibold text-slate-900 truncate">{{ $label }}</span>
            <span class="text-[11px] text-slate-500">{{ $sub }}</span>
        </div>
        @if ($row->isReturned())
            <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Selesai</span>
        @elseif ($row->isHandedOver())
            <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-blue-50 text-blue-700 border border-blue-200">Diserahkan</span>
        @else
            <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-50 text-amber-800 border border-amber-200">Menunggu</span>
        @endif
    </div>

    @if (! $row->isHandedOver())
        <form action="{{ route($isRoom ? 'booking-room.handover' : 'booking-item.handover', $row) }}"
            method="POST" enctype="multipart/form-data" data-evidence-form="handover"
            class="flex flex-col gap-2.5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                    Foto Bukti Serah Terima <span class="text-red-600">*</span>
                </label>
                <input type="file" name="handover_image" accept="image/jpeg,image/png,image/webp" required
                    class="w-full text-[12px] text-slate-600 file:me-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[12px] file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 file:cursor-pointer border border-slate-200 rounded-lg p-1.5">
                @error('handover_image')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit"
                class="w-full h-9 rounded-lg bg-blue-600 text-white hover:bg-blue-700 text-[12px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                <i class="ri-hand-heart-line text-[15px]"></i>
                <span>Catat Serah Terima</span>
            </button>
        </form>
    @else
        <div class="text-[11px] text-slate-500 flex flex-col gap-0.5">
            <span class="flex items-center gap-1.5"><i class="ri-user-line text-slate-400"></i> Diserahkan oleh
                {{ $row->handed_by ?? '-' }} &middot;
                {{ $row->handed_at?->format('d M Y, H:i') ?? '-' }}</span>
            @if ($row->isReturned())
                <span class="flex items-center gap-1.5"><i class="ri-checkbox-circle-line text-emerald-500"></i>
                    Dikembalikan oleh {{ $row->returned_by ?? '-' }} &middot;
                    {{ $row->returned_at?->format('d M Y, H:i') ?? '-' }}</span>
            @else
                <span class="flex items-center gap-1.5"><i class="ri-hourglass-line text-amber-500"></i> Menunggu
                    bukti pengembalian dari peminjam</span>
            @endif
        </div>
    @endif

    @if ($row->handover_image || $row->return_image)
        <div class="flex items-center gap-2 flex-wrap mt-1">
            @if ($row->handover_image)
                <a href="{{ asset('storage/' . $row->handover_image) }}" target="_blank"
                    class="block h-24 w-24 rounded-lg overflow-hidden border border-slate-200 relative group/img">
                    <img class="w-full h-full object-cover" src="{{ asset('storage/' . $row->handover_image) }}"
                        alt="Serah terima">
                    <div
                        class="absolute inset-0 bg-slate-900/40 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity">
                        <i class="ri-eye-line text-white text-[20px]"></i>
                    </div>
                </a>
            @endif
            @if ($row->return_image)
                <a href="{{ asset('storage/' . $row->return_image) }}" target="_blank"
                    class="block h-24 w-24 rounded-lg overflow-hidden border border-slate-200 relative group/img">
                    <img class="w-full h-full object-cover" src="{{ asset('storage/' . $row->return_image) }}"
                        alt="Pengembalian">
                    <div
                        class="absolute inset-0 bg-slate-900/40 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity">
                        <i class="ri-eye-line text-white text-[20px]"></i>
                    </div>
                </a>
            @endif
        </div>
    @endif
</div>
