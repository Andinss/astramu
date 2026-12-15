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

    <!-- Statistik Peran -->
    @include('components.role.card-summry')
  
    <!-- Tabel Peran -->
    @include('components.role.table')

    <!-- Modal Detail Peran -->
    @include('components.role.detail.modal')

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
                                'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium text-white bg-blue-600';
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