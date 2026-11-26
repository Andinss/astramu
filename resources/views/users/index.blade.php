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

    @include('components.user.card-summary')
    @include('components.user.table')

    @if (auth()->user()?->hasPermission('users.export') || auth()->user()?->hasPermission('users.import'))
    <x-export-import-modal id="modal-user" exportAction="{{ route('user.export') }}" importAction="{{ route('user.import') }}" printAction="{{ route('user.print') }}">
            <x-slot:exportFilters>
                <div class="flex flex-col gap-1.5 mb-4">
                    <label class="text-xs font-semibold text-slate-600">Role</label>
                    <select name="role" class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px]">
                        <option value="">Semua Role</option>
                        @foreach ($roles as $roleOption)
                            <option value="{{ $roleOption->slug }}">{{ $roleOption->name }} ({{ $roleOption->slug }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5 mb-4">
                    <label class="text-xs font-semibold text-slate-600">Status</label>
                    <select name="status" class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px]">
                        <option value="">Semua Status</option>
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </x-slot:exportFilters>

            <x-slot:importFilters>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600">Petunjuk Import</span>
                    <a href="{{ route('user.template') }}"
                        class="text-[12px] font-semibold text-blue-600 hover:underline">
                        Unduh Template Excel
                    </a>
                </div>
                <p class="text-[12px] text-slate-500">
                    Kolom wajib: <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">NAMA</code>,
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">USERNAME</code>,
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">EMAIL</code>,
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">ROLE</code> (kode role) &amp;
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">UNIT</code> (kode unit).
                    <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">KODE PENGGUNA</code> boleh kosong
                    agar sistem generate otomatis. <code class="font-mono bg-slate-100 px-1 rounded text-[11px]">STATUS</code>
                    isi Aktif / Nonaktif.
                </p>
            </x-slot:importFilters>
        </x-export-import-modal>
    @endif
@endsection
