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

    <!-- Section A -->
    @include('components.complaints.user.form.section-a')

    <!-- Footer -->
    @include('components.complaints.user.form.footer')
</form>
