{{-- Satu baris detail pengembalian (dipakai render awal & response AJAX). --}}
<div class="bg-white border border-slate-200 rounded-lg p-3 flex mt-5 flex-col gap-3"
    data-detail-row data-detail-type="{{ $isRoom ? 'room' : 'item' }}"
    data-detail-id="{{ $row->id }}" data-returned="{{ $row->isReturned() ? '1' : '0' }}">
    <div class="flex items-start justify-between gap-2">
        <div class="flex flex-col min-w-0">
            <span class="text-[13px] font-semibold text-slate-900 truncate">{{ $label }}</span>
            <span class="text-[11px] text-slate-500">{{ $sub }}</span>
        </div>
        @if ($row->isReturned())
            <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-500 text-white">Selesai</span>
        @else
            <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-amber-500 text-white">Belum Dikembalikan</span>
        @endif
    </div>

    @if ($row->isReturned())
        <div class="text-[11px] text-slate-500 flex flex-col gap-0.5">
            <span class="flex items-center gap-1.5"><i class="ri-checkbox-circle-line text-emerald-500"></i>
                Dikembalikan oleh {{ $row->returned_by ?? '-' }} &middot;
                {{ $row->returned_at?->format('d M Y, H:i') ?? '-' }}</span>
        </div>
    @else
        <div class="text-[11px] text-slate-500 flex items-center gap-1.5">
            <i class="ri-hourglass-line text-amber-500"></i> Menunggu bukti pengembalian dari peminjam
        </div>
    @endif

    @if ($row->return_image)
        <div class="flex items-center gap-2 flex-wrap mt-1">
            <a href="{{ asset('storage/' . $row->return_image) }}" target="_blank"
                class="block h-24 w-24 rounded-lg overflow-hidden border border-slate-200 relative group/img">
                <img class="w-full h-full object-cover" src="{{ asset('storage/' . $row->return_image) }}"
                    alt="Pengembalian">
                <div
                    class="absolute inset-0 bg-slate-900/40 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity">
                    <i class="ri-eye-line text-white text-[20px]"></i>
                </div>
            </a>
        </div>
    @endif
</div>
