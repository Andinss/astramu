            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Foto Ruangan</h3>
                    @php
                        $images = $room->image_room ?? [];
                        if (is_string($images)) {
                            $images = json_decode($images, true) ?: [];
                        }
                    @endphp
                    <span class="text-xs text-slate-400">{{ count($images) }} Gambar</span>
                </div>
                <div class="p-4 flex flex-col gap-4">
                    @if (count($images) > 0)
                        <!-- Looping semua gambar secara vertikal -->
                        @foreach ($images as $image)
                            <div class="relative w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                                <img class="w-full h-full object-cover"
                                    data-alt="Foto Ruangan {{ $room->code }}"
                                    src="{{ asset('storage/' . $image) }}">
                                <span class="absolute bottom-2 left-2 bg-slate-900/80 text-white text-[10px] font-medium px-2 py-0.5 rounded backdrop-blur-sm">
                                    Code: #{{ $room->code }}
                                </span>
                            </div>
                        @endforeach

                        <p class="text-xs text-slate-500 text-center italic mt-1">
                            Foto Ruangan {{ $room->code }}
                        </p>
                    @else
                        <!-- Tampilan jika tidak ada gambar -->
                        <div class="w-full h-52 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 flex flex-col items-center justify-center gap-2">
                            <i class="ri-image-2-line text-[40px] text-slate-400"></i>
                            <span class="text-xs text-slate-500">Belum ada foto ruangan</span>
                        </div>
                    @endif
                </div>
            </div>
