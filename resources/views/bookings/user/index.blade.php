@extends('layouts.layout')

@section('content')
    <x-page-header title="Peminjaman Saya"
        description="Ajukan dan pantau peminjaman ruangan, gedung, serta barang untuk kegiatan Anda."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Peminjaman Saya']]">
        <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
            href="{{ route('my-booking.create') }}">
            <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                <i class="ri-add-line"></i>
            </span>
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
