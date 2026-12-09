@extends('layouts.layout')
@section('title', 'AstraMU | Notifikasi')
@section('content')
    <x-page-header title="Notifikasi" description="Pemberitahuan hari ini terkait peminjaman, pengajuan pengadaan, persediaan, dan pengaduan sarpras."
        :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Notifikasi']]"/>

    @php
        $tabs = [
            ['key' => 'all', 'label' => 'Semua', 'count' => $counts['all'] ?? 0],
            ['key' => 'unread', 'label' => 'Belum Dibaca', 'count' => $counts['unread'] ?? 0, 'count_class' => 'text-amber-600 font-semibold'],
            ['key' => 'booking', 'label' => 'Peminjaman', 'count' => $counts['booking'] ?? 0],
            ['key' => 'item_request', 'label' => 'Pengajuan Pengadaan', 'count' => $counts['item_request'] ?? 0],
            ['key' => 'supply_request', 'label' => 'Persediaan & Aset', 'count' => $counts['supply_request'] ?? 0],
            ['key' => 'complaint', 'label' => 'Pengaduan Sarpras', 'count' => $counts['complaint'] ?? 0],
        ];
    @endphp

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 py-1">
        <div class="flex items-center gap-6 overflow-x-auto" id="notif-tabs">
            @foreach($tabs as $i => $tab)
                <button type="button"
                    data-notif-tab="{{ $tab['key'] }}"
                    class="notif-tab text-xs {{ $i === 0 ? 'font-semibold text-blue-700 border-blue-600' : 'font-medium text-slate-500 border-transparent hover:text-slate-800 hover:border-slate-300' }} pb-2 border-b-2 whitespace-nowrap transition-all">
                    {{ $tab['label'] }}
                    <span class="{{ $tab['count_class'] ?? 'text-slate-400 font-normal' }} ml-0.5" data-tab-count="{{ $tab['key'] }}">{{ $tab['count'] }}</span>
                </button>
            @endforeach
        </div>

        @if(($counts['unread'] ?? 0) > 0)
            <form method="POST" action="{{ route('notification.read-all') }}">
                @csrf
                <button type="submit" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline whitespace-nowrap">
                    Tandai semua dibaca
                </button>
            </form>
        @endif
    </div>

    <div class="space-y-2 mt-2">
        <div class="flex items-center justify-between text-xs text-slate-400 font-medium px-1 pt-2">
            <span class="uppercase tracking-wider text-[11px] font-semibold text-slate-500">Hari Ini</span>
            <span>{{ now()->translatedFormat('d M Y') }}</span>
        </div>

        <div class="bg-white rounded-lg border border-slate-200/80 divide-y divide-slate-100 shadow-sm" id="notif-list">
            @forelse($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $isUnread = is_null($notification->read_at);
                    $category = $data['category'] ?? 'general';
                    $icon = $data['icon'] ?? 'ri-notification-3-line';

                    // Hanya bagian ini yang diubah menjadi warna solid
                    $iconBg = match($category) {
                        'booking' => 'bg-blue-600 text-white',
                        'item_request' => 'bg-indigo-600 text-white',
                        'supply_request' => 'bg-emerald-600 text-white',
                        'complaint' => 'bg-rose-600 text-white',
                        default => 'bg-slate-600 text-white',
                    };

                    $url = route('notification.read', $notification->id);
                @endphp
                <a href="{{ $url }}"
                   class="notif-item flex items-start gap-4 p-4 hover:bg-slate-50/80 transition-colors group relative"
                   data-category="{{ $category }}"
                   data-unread="{{ $isUnread ? '1' : '0' }}">
                    <span class="w-2 h-2 rounded-full {{ $isUnread ? 'bg-amber-500' : 'bg-transparent' }} mt-2 shrink-0"></span>
                    <div class="w-9 h-9 rounded-lg {{ $iconBg }} flex items-center justify-center shrink-0">
                        <i class="{{ $icon }} text-[18px]"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm {{ $isUnread ? 'font-semibold text-slate-900' : 'font-medium text-slate-800' }} truncate">{{ $data['title'] ?? 'Notifikasi' }}</h2>
                            <span class="text-[11px] text-slate-400 shrink-0">{{ $notification->created_at?->format('H:i') }} WIB</span>
                        </div>
                        <p class="text-xs {{ $isUnread ? 'text-slate-600' : 'text-slate-500' }} mt-0.5 leading-relaxed">{{ $data['message'] ?? '-' }}</p>
                        <div class="flex items-center gap-2 mt-2 text-[11px] text-slate-400">

                            @if(!empty($data['status']))
                                <span class="font-medium text-slate-500">{{ $data['status'] }}</span>
                                <span>|</span>
                            @endif
                            @if(!empty($data['reference_code']))
                                <span class="font-extrabold text-slate-500">{{ $data['reference_code'] }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="hidden sm:flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="px-2.5 py-1 text-xs font-medium text-blue-700 bg-blue-50 rounded">Buka</span>
                    </div>
                </a>
            @empty
                <div class="p-8 text-center text-sm text-slate-500" id="notif-empty-default">Belum ada notifikasi hari ini.</div>
            @endforelse
            <div class="p-8 text-center text-sm text-slate-500 hidden" id="notif-empty-filter">Tidak ada notifikasi untuk filter ini.</div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs = Array.from(document.querySelectorAll('[data-notif-tab]'));
    const items = Array.from(document.querySelectorAll('.notif-item'));
    const emptyFilter = document.getElementById('notif-empty-filter');
    const emptyDefault = document.getElementById('notif-empty-default');

    function applyTab(key) {
        tabs.forEach(tab => {
            const active = tab.dataset.notifTab === key;
            tab.classList.toggle('font-semibold', active);
            tab.classList.toggle('text-blue-700', active);
            tab.classList.toggle('border-blue-600', active);
            tab.classList.toggle('font-medium', !active);
            tab.classList.toggle('text-slate-500', !active);
            tab.classList.toggle('border-transparent', !active);
        });

        let visible = 0;
        items.forEach(item => {
            const cat = item.dataset.category;
            const unread = item.dataset.unread === '1';
            const show = key === 'all'
                || (key === 'unread' && unread)
                || cat === key;
            item.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        if (emptyFilter) emptyFilter.classList.toggle('hidden', visible !== 0 || items.length === 0);
        if (emptyDefault) emptyDefault.classList.toggle('hidden', items.length !== 0);
    }

    tabs.forEach(tab => tab.addEventListener('click', () => applyTab(tab.dataset.notifTab)));
    applyTab('all');
});
</script>
@endpush
