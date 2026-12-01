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

    <!-- Section A: Informasi Surat -->
    @include('components.archive.form.section-a')

    <!-- Section B: Berkas Surat -->
    @include('components.archive.form.section-b')

    <!-- Footer -->
    @include('components.archive.form.footer')
</form>
