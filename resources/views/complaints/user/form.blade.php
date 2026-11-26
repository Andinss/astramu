@php
    $formComplaint = $complaint ?? null;
    $isEdit = (bool) $formComplaint;
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <section class="flex flex-col gap-5">
        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="ri-chat-3-line text-blue-700 text-[22px]"></i>
                <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">Detail Pengaduan</h2>
            </div>
            <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Kode Pengaduan -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="code">
                    Kode Pengaduan
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('code') border-red-400 @enderror"
                        id="code" name="code" type="text" readonly placeholder="Otomatis dibuat oleh sistem"
                        value="{{ old('code', $formComplaint?->code ?? ($generatedCode ?? '')) }}">
                    <i class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                @error('code')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Kode dibuat otomatis oleh sistem.</span>
                @enderror
            </div>

            <!-- Unit -->
            <div>
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="unitName">
                    Unit / Lembaga <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <input
                        class="w-full h-10 pl-9 pr-3.5 bg-slate-50 border border-slate-200 rounded-xl text-[13px] text-slate-900 cursor-not-allowed @error('unit_id') border-red-400 @enderror"
                        id="unitName" type="text" disabled
                        value="{{ $formComplaint?->unit?->name ?? (auth()->user()?->unit?->name ?? '-') }}">
                    <i
                        class="ri-building-2-line text-[18px] text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>

                {{-- Hidden input untuk kirim unit_id --}}
                <input type="hidden" name="unit_id"
                    value="{{ old('unit_id', $formComplaint?->unit_id ?? auth()->user()?->unit_id) }}">

                @error('unit_id')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500 mt-1 block">Unit mengikuti akun Anda yang sedang login.</span>
                @enderror
            </div>

            <!-- Ruangan -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="roomId">
                    Ruangan <span class="text-red-600">*</span>
                </label>
                <div class="relative">
                    <select
                        class="w-full h-10 pl-9 pr-8 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 appearance-none cursor-pointer transition-all @error('room_id') border-red-400 @enderror"
                        id="roomId" name="room_id" required>
                        <option value="" disabled @selected(!old('room_id', $formComplaint?->room_id))>Pilih Ruangan</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected(old('room_id', $formComplaint?->room_id) == $room->id)>{{ $room->name }}
                                ({{ $room->code }})</option>
                        @endforeach
                    </select>
                    <i
                        class="ri-door-open-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <i
                        class="ri-arrow-down-s-line pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-slate-500"></i>
                </div>
                @error('room_id')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Pesan -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="messageUser">
                    Pesan Pengaduan <span class="text-red-600">*</span>
                </label>
                <textarea
                    class="w-full min-h-[120px] px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('message_user') border-red-400 @enderror"
                    id="messageUser" name="message_user" required
                    placeholder="Jelaskan secara detail kerusakan atau masalah sarana prasarana yang Anda temui...">{{ old('message_user', $formComplaint?->message_user) }}</textarea>
                @error('message_user')
                    <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Upload Bukti Gambar -->
            <div class="md:col-span-2">
                <label class="block text-[13px] font-semibold text-slate-900 mb-1.5">
                    Bukti Foto <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>

                <div class="flex flex-col gap-4" data-image-upload data-image-alt="Foto Bukti Pengaduan">
                    @if ($isEdit && $formComplaint?->image_complaint)
                        <div
                            class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200">
                            <div class="flex items-center gap-3 min-w-0">
                                <img alt="Bukti"
                                    class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0"
                                    src="{{ asset('storage/' . $formComplaint->image_complaint) }}">
                                <div class="flex flex-col min-w-0">
                                    <span
                                        class="text-[13px] font-semibold text-slate-900 truncate">{{ basename($formComplaint->image_complaint) }}</span>
                                    <span class="text-[11px] text-slate-500">Foto saat ini • Akan diganti jika upload
                                        baru</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Dropzone -->
                    <label
                        class="p-6 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50 hover:bg-slate-50 flex flex-col items-center justify-center text-center cursor-pointer transition-colors group @error('image_complaint') border-red-400 @enderror"
                        data-image-dropzone>
                        <input accept="image/*" class="hidden" id="imageComplaint" name="image_complaint" type="file"
                            data-image-input />
                        <i
                            class="ri-upload-cloud-2-line text-[32px] text-slate-500 group-hover:text-blue-700 transition-colors mb-1.5"></i>
                        <p class="text-[13px] font-semibold text-slate-900">
                            Tarik file foto kerusakan ke sini, atau <span class="text-blue-700 hover:underline">pilih
                                berkas</span>
                        </p>
                        <span class="text-[11px] text-slate-500 mt-1">Mendukung JPG, PNG, atau WEBP (Maksimal 5
                            MB)</span>
                    </label>

                    @error('image_complaint')
                        <span class="text-[11px] text-red-600 block">{{ $message }}</span>
                    @else
                        <span class="text-[11px] text-slate-500 block">Kosongkan jika tidak ada foto bukti.</span>
                    @enderror
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">Pastikan laporan Anda valid dan dapat dipertanggungjawabkan.</p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-my-complaint') }}">Batal</a>
            <button
                class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $isEdit ? 'Perbarui' : 'Kirim Pengaduan' }}</span>
            </button>
        </div>
    </div>
</form>
