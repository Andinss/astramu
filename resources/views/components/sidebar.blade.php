<aside id="app-sidebar"
    class="fixed left-0 top-0 h-full w-64 bg-white border-r border-slate-200 z-[45] flex flex-col justify-between shadow-[1px_0_4px_rgba(0,0,0,0.02)]">
    <div class="flex flex-col min-h-0 flex-1">

        <div class="h-16 px-5 flex items-center justify-between gap-2 border-b border-slate-100 shrink-0">
            <a class="flex items-center gap-3 min-w-0 h-full" href="{{ route('dashboard') }}">
                <img alt="ASTRA Universitas Ma'soem" class="h-10 w-auto object-contain shrink-0 ms-10"
                    src="{{ asset('logo/logo.png') }}">
            </a>
        </div>

        <nav class="flex flex-col px-3 py-4 space-y-1.5 overflow-y-auto flex-1 custom-scrollbar">
            @php
                /** @var \App\Models\User|null $authUser */
                $authUser = auth()->user();

                $menuGroups = [
                    [
                        'group' => 'Utama',
                        'items' => [
                            [
                                'module' => 'dashboard',
                                'label' => 'Dashboard',
                                'icon' => 'ri-dashboard-line',
                                'route' => 'dashboard',
                                'match' => ['dashboard'],
                            ],
                        ]
                    ],
                    [
                        'group' => 'Aset',
                        'icon' => 'ri-box-3-line',
                        'items' => [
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
                                'match' => ['data-supplie', 'supplie.create', 'supplie.show', 'supplie.edit'],
                            ],
                            [
                                'module' => 'supplies',
                                'label' => 'Permintaan',
                                'icon' => 'ri-file-list-3-line',
                                'route' => 'supply-request.index',
                                'match' => ['supply-request.index', 'supply-request.show'],
                            ],
                        ]
                    ],
                    [
                        'group' => 'Jadwal & Ruang',
                        'icon' => 'ri-calendar-event-line',
                        'items' => [
                            [
                                'module' => 'bookings',
                                'label' => 'Peminjaman',
                                'icon' => 'ri-calendar-line',
                                'route' => 'data-booking',
                                'match' => ['data-booking', 'booking.show'],
                            ],
                            [
                                'module' => 'schedule',
                                'label' => 'Jadwal',
                                'icon' => 'ri-time-line',
                                'route' => 'data-schedule',
                                'match' => ['data-schedule'],
                            ],
                            [
                                'module' => 'academic-periods',
                                'label' => 'Tahun Ajaran',
                                'icon' => 'ri-calendar-2-line',
                                'route' => 'data-academic-period',
                                'match' => ['data-academic-period', 'academic-period.create', 'academic-period.show', 'academic-period.edit'],
                            ],
                            [
                                'module' => 'study-programs',
                                'label' => 'Program Studi',
                                'icon' => 'ri-graduation-cap-line',
                                'route' => 'data-study-program',
                                'match' => ['data-study-program', 'study-program.create', 'study-program.edit'],
                            ],
                            [
                                'module' => 'rooms',
                                'label' => 'Ruangan',
                                'icon' => 'ri-door-open-line',
                                'route' => 'data-room',
                                'match' => ['data-room', 'rooms.create'],
                            ],
                        ]
                    ],
                    [
                        'group' => 'Layanan',
                        'icon' => 'ri-service-line',
                        'items' => [
                            [
                                'module' => 'item-requests',
                                'label' => 'Pengajuan',
                                'icon' => 'ri-shopping-cart-2-line',
                                'route' => 'data-item-request',
                                'match' => ['data-item-request', 'item-request.show'],
                            ],
                            [
                                'module' => 'complaints',
                                'label' => 'Pengaduan',
                                'icon' => 'ri-customer-service-2-line',
                                'route' => 'data-complaint',
                                'match' => ['data-complaint', 'complaint.show', 'complaint.update'],
                            ],
                            [
                                'module' => 'archives',
                                'label' => 'Arsip Surat',
                                'icon' => 'ri-mail-check-line',
                                'route' => 'data-archive',
                                'match' => ['data-archive', 'archive.create', 'archive.show'],
                            ],
                        ]
                    ],
                    [
                        'group' => 'Aktivitas Saya',
                        'icon' => 'ri-user-line',
                        'items' => [
                            [
                                'module' => 'my-bookings',
                                'label' => 'Peminjaman Saya',
                                'icon' => 'ri-calendar-check-line',
                                'route' => 'data-my-booking',
                                'match' => ['data-my-booking', 'my-booking.create', 'my-booking.edit', 'my-booking.show'],
                            ],
                            [
                                'module' => 'my-supplies',
                                'label' => 'Persediaan',
                                'icon' => 'ri-inbox-archive-line',
                                'route' => 'data-my-supply',
                                'match' => ['data-my-supply', 'my-supply.show'],
                            ],
                            [
                                'module' => 'my-supplies',
                                'label' => 'Permintaan Saya',
                                'icon' => 'ri-file-list-3-line',
                                'route' => 'my-supply-request.index',
                                'match' => ['my-supply-request.index', 'my-supply-request.show'],
                            ],
                            [
                                'module' => 'my-item-requests',
                                'label' => 'Pengajuan Saya',
                                'icon' => 'ri-file-list-3-line',
                                'route' => 'data-my-item-request',
                                'match' => ['data-my-item-request', 'my-item-request.create', 'my-item-request.edit'],
                            ],
                            [
                                'module' => 'my-complaints',
                                'label' => 'Pengaduan Saya',
                                'icon' => 'ri-feedback-line',
                                'route' => 'data-my-complaint',
                                'match' => ['data-my-complaint', 'my-complaint.create', 'my-complaint.show'],
                            ],
                        ]
                    ],
                    [
                        'group' => 'Sistem',
                        'icon' => 'ri-settings-4-line',
                        'items' => [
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
                        ]
                    ],
                ];

                // Filter item menu berdasarkan akses user
                foreach ($menuGroups as $gKey => $group) {
                    if (!isset($group['items'])) continue;

                    $filteredItems = array_values(array_filter($group['items'], function(array $item) use ($authUser) {
                        if (!$authUser) return false;
                        return $authUser->hasModule($item['module']);
                    }));

                    $menuGroups[$gKey]['items'] = $filteredItems;
                }

                // Buang group yang kosong
                $menuGroups = array_values(array_filter($menuGroups, fn($g) => !empty($g['items'])));
            @endphp

            @foreach ($menuGroups as $group)
                @php
                    $isGroupActive = false;
                    foreach ($group['items'] as $item) {
                        if (collect($item['match'])->contains(fn(string $name) => request()->routeIs($name))) {
                            $isGroupActive = true;
                            break;
                        }
                    }
                @endphp

                @if (!isset($group['icon']))
                    @foreach ($group['items'] as $item)
                        @php
                            $url = $item['route'] ? route($item['route']) : '#';
                            $isActive = collect($item['match'])->contains(fn(string $name) => request()->routeIs($name));
                        @endphp
                        <a href="{{ $url }}" @if ($isActive) aria-current="page" @endif
                            @class([
                                'flex items-center gap-3 rounded-lg text-sm transition-colors mb-1',
                                'px-3.5 py-2.5 bg-yellow-100 text-yellow-900 font-semibold' => $isActive,
                                'px-3.5 py-2.5 text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' => !$isActive,
                            ])>
                            <i class="{{ $item['icon'] }} text-[20px] shrink-0 @if($isActive) text-yellow-700 @else text-slate-400 @endif"></i>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                @else
                    <details class="group" @if($isGroupActive) open @endif>
                        <summary class="flex items-center justify-between px-3.5 py-2.5 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer transition-colors list-none [&::-webkit-details-marker]:hidden @if($isGroupActive) text-yellow-900 bg-yellow-100/60 @endif">
                            <div class="flex items-center gap-3">
                                <i class="{{ $group['icon'] }} text-[20px] shrink-0 @if($isGroupActive) text-yellow-700 @else text-slate-500 @endif transition-colors group-hover:text-slate-700"></i>
                                <span class="truncate">{{ $group['group'] }}</span>
                            </div>
                            <i class="ri-arrow-down-s-line text-[18px] text-slate-400 transition-transform duration-200 group-open:rotate-180"></i>
                        </summary>

                        <div class="mt-1 mb-2 ml-4 pl-3 border-l border-slate-100 flex flex-col space-y-1">
                            @foreach ($group['items'] as $item)
                                @php
                                    $url = $item['route'] ? route($item['route']) : '#';
                                    $isActive = collect($item['match'])->contains(fn(string $name) => request()->routeIs($name));
                                @endphp
                                <a href="{{ $url }}" @if ($isActive) aria-current="page" @endif
                                    @class([
                                        'flex items-center gap-3 rounded-lg text-[13.5px] transition-colors',
                                        'px-3 py-2 bg-yellow-100 text-yellow-900 font-semibold' => $isActive,
                                        'px-3 py-2 text-slate-600 font-medium hover:bg-slate-50 hover:text-slate-900' => !$isActive,
                                    ])>
                                    <i class="{{ $item['icon'] }} text-[18px] shrink-0 @if($isActive) text-yellow-700 @else text-slate-400 @endif"></i>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </details>
                @endif
            @endforeach
        </nav>
    </div>

    <div class="shrink-0 border-t border-slate-100 p-3">
        <form method="POST" action="{{ route('logout') }}" data-logout-form>
            @csrf
            <button type="submit"
                class="btn-loading w-full flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors">
                <i class="ri-logout-box-r-line text-[20px]"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>