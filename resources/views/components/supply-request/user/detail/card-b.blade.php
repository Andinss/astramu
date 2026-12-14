    <!-- Right: Timeline Status -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50">
                    <h3 class="text-sm font-bold text-slate-900">Status Permintaan</h3>
                </div>
                <div class="p-5">
                    <ol class="relative border-l border-slate-200 ml-2 flex flex-col gap-5">
                        {{-- Step 1: Diajukan --}}
                        <li class="ml-4">
                            <span class="absolute -left-[9px] w-[18px] h-[18px] rounded-full bg-emerald-500 flex items-center justify-center ring-4 ring-white">
                                <i class="ri-check-line text-white text-[10px]"></i>
                            </span>
                            <div class="flex flex-col">
                                <span class="text-[13px] font-semibold text-slate-900">Diajukan</span>
                                <span class="text-[11px] text-slate-500">{{ $supplyRequest->created_at?->format('d M Y, H:i') }}</span>
                            </div>
                        </li>

                        {{-- Step 2: Selesai --}}
                        <li class="ml-4">
                            <span class="absolute -left-[9px] w-[18px] h-[18px] rounded-full flex items-center justify-center ring-4 ring-white
                                {{ $supplyRequest->status === 'Completed' ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                @if ($supplyRequest->status === 'Completed')
                                    <i class="ri-check-line text-white text-[10px]"></i>
                                @else
                                    <span class="w-2 h-2 rounded-full bg-white"></span>
                                @endif
                            </span>
                            <div class="flex flex-col">
                                <span class="text-[13px] font-semibold {{ $supplyRequest->status === 'Completed' ? 'text-slate-900' : 'text-slate-400' }}">
                                    Selesai
                                </span>
                                <span class="text-[11px] text-slate-500">
                                    {{ $supplyRequest->completed_at?->format('d M Y, H:i') ?? 'Menunggu konfirmasi admin' }}
                                </span>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>
        </div>