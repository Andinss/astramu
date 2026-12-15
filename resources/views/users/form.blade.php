@php
    $formUser = $user ?? null;
    $isEdit = (bool) $user;
    $statusValue = old('is_active', $user?->is_active ? 'true' : 'false');
@endphp

    <form action="{{ $action }}" method="POST"
        class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm flex flex-col gap-8"
        id="formUser"
        enctype="multipart/form-data">
        @csrf
        @if (strtoupper($method) !== 'POST')
            <input type="hidden" name="_method" value="{{ strtoupper($method) }}">
        @endif

        <!-- Section A: Informasi Akun -->
        @include('components.user.form.section-a')

        <!-- Section B: Unit & Peran -->
        @include('components.user.form.section-b')

        <!-- Footer -->
        @include('components.user.form.footer')
    </form>

    @push('scripts')
        <script>

            (() => {
                const kodeUserInput = document.getElementById('kodeUser');
                const usernameInput = document.getElementById('username');

                if (! kodeUserInput || ! usernameInput) return;

                const syncUsername = () => {
                    usernameInput.value = kodeUserInput.value.trim();
                };

                kodeUserInput.addEventListener('input', syncUsername);

                syncUsername();
            })();
        </script>
    @endpush
