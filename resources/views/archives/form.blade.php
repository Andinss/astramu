@php
    $formArchive = $archive ?? null;
    $isEdit = (bool) $formArchive;

    // Opsi Tipe Surat
    $typeOptions = [
        'SK' => 'Surat Keputusan (SK)',
        'Usulan' => 'Usulan',
        'Pengadaan' => 'Pengadaan',
        'PCM' => 'PCM',
        'Ujian/Skripsi' => 'Ujian / Skripsi',
        'Legalitas' => 'Legalitas & Perijinan',
    ];
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formArchive"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif


    @include('components.archive.form.section-a')
    @include('components.archive.form.section-b')


    <!-- Footer -->
    <div class="pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-[12px] text-slate-500">
            Pastikan data arsip surat telah diverifikasi sebelum disimpan.
        </p>
        <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
            <a class="px-4 h-10 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-900 text-[13px] font-medium flex items-center justify-center transition-colors"
                href="{{ route('data-archive') }}">
                Batal
            </a>
            <button
                class="btn-loading px-6 h-10 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors"
                type="submit">
                <i class="ri-save-3-line text-[18px]"></i>
                <span>{{ $isEdit ? 'Perbarui Arsip' : 'Simpan Arsip' }}</span>
            </button>
        </div>
    </div>
</form>
