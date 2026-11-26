@extends('layouts.layout')
@section('content')
    <x-page-header title="Detail Pengaduan" description="Periksa laporan dan berikan tindak lanjut."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Pengaduan', 'url' => route('data-complaint')], ['label' => 'Review']]" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column (8 cols) -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-sm bg-blue-600"></span>
                        <h2 class="text-base font-bold text-slate-900">Informasi Pengaduan</h2>
                    </div>
                    <span class="font-mono text-xs text-slate-500 bg-white px-2 py-1 border border-slate-200 rounded">#{{ $complaint->code }}</span>
                </div>
                <div class="p-6">
                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-5 gap-x-6 mb-6">
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Pelapor</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5"><i class="ri-user-line text-slate-500 text-sm"></i>{{ $complaint->user?->name ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Unit / Lembaga</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5"><i class="ri-building-2-line text-slate-500 text-sm"></i>{{ $complaint->unit?->name ?? '-' }}</dd>
                        </div>
                        <div class="md:col-span-2">
                            <dt class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Ruangan Bermasalah</dt>
                            <dd class="text-sm font-medium text-slate-800 flex items-center gap-1.5"><i class="ri-door-line text-slate-500 text-sm"></i>{{ $complaint->room?->name ?? '-' }}</dd>
                        </div>
                    </dl>
                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex flex-col md:flex-row gap-5">
                            
                            <!-- Kolom Foto Bukti -->
                            @if ($complaint->image_complaint)
                                <div class="w-full md:w-5/12 shrink-0">
                                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-2">Foto Bukti:</span>
                                    <div class="w-full h-40 bg-slate-100 rounded-xl overflow-hidden border border-slate-200">
                                        <img class="w-full h-full object-cover cursor-pointer hover:scale-105 transition-transform" 
                                            src="{{ asset('storage/' . $complaint->image_complaint) }}" 
                                            onclick="window.open(this.src, '_blank')"
                                            title="Klik untuk memperbesar">
                                    </div>
                                </div>
                            @endif

                            <!-- Kolom Pesan -->
                            <div class="w-full {{ $complaint->image_complaint ? 'md:w-7/12' : '' }} flex flex-col">
                                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block mb-2">Pesan dari Pengguna:</span>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-sm text-slate-700 leading-relaxed flex-1 overflow-y-auto">
                                    {{ $complaint->message_user }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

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
                            <select name="status" id="statusSelect" class="w-full h-10 pl-9 pr-3 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600">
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
                        <textarea name="message_admin" class="w-full min-h-[100px] px-3 py-2 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600" placeholder="Tambahkan tanggapan...">{{ old('message_admin', $complaint->message_admin) }}</textarea>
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

                            <label class="p-4 border-2 border-dashed border-slate-200 rounded-xl bg-slate-50/50 hover:bg-slate-50 flex flex-col items-center justify-center text-center cursor-pointer transition-colors group @error('image_response') border-red-400 @enderror" data-image-dropzone>
                                <input accept="image/*" class="hidden" id="imageResponse" name="image_response" type="file" data-image-input/>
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
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('statusSelect');
            const uploadContainer = document.getElementById('uploadResponseContainer');
            const fileInput = document.getElementById('imageResponse');

            function toggleUpload() {
                if (statusSelect.value === 'Completed') {
                    uploadContainer.classList.remove('hidden');
                    fileInput.removeAttribute('disabled'); 
                } else {
                    uploadContainer.classList.add('hidden');
                    fileInput.value = ''; 
                }
            }

            toggleUpload();

            statusSelect.addEventListener('change', toggleUpload);
        });
    </script>
@endsection