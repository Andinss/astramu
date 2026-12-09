    <!-- Right Column (4 cols) -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Tindak Lanjut</h3>
                    <i class="ri-shield-check-line text-blue-600"></i>
                </div>
                <form action="{{ route('complaint.update', $complaint) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-[12px] font-semibold text-slate-700 mb-1.5">Ubah Status</label>
                        <div class="relative">
                            <select name="status" id="statusSelect" required class="w-full h-10 pl-9 pr-3 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
                                <option value="" disabled @selected(!old('status', $complaint->status))>Pilih Status</option>
                                <option value="Pending" @selected(old('status', $complaint->status) === 'Pending')>Pending</option>
                                <option value="In Progress" @selected(old('status', $complaint->status) === 'In Progress')>In Progress</option>
                                <option value="Completed" @selected(old('status', $complaint->status) === 'Completed')>Completed</option>
                                <option value="Rejected" @selected(old('status', $complaint->status) === 'Rejected')>Rejected (Ditolak)</option>
                            </select>
                            <i class="ri-flag-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[12px] font-semibold text-slate-700 mb-1.5">Pesan Balasan (Admin)</label>
                        <textarea name="message_admin" maxlength="1000" class="w-full min-h-[100px] px-3 py-2 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600" placeholder="Tambahkan tanggapan...">{{ old('message_admin', $complaint->message_admin) }}</textarea>
                    </div>

                    <!-- Dropzone Upload -->
                    <div id="uploadResponseContainer" class="flex flex-col gap-4 {{ old('status', $complaint->status) === 'Completed' ? '' : 'hidden' }}">
                        <div class="flex flex-col gap-4" data-image-upload data-image-alt="Foto Perbaikan">                          
                            @if ($complaint->image_response)
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img alt="Bukti Perbaikan" class="w-12 h-12 rounded-lg object-cover border border-slate-200 shrink-0" src="{{ asset('storage/' . $complaint->image_response) }}">
                                        <div class="flex flex-col min-w-0">
                                            <span class="text-[13px] font-semibold text-slate-900 truncate">{{ basename($complaint->image_response) }}</span>
                                            <span class="text-[11px] text-slate-500">Foto saat ini • Akan diganti jika upload baru</span>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <label class="p-4 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50 hover:bg-slate-50 flex flex-col items-center justify-center text-center cursor-pointer transition-colors group @error('image_response') field-invalid @enderror" data-image-dropzone>
                                <input accept="image/png,image/jpeg,image/webp" class="hidden" id="imageResponse" name="image_response" type="file" data-image-input/>
                                <i class="ri-upload-cloud-2-line text-[24px] text-slate-500 group-hover:text-blue-700 transition-colors mb-1"></i>
                                <p class="text-[12px] font-semibold text-slate-900">
                                    Unggah Bukti Perbaikan <span class="text-red-500">*</span>
                                </p>
                                <span class="text-[10px] text-slate-500 mt-0.5">Wajib diisi jika status Completed</span>
                            </label>
                            
                            @error('image_response')
                                <span class="text-[11px] text-red-600 block">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <button type="submit" class="w-full h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm">
                        <i class="ri-save-3-line text-[18px]"></i> Simpan Tindak Lanjut
                    </button>
                </form>
                <div class="mt-4 pt-3 border-t border-slate-100">
                    <a href="{{ route('data-complaint') }}" class="w-full h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center gap-2">
                        <i class="ri-arrow-left-line text-[18px]"></i> Kembali
                    </a>
                </div>
            </div>
        </div>