@php
    $formAcademicPeriod = $academicPeriod ?? null;
    $isEdit = (bool) $formAcademicPeriod;
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formAcademicPeriod"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Informasi Periode Akademik -->
    @include('components.academic-period.form.section-a')

    <!-- Footer -->
    @include('components.academic-period.form.footer')
</form>