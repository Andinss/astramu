@php
    $formStudyProgram = $studyProgram ?? null;
    $isEdit = (bool) $formStudyProgram;

    $statusValue = old('is_active', $formStudyProgram?->is_active ? '1' : '0');
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8"
    id="formStudyProgram"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Informasi Program Studi -->
    @include('components.study-program.form.section-a')

    <!-- Footer -->
    @include('components.study-program.form.footer')
</form>