@extends('layouts.layout')

@section('content')
    <x-page-header title="Pengguna" description="Kelola akun pengguna, lembaga, jabatan, dan hak akses sistem AstraMU."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('dashboard')],
            ['label' => 'Pengguna', 'url' => route('data-user')],
        ]">

        <div class="flex items-center gap-2">

            @if (auth()->user()?->hasPermission('users.export') || auth()->user()?->hasPermission('users.import'))
            <button type="button" data-modal-open="modal-user"
                            class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-lg shadow-sm transition-all">
                            <i class="ri-upload-cloud-2-line text-[18px]"></i>
                            <span>Export / Import</span>
                        </button>
            @endif

            <!-- Tombol Tambah Pengguna -->
            <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
                href="{{ route('user.create') }}">
                <i class="ri-add-line text-[19px] text-[#facc15] font-bold"></i>
                <span>Tambah Pengguna</span>
            </a>
        </div>
    </x-page-header>

    <!-- Card Summary -->
    @include('components.user.card-summary')

    <!-- Tabel Pengguna -->
    @include('components.user.table')

    @if (auth()->user()?->hasPermission('users.export') || auth()->user()?->hasPermission('users.import'))
    <x-export-import-modal id="modal-user" exportAction="{{ route('user.export') }}" importAction="{{ route('user.import') }}" printAction="{{ route('user.print') }}">
            <x-slot:exportFilters>
                @include('components.user.export-filter')
            </x-slot:exportFilters>

            <x-slot:importFilters>
                @include('components.user.import-filter')
            </x-slot:importFilters>
        </x-export-import-modal>
    @endif
@endsection
