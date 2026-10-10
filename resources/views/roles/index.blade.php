   @extends('layouts.layout')
   @section('content')
<x-page-header title="Hak Akses & Peran"
           description="Kelola akun pengguna, lembaga, jabatan, dan hak akses sistem AstraMU."
           :breadcrumbs="[['label' => 'Beranda', 'url' => route('dashboard')], ['label' => 'Hak Akses & Peran']]">
           <a class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-all active:scale-[0.99]"
               href="{{ route('role.create') }}">
               <span class="material-symbols-outlined text-[19px] text-[#facc15] font-bold">
                   <i class="ri-add-line"></i>
               </span>
               <span>Tambah Peran</span>
           </a>
       </x-page-header>

    @php
        $roleBadges = [
            'text-blue-700 bg-blue-50 border-blue-100/80',
            'text-emerald-700 bg-emerald-50 border-emerald-100/80',
            'text-violet-700 bg-violet-50 border-violet-100/80',
            'text-cyan-700 bg-cyan-50 border-cyan-100/80',
            'text-amber-800 bg-amber-50 border-amber-100/80',
            'text-green-700 bg-green-50 border-green-100/80',
        ];

        $institutionBadges = [
            'bg-amber-50 border-amber-200 text-amber-800',
            'bg-blue-50 border-blue-200 text-blue-700',
            'bg-violet-50 border-violet-200 text-violet-700',
            'bg-cyan-50 border-cyan-200 text-cyan-700',
            'bg-green-50 border-green-200 text-green-700',
            'bg-slate-100 border-slate-200 text-slate-600',
        ];
    @endphp

    <!-- Statistik Peran -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Total Peran -->
        <div class="bg-white rounded-xl border border-blue-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Peran</span>
                <span class="text-2xl font-bold text-blue-700 tracking-tight">{{ $stats['roles'] }}</span>
                <span class="text-[11px] text-blue-600 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-line-chart-line text-[14px]"></i>{{ $stats['active'] }} peran aktif
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 border border-blue-200">
                <i class="ri-shield-user-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 2: Peran Aktif -->
        <div class="bg-white rounded-xl border border-emerald-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Peran Aktif</span>
                <span class="text-2xl font-bold text-emerald-700 tracking-tight">{{ $stats['active'] }}</span>
                <span class="text-[11px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-shield-check-line text-[14px]"></i>Dapat masuk dashboard
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-200">
                <i class="ri-shield-check-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 3: Total Pengguna -->
        <div class="bg-white rounded-xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Total Pengguna</span>
                <span class="text-2xl font-bold text-amber-800 tracking-tight">{{ $stats['users'] }}</span>
                <span class="text-[11px] text-amber-800 font-semibold mt-1 flex items-center gap-1">
                    <i class="ri-group-line text-[14px]"></i>Akun terdaftar
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 border border-amber-200">
                <i class="ri-group-line text-[24px]"></i>
            </div>
        </div>

        <!-- Card 4: Hak Akses Diberikan -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-medium text-slate-500 mb-1">Hak Akses Diberikan</span>
                <span class="text-2xl font-bold text-slate-900 tracking-tight">{{ $stats['grants'] }}</span>
                <span class="text-[11px] text-slate-500 font-medium mt-1 flex items-center gap-1">
                    <i class="ri-lock-password-line text-[14px]"></i>Relasi peran &amp; izin
                </span>
            </div>
            <div
                class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <i class="ri-lock-password-line text-[24px]"></i>
            </div>
        </div>
    </div>

    @if ($roles->isEmpty())
        <!-- Empty State -->
        <div class="bg-white rounded-xl border border-slate-200 p-10 shadow-sm flex flex-col items-center text-center gap-3">
            <div class="w-14 h-14 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center">
                <i class="ri-shield-user-line text-[26px]"></i>
            </div>
            <div class="flex flex-col gap-1">
                <span class="text-[15px] font-bold text-slate-900">Belum ada peran</span>
                <span class="text-[13px] text-slate-500 max-w-md">Mulai dengan membuat peran baru, lalu tentukan
                    halaman mana saja yang boleh diakses oleh peran tersebut.</span>
            </div>
            <a class="inline-flex items-center gap-2 px-4 h-10 bg-blue-600 hover:bg-blue-700 text-white text-[13px] font-semibold rounded-xl shadow-sm transition-all"
                href="{{ route('role.create') }}">
                <i class="ri-add-line text-[18px]"></i>
                <span>Tambah Peran</span>
            </a>
        </div>
    @else
        <table data-table data-search-placeholder="Cari nama peran, lembaga, atau jabatan..."
            data-label="data hak akses" data-total-label="Peran" data-page-size="10" data-page-sizes="10,25,50,100"
            class="w-full text-left border-collapse">
            <thead>
                <tr
                    class="bg-slate-50/80 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                    <th class="py-3.5 px-5">PERAN</th>
                    <th class="py-3.5 px-5">DESKRIPSI</th>
                    <th class="py-3.5 px-5">LEMBAGA</th>
                    <th class="py-3.5 px-5">JABATAN</th>
                    <th class="py-3.5 px-5 text-center">JUMLAH USER</th>
                    <th class="py-3.5 px-5">HAK AKSES</th>
                    <th class="py-3.5 px-5 text-center">STATUS</th>
                    <th class="py-3.5 px-5 text-right w-20">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                @foreach ($roles as $role)
                    @php
                        $granted = $role->permissions->count();
                        $isAll = $granted === $permissionCount;
                        $detailModules = $role->permissions->pluck('display_name')->values()->all();
                    @endphp
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            <span class="text-xs font-semibold px-2 py-1 rounded border {{ $roleBadges[$loop->index % count($roleBadges)] }}">
                                {{ $role->name }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5">
                            <div class="flex flex-col">
                                <span class="font-semibold text-slate-900 leading-snug">{{ $role->description ?: 'Tidak ada deskripsi' }}</span>
                                <span class="text-xs text-slate-500 font-normal">Kode: {{ $role->slug }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap">
                            @if ($role->institution)
                                <span
                                    class="px-2.5 py-0.5 border rounded text-xs font-medium {{ $institutionBadges[$loop->index % count($institutionBadges)] }}">
                                    {{ $role->institution }}
                                </span>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5">
                            <div class="flex flex-col">
                                <span class="font-medium text-slate-800 leading-snug">{{ $role->position ?: '-' }}</span>
                                <span class="text-xs text-slate-500 font-normal">Diperbarui {{ $role->updated_at?->format('d M Y') }}</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap text-center text-slate-700 font-medium">
                            {{ $role->users_count }}
                        </td>
                        <td class="py-3.5 px-5 whitespace-nowrap text-xs text-slate-600 font-medium">
                            {{ $isAll ? 'Semua Izin (' . $permissionCount . ')' : $granted . ' dari ' . $permissionCount . ' Izin' }}
                        </td>
                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                            @if ($role->is_active)
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Aktif
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1 justify-end">
                                <button
                                    class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors"
                                    title="Lihat Detail" type="button" data-role-detail
                                    data-name="{{ $role->name }}" data-slug="{{ $role->slug }}"
                                    data-description="{{ $role->description }}"
                                    data-institution="{{ $role->institution }}"
                                    data-position="{{ $role->position }}"
                                    data-users="{{ $role->users_count }}"
                                    data-status="{{ $role->is_active ? 'Aktif' : 'Nonaktif' }}"
                                    data-created="{{ $role->created_at?->format('d M Y') }}"
                                    data-updated="{{ $role->updated_at?->format('d M Y') }}"
                                    data-modules="{{ json_encode($detailModules) }}"
                                    data-edit-url="{{ route('role.edit', $role) }}">
                                    <i class="ri-eye-line text-[18px]"></i>
                                </button>

                                <a class="p-1.5 rounded-md text-slate-400 hover:text-blue-600 hover:bg-slate-100 transition-colors inline-flex"
                                    title="Ubah Hak Akses" href="{{ route('role.edit', $role) }}">
                                    <i class="ri-edit-line text-[18px]"></i>
                                </a>

                                <form action="{{ route('role.destroy', $role) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button
                                        class="btn-confirm-delete p-1.5 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-colors"
                                        title="Hapus" type="submit"
                                        data-confirm-message="Hapus peran ini beserta seluruh hak aksesnya?">
                                        <i class="ri-delete-bin-line text-[18px]"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Modal Detail Peran -->
    <div id="detailRoleModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" data-modal-close></div>
        <div class="relative flex items-center justify-center min-h-full p-4">
            <div class="bg-white w-full max-w-lg rounded-xl border border-slate-200 shadow-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="ri-shield-user-line text-blue-700 text-[20px]"></i>
                        <h3 class="text-[15px] font-bold text-slate-900" id="detailRoleTitle">Detail Peran</h3>
                    </div>
                    <button
                        class="p-1.5 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                        type="button" title="Tutup" data-modal-close>
                        <i class="ri-close-line text-[18px]"></i>
                    </button>
                </div>

                <div class="px-5 py-4 flex flex-col gap-3.5 text-[13px]">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Kode
                                Peran</span>
                            <span class="font-semibold text-slate-900" id="detailRoleSlug">-</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</span>
                            <span class="font-semibold text-slate-900" id="detailRoleStatus">-</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Lembaga</span>
                            <span class="font-semibold text-slate-900" id="detailRoleInstitution">-</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jabatan</span>
                            <span class="font-semibold text-slate-900" id="detailRolePosition">-</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Jumlah
                                User</span>
                            <span class="font-semibold text-slate-900" id="detailRoleUsers">-</span>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Terakhir
                                Diperbarui</span>
                            <span class="font-semibold text-slate-900" id="detailRoleUpdated">-</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-0.5">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Deskripsi</span>
                        <span class="text-slate-700 leading-relaxed" id="detailRoleDescription">-</span>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Daftar
                            Hak Akses</span>
                        <div class="flex flex-wrap gap-1.5" id="detailRoleModules">
                            <span class="text-xs text-slate-400">-</span>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3 border-t border-slate-200 bg-slate-50 flex items-center justify-between gap-3">
                    <span class="text-[11px] text-slate-500" id="detailRoleCreated"></span>
                    <a id="detailRoleEdit" href="#"
                        class="px-4 h-9 rounded-xl bg-blue-600 text-white hover:bg-blue-700 text-[13px] font-semibold flex items-center justify-center gap-2 shadow-sm transition-colors">
                        <i class="ri-edit-line text-[17px]"></i>
                        <span>Ubah Hak Akses</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const modal = document.getElementById('detailRoleModal');

            const setText = (id, value) => {
                document.getElementById(id).textContent = value && value.length ? value : '-';
            };

            document.querySelectorAll('[data-role-detail]').forEach((button) => {
                button.addEventListener('click', () => {
                    const data = button.dataset;

                    document.getElementById('detailRoleTitle').textContent = data.name;
                    setText('detailRoleSlug', data.slug);
                    setText('detailRoleStatus', data.status);
                    setText('detailRoleInstitution', data.institution);
                    setText('detailRolePosition', data.position);
                    setText('detailRoleUsers', data.users);
                    setText('detailRoleUpdated', data.updated);
                    setText('detailRoleDescription', data.description);

                    document.getElementById('detailRoleCreated').textContent = data.created ?
                        'Dibuat ' + data.created : '';

                    const modulesBox = document.getElementById('detailRoleModules');
                    modulesBox.innerHTML = '';

                    let modules = [];
                    try {
                        modules = JSON.parse(data.modules || '[]');
                    } catch (error) {
                        modules = [];
                    }

                    if (!modules.length) {
                        modulesBox.innerHTML =
                            '<span class="text-xs text-slate-400">Belum ada hak akses yang diberikan</span>';
                    } else {
                        modules.forEach((label) => {
                            const chip = document.createElement('span');
                            chip.className =
                                'inline-flex items-center px-2 py-0.5 rounded border border-blue-100 bg-blue-50 text-blue-700 text-[11px] font-medium';
                            chip.textContent = label;
                            modulesBox.appendChild(chip);
                        });
                    }

                    document.getElementById('detailRoleEdit').setAttribute('href', data.editUrl);

                    modal.classList.remove('hidden');
                });
            });

            modal.querySelectorAll('[data-modal-close]').forEach((element) => {
                element.addEventListener('click', () => modal.classList.add('hidden'));
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    modal.classList.add('hidden');
                }
            });
        })();
    </script>
@endsection
