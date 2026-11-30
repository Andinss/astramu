@php
    $formBooking = $booking ?? null;
    $isEdit = (bool) $formBooking;

    // Mode: room, item, atau both
    $bookingMode = old('booking_mode', $formBooking->booking_mode ?? 'both');
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formBooking"
    enctype="multipart/form-data">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    @if (request('from'))
        <input type="hidden" name="from" value="{{ request('from') }}">
    @endif

    @include('components.booking.user.form.section-a')
    @include('components.booking.user.form.section-b')
    @include('components.booking.user.form.section-c')
    @include('components.booking.user.form.section-d')
    @include('components.booking.user.form.section-e')

    @include('components.booking.user.form.footer')
</form>

<script>
    function applyBookingMode(mode) {
        const sectionRoom = document.getElementById('section-room');
        const sectionItem = document.getElementById('section-item');
        const roomSelect = document.getElementById('roomId');

        sectionRoom.classList.toggle('hidden', !(mode === 'room' || mode === 'both'));
        sectionItem.classList.toggle('hidden', !(mode === 'item' || mode === 'both'));

        // Ruangan hanya satu — required diatur sesuai mode, supaya select
        // ruangan yang tersembunyi (mode Barang Saja) tidak memblokir submit.
        if (roomSelect) {
            roomSelect.required = (mode === 'room' || mode === 'both');
        }
    }

    document.querySelectorAll('input[name="booking_mode"]').forEach(radio => {
        radio.addEventListener('change', function() {
            applyBookingMode(this.value);
        });

        // Terapkan mode awal saat halaman dimuat (mis. edit booking).
        if (radio.checked) {
            applyBookingMode(radio.value);
        }
    });
</script>
