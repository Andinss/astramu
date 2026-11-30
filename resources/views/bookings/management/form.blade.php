{{-- Form booking management: memakai form & komponen yang sama dengan pengajuan user --}}
@include('bookings.user.form', [
    'action'      => $action,
    'method'      => $method,
    'booking'     => $booking,
    'units'       => $units,
    'rooms'       => $rooms,
    'inventories' => $inventories,
])
