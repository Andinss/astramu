<aside id="app-sidebar"
    class="fixed left-0 top-0 h-full w-64 bg-white border-r border-slate-200 z-50 flex flex-col justify-between shadow-[1px_0_4px_rgba(0,0,0,0.02)]">
    <div class="flex flex-col min-h-0 flex-1">
        <!-- Logo & Brand -->
        <div class="h-16 px-5 flex items-center justify-between gap-2 border-b border-slate-100 shrink-0">
            <a class="flex items-center gap-3 min-w-0 h-full" href="{{ route('dashboard') }}">
                <img alt="ASTRA Universitas Ma'soem" class="h-10 w-auto object-contain shrink-0 ms-9" 
                    src="{{ asset('logo/logo.png') }}">
            </a>

            <button type="button" data-sidebar-close aria-label="Tutup menu navigasi"
                class="shrink-0 p-1.5 -mr-1.5 rounded-lg text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                <i class="ri-close-line text-[20px]"></i>
            </button>
        </div>

        <!-- Navigasi -->
        <nav class="flex flex-col px-3 py-4 space-y-1 overflow-y-auto flex-1">
            @php
                /** @var \App\Models\User|null $authUser */
                $authUser = auth()->user();

                // tiap item punya 'module' → hanya tampil jika user punya akses modul itu.
                $menu = [
                    [
                        'module' => 'dashboard',
                        'label' => 'Dashboard',
                        'icon' => 'ri-dashboard-line',
                        'route' => 'dashboard',
                        'match' => ['dashboard'],
                    ],
                    [
                        'module' => 'inventories',
                        'label' => 'Inventaris',
                        'icon' => 'ri-archive-2-line',
                        'route' => 'data-inventory',
                        'match' => ['data-inventory', 'inventory.create'],
                    ],
                    [
                        'module' => 'supplies',
                        'label' => 'Persediaan',
                        'icon' => 'ri-stack-line',
                        'route' => 'data-supplie',
                        'match' => ['data-supplie', 'supplie.create'],
                    ],
                    [
                        'module' => 'item-requests',
                        'label' => 'Pengajuan Barang',
                        'icon' => 'ri-shopping-cart-2-line',
                        'route' => 'data-item-request',
                        'match' => ['data-item-request', 'item-request.show'],
                    ],
                    [
                        'module' => 'my-item-requests',
                        'label' => 'Pengajuan Saya',
                        'icon' => 'ri-file-list-3-line',
                        'route' => 'data-my-item-request',
                        'match' => ['data-my-item-request', 'my-item-request.create', 'my-item-request.edit'],
                    ],
                    [
                        'module' => 'bookings',
                        'label' => 'Peminjaman',
                        'icon' => 'ri-calendar-line',
                        'route' => 'data-booking',
                        'match' => ['data-booking', 'booking.show'],
                    ],
                    [
                        'module' => 'my-bookings',
                        'label' => 'Peminjaman Saya',
                        'icon' => 'ri-calendar-check-line',
                        'route' => 'data-my-booking',
                        'match' => ['data-my-booking', 'my-booking.create', 'my-booking.edit', 'my-booking.show'],
                    ],
                    [
                        'module' => 'schedule',
                        'label' => 'Jadwal',
                        'icon' => 'ri-calendar-todo-line',
                        'route' => 'data-schedule',
                        'match' => ['data-schedule'],
                    ],
                    [
                        'module' => 'academic-periods',
                        'label' => 'Tahun Ajaran',
                        'icon' => 'ri-calendar-2-line',
                        'route' => 'data-academic-period',
                        'match' => [
                            'data-academic-period',
                            'academic-period.create',
                            'academic-period.show',
                            'academic-period.edit',
                        ],
                    ],
             
                    [
                        'module' => 'rooms',
                        'label' => 'Ruangan',
                        'icon' => 'ri-door-open-line',
                        'route' => 'data-room',
                        'match' => ['data-room', 'room.create'],
                    ],
                    [
                        'module' => 'complaints',
                        'label' => 'Pengaduan Masuk',
                        'icon' => 'ri-customer-service-2-line',
                        'route' => 'data-complaint',
                        'match' => ['data-complaint', 'complaint.show', 'complaint.update'],
                    ],
                    [
                        'module' => 'my-complaints',
                        'label' => 'Pengaduan Saya',
                        'icon' => 'ri-feedback-line',
                        'route' => 'data-my-complaint',
                        'match' => ['data-my-complaint', 'my-complaint.create', 'my-complaint.show'],
                    ],
                    [
                        'module' => 'archives',
                        'label' => 'Arsip Surat',
                        'icon' => 'ri-mail-check-line',
                        'route' => 'data-archive',
                        'match' => ['data-archive', 'archive.create', 'archive.show'],
                    ],
                    [
                        'module' => 'users',
                        'label' => 'Pengguna',
                        'icon' => 'ri-user-3-line',
                        'route' => 'data-user',
                        'match' => ['data-user', 'user.create', 'user.edit'],
                    ],
                    [
                        'module' => 'units',
                        'label' => 'Unit',
                        'icon' => 'ri-team-line',
                        'route' => 'data-unit',
                        'match' => ['data-unit', 'unit.create', 'unit.edit'],
                    ],
                    [
                        'module' => 'roles',
                        'label' => 'Hak Akses',
                        'icon' => 'ri-git-repository-private-line',
                        'route' => 'data-role',
                        'match' => ['data-role', 'role.create', 'role.edit'],
                    ],
                    [
                        'module' => 'log-audits',
                        'label' => 'Log Audit',
                        'icon' => 'ri-history-line',
                        'route' => 'data-log-audit',
                        'match' => ['data-log-audit', 'log-audit.create'],
                    ],
                ];

                // Sembunyikan menu yang tidak diizinkan permission user.
                $menu = array_values(
                    array_filter($menu, function(array $item) use ($authUser) {
                        if (!$authUser) return false;

                        $roleSlug = $authUser->role?->slug; 

                        if ($item['module'] === 'my-complaints' && in_array($roleSlug, ['super-admin', 'admin-sarpras', 'admin-akademik'])) {
                            return false;
                        }

                        if ($item['module'] === 'complaints' && in_array($roleSlug, ['dosen', 'pimpinan', 'auditor'])) {
                            return false;
                        }

                        return $authUser->hasModule($item['module']);
                    })
                );
            @endphp

            @foreach ($menu as $item)
                @php
                    $url = $item['route'] ? route($item['route']) : '#';
                    $isActive = collect($item['match'])->contains(fn(string $name) => request()->routeIs($name));
                @endphp

                <a href="{{ $url }}" @if ($isActive) aria-current="page" @endif
                    @class([
                        'flex items-center gap-3 rounded-lg text-sm transition-colors',
                        'px-3.5 py-2.5 bg-blue-600 text-white font-semibold shadow-sm' => $isActive,
                        'px-3.5 py-2.5 text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' => !$isActive,
                    ])>
                    <i class="{{ $item['icon'] }} text-[20px] shrink-0"></i>
                    <span class="truncate">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>


    <div class="shrink-0 border-t border-slate-100 p-3">


        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="btn-loading w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors">
                <i class="ri-logout-box-r-line text-[20px]"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
