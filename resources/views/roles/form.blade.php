@php
    $formRole = $role ?? null;
    $hasOldInput = session()->hasOldInput();
    $selectedPermissions = $hasOldInput ? (array) old('permissions', []) : (array) $selected;
    $totalActions = collect($modules)->sum(fn ($module) => count($module['actions']));
    $statusValue = old('is_active', $formRole?->is_active ? 'true' : 'false');
@endphp

<form action="{{ $action }}" method="POST"
    class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8" id="formRole">
    @csrf
    @if (strtoupper($method) !== 'POST')
        <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
    @endif

    <!-- Section A: Informasi Peran -->
    @include('components.role.form.section-a')

    <!-- Section B: Hak Akses Aksi (Permission) -->
    @include('components.role.form.section-b')

    <!-- Form Footer Action Bar -->
    @include('components.role.form.footer')
</form>

<script>
    const permissionCheckboxes = () => Array.from(document.querySelectorAll('.permission-checkbox'));
    const moduleCheckboxes = () => Array.from(document.querySelectorAll('.module-checkbox'));

    function getModuleCheckboxes(module) {
        return permissionCheckboxes().filter((cb) => cb.dataset.module === module);
    }

    function syncModuleCheck() {
        moduleCheckboxes().forEach((mc) => {
            const total = getModuleCheckboxes(mc.dataset.module);
            const checked = total.filter((cb) => cb.checked);
            mc.checked = total.length > 0 && total.length === checked.length;
        });
    }

    function syncGlobalCheck() {
        const all = permissionCheckboxes();
        const checked = all.filter((cb) => cb.checked);
        document.getElementById('checkAll').checked = all.length > 0 && all.length === checked.length;
    }

    // Checkbox "Pilih Semua" (semua halaman & semua aksi)
    document.getElementById('checkAll').addEventListener('change', function() {
        permissionCheckboxes().forEach((cb) => {
            cb.checked = this.checked;
        });
        syncModuleCheck();
    });

    // Checkbox "Semua" per halaman
    moduleCheckboxes().forEach((mc) => {
        mc.addEventListener('change', function() {
            getModuleCheckboxes(mc.dataset.module).forEach((cb) => {
                cb.checked = mc.checked;
            });
            syncGlobalCheck();
        });
    });

    // Checkbox aksi per halaman
    permissionCheckboxes().forEach((cb) => {
        cb.addEventListener('change', function() {
            // Bila memilih aksi lain, pastikan "Lihat" halaman itu ikut aktif.
            if (this.checked && !this.value.endsWith('.view')) {
                const view = permissionCheckboxes().find(
                    (c) => c.dataset.module === this.dataset.module && c.value.endsWith('.view')
                );
                if (view && !view.checked) {
                    view.checked = true;
                }
            }
            syncModuleCheck();
            syncGlobalCheck();
        });
    });
</script>
