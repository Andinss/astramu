<header id="app-topbar"
    class="fixed top-0 left-0 right-0 h-16 bg-white border-b border-slate-200/80 z-40 flex items-center gap-3 px-4 sm:px-8">
    <div class="flex items-center gap-4 ml-auto">

        @php
            $notifUser = auth()->user();
            $unreadNotifCount = $notifUser?->unreadNotifications()->whereDate('created_at', today())->count() ?? 0;
            $topNotifications = $notifUser
                ? $notifUser->notifications()->whereDate('created_at', today())->latest()->limit(5)->get()
                : collect();
        @endphp
        <div class="relative">
            <button id="notif-menu-button" type="button" aria-controls="notif-menu" aria-expanded="false"
                aria-haspopup="true" aria-label="Notifikasi"
                class="relative p-2 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors">
                <i class="ri-notification-3-line text-[22px]"></i>
                <span id="notif-badge"
                    class="absolute top-1.5 right-1.5 w-2 h-2 bg-amber-500 rounded-full ring-2 ring-white {{ $unreadNotifCount > 0 ? '' : 'hidden' }}"></span>
            </button>

            <div id="notif-menu" data-user-id="{{ auth()->id() }}"
                data-read-url-template="{{ route('notification.read', ['notification' => '__ID__']) }}"
                class="hidden fixed inset-x-2 top-[68px] w-auto rounded-xl bg-white border border-slate-200 shadow-lg shadow-slate-900/5 overflow-hidden z-50 sm:absolute sm:inset-x-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-80">
                <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-slate-900">Notifikasi</h3>
                        <span id="notif-count"
                            class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold {{ $unreadNotifCount > 0 ? '' : 'hidden' }}">{{ $unreadNotifCount }}</span>
                    </div>
                    <form id="notif-read-all-form" method="POST" action="{{ route('notification.read-all') }}"
                        class="{{ $unreadNotifCount > 0 ? '' : 'hidden' }}">
                        @csrf
                        <button type="submit"
                            class="text-[11px] font-semibold text-blue-600 hover:text-blue-700 hover:underline transition-colors">Tandai
                            dibaca</button>
                    </form>
                </div>

                <div id="notif-list" class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                    @foreach ($topNotifications as $notification)
                        @php
                            $data = $notification->data ?? [];
                            $isUnread = is_null($notification->read_at);
                            $icon = $data['icon'] ?? 'ri-notification-3-line';
                            $category = $data['category'] ?? 'general';

                            // Hanya baris ini yang diubah menjadi warna solid
                            $iconBg = match ($category) {
                                'booking' => 'bg-blue-600 text-white border-blue-600',
                                'item_request' => 'bg-indigo-600 text-white border-indigo-600',
                                'supply_request' => 'bg-emerald-600 text-white border-emerald-600',
                                'complaint' => 'bg-rose-600 text-white border-rose-600',
                                default => 'bg-slate-600 text-white border-slate-600',
                            };
                        @endphp
                        <a href="{{ route('notification.read', $notification->id) }}"
                            class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors relative">
                            <span
                                class="w-9 h-9 rounded-lg border flex items-center justify-center shrink-0 {{ $iconBg }}">
                                <i class="{{ $icon }} text-[18px]"></i>
                            </span>
                            <div class="flex flex-col min-w-0 flex-1">
                                <span
                                    class="text-[13px] {{ $isUnread ? 'font-semibold text-slate-900' : 'font-semibold text-slate-700' }} leading-snug">{{ $data['title'] ?? 'Notifikasi' }}</span>
                                <span
                                    class="text-[11px] text-slate-500 leading-snug mt-0.5">{{ $data['message'] ?? '-' }}</span>
                                <span
                                    class="text-[10px] text-slate-400 mt-1">{{ $notification->created_at?->diffForHumans() }}</span>
                            </div>
                            @if ($isUnread)
                                <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0 mt-1.5"></span>
                            @endif
                        </a>
                    @endforeach
                    <div id="notif-empty"
                        class="px-4 py-8 text-center text-[12px] text-slate-500 {{ $topNotifications->isEmpty() ? '' : 'hidden' }}">
                        Belum
                        ada notifikasi hari ini.</div>
                </div>

                <div class="p-1.5 border-t border-slate-100">
                    <a href="{{ route('data-notification') }}"
                        class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-[13px] font-semibold text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                        <i class="ri-eye-line text-[16px]"></i>
                        <span>Lihat Semua Notifikasi</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="h-6 w-px bg-slate-200"></div>

        <!-- Profil User -->
        <div class="relative">
            <button id="profile-menu-button" type="button" aria-controls="profile-menu" aria-expanded="false"
                aria-haspopup="true"
                class="flex items-center gap-3 cursor-pointer py-1 pl-1.5 pr-2 rounded-lg hover:bg-slate-50 transition-colors">
                <div
                    class="w-8 h-8 rounded-full border border-slate-200 flex items-center justify-center bg-slate-50 shrink-0 text-slate-500">
                    <i class="ri-user-line text-[18px]"></i>
                </div>
                <div class="flex flex-col text-left hidden sm:flex">
                    <span class="text-sm font-semibold text-slate-800 leading-tight"> {{ auth()->user()->name }}</span>
                    <span class="text-xs font-semibold text-slate-500 leading-tight">
                        {{ auth()->user()->username }}
                    </span>
                </div>
                <i class="ri-arrow-down-s-line text-slate-400 text-[18px]"></i>
            </button>

            <!-- Dropdown -->
            <div id="profile-menu"
                class="hidden absolute right-0 mt-2 w-60 rounded-xl bg-white border border-slate-200 shadow-lg shadow-slate-900/5 overflow-hidden">
                <div class="flex items-center gap-3 px-4 py-3 border-b border-slate-100">
                    <div
                        class="w-8 h-8 rounded-full border border-slate-200 flex items-center justify-center bg-slate-50 shrink-0 text-slate-500">
                        <i class="ri-user-line text-[18px]"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800 leading-tight truncate">
                            {{ auth()->user()->name }}</p>
                    </div>
                </div>

                <div class="p-1.5 space-y-0.5">
                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition-colors">
                        <i class="ri-user-line text-[18px]"></i>
                        <span>Profil Saya</span>
                    </a>
                </div>

                <div class="p-1.5 border-t border-slate-100">
                    <form method="POST" action="{{ route('logout') }}" data-logout-form>
                        @csrf
                        <button type="submit"
                            class="btn-loading w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-semibold text-red-600 hover:bg-red-50 hover:text-red-700 transition-colors">
                            <i class="ri-logout-box-r-line text-[18px]"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
