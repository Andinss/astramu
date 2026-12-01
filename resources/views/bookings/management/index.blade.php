@extends('layouts.layout')

@section('content')
    <x-page-header title="Peminjaman"
        description="Kelola peminjaman ruangan dan fasilitas sarana dan prasarana."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Peminjaman', 'url']]">
        @if (auth()->user()?->hasPermission('bookings.export'))
        <button type="button" data-modal-open="modal-export-booking"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                    <i class="ri-download-2-line text-[18px]"></i>
                    <span>Export</span>
                </button>
        @endif
        @if (auth()->user()?->hasPermission('bookings.create'))
        <a href="{{ route('booking.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]">
            <i class="ri-add-line text-[18px]"></i>
            <span>Tambah Peminjaman</span>
        </a>
        @endif
    </x-page-header>

        @include('components.booking.management.card-summry')

        @include('components.booking.management.calendar')

        @include('components.booking.management.table')

    @push('scripts')
        <script>
            window.__SCHEDULES_INITIAL__ = @json($initialEvents);
        </script>
    @endpush

    @if (auth()->user()?->hasPermission('bookings.export'))
    <x-export-modal id="modal-export-booking" exportAction="{{ route('booking.export') }}" printAction="{{ route('booking.print') }}">
            <x-slot:exportFilters>
                @include('components.booking.management.export-filter')
            </x-slot:exportFilters>
        </x-export-modal>
    @endif
@endsection
