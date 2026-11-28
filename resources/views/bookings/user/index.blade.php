@extends('layouts.layout')
@section('content')
    <x-page-header title="Peminjaman Saya"
        description="Ajukan dan pantau peminjaman ruangan, gedung, serta barang untuk kegiatan Anda."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Peminjaman Saya']]">
        <a href="{{ route('my-booking.create') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]">
            <i class="ri-add-line text-[18px]"></i>
            <span>Tambah Peminjaman</span>
        </a>
    </x-page-header>

    @include('components.booking.user.card-summry')

    @include('components.booking.user.calendar')

    @include('components.booking.user.table')

    @push('scripts')
        <script>
            window.__SCHEDULES_INITIAL__ = @json($initialEvents);
        </script>
    @endpush
@endsection
