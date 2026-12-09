<!-- Stat Cards -->
@php
    $totalUsers = $users->count();
    $activeUsers = $users->where('is_active', true)->count();
    $inactiveUsers = $users->where('is_active', false)->count();
    $totalRoles = $users->pluck('role_id')->filter()->unique()->count();
@endphp

<div data-summary-cards="user" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Card 1: Total Pengguna -->
    <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Total Pengguna</span>
            <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $totalUsers }}</span>
            <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-group-line text-[14px]"></i>Akun terdaftar
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
            <i class="ri-group-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 2: Pengguna Aktif -->
    <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Pengguna Aktif</span>
            <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $activeUsers }}</span>
            <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-user-follow-line text-[14px]"></i>Dapat mengakses sistem
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
            <i class="ri-user-follow-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 3: Pengguna Nonaktif -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Pengguna Nonaktif</span>
            <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $inactiveUsers }}</span>
            <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                <i class="ri-user-forbid-line text-[14px]"></i>Akses ditangguhkan
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
            <i class="ri-user-forbid-line text-[24px]"></i>
        </div>
    </div>

    <!-- Card 4: Total Peran -->
    <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-xs font-medium text-slate-500 mb-1">Total Peran</span>
            <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $totalRoles }}</span>
            <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                <i class="ri-shield-user-line text-[14px]"></i>Role digunakan
            </span>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
            <i class="ri-shield-user-line text-[24px]"></i>
        </div>
    </div>
</div>