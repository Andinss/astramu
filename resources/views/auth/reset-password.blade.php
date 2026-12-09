@extends('layouts.auth')

@section('title', 'AstraMU | Reset Kata Sandi')

@section('content')
    @php
        // $token hanya dikirim saat reset lewat tautan email.
        $isEmailReset = isset($token);
    @endphp

    <div class="w-full max-w-md mx-auto bg-white border border-slate-200 rounded-2xl shadow-sm p-8 flex flex-col my-auto">

     

        {{-- Info reset --}}
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3.5 flex items-start gap-3 mb-5">
            <i class="ri-information-line text-blue-700 mt-0.5 text-[18px]"></i>
            <div class="text-[12px] text-blue-900 leading-relaxed">
                <strong class="font-semibold block mb-0.5">
                    {{ $isEmailReset ? 'Atur Kata Sandi Baru' : 'Wajib Ganti Kata Sandi' }}
                </strong>
                {{ $isEmailReset
                    ? 'Masukkan kata sandi baru untuk akun ' . ($email ?? '') . '.'
                    : 'Demi keamanan akun, Anda diminta membuat kata sandi baru sebelum melanjutkan.' }}
            </div>
        </div>

   <form class="flex flex-col gap-4" id="astramu-reset-form"
    action="{{ $isEmailReset ? route('password.update', ['token' => $token]) : route('reset-password.update') }}" method="POST">
    @csrf

    @if ($isEmailReset)
        <input type="hidden" name="email" value="{{ $email }}">
    @endif

    {{-- Password Baru --}}
    <div class="flex flex-col gap-1.5">
        <label class="text-[14px] text-slate-900 text-left" for="password-input">
            Kata Sandi Baru
        </label>
        <div class="relative flex items-center">
            <i class="ri-lock-line absolute left-3.5 text-slate-400 text-[20px] pointer-events-none"></i>
            <input
                class="w-full h-11 pl-11 pr-11 bg-white border text-slate-900 placeholder:text-slate-400 text-[14px] rounded-xl focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition-all @error('password') field-invalid @else border-slate-200 @enderror"
                id="password-input" placeholder="Minimal 8 karakter" required type="password"
                name="password" minlength="8" maxlength="72" autocomplete="new-password">
            <button aria-label="Tampilkan atau sembunyikan kata sandi"
                class="absolute right-3 text-slate-400 hover:text-slate-900 flex items-center justify-center p-1 rounded transition-colors"
                id="toggle-password-btn" type="button">
                <i class="ri-eye-line text-[20px]" id="password-toggle-icon"></i>
            </button>
        </div>
        <ul id="password-policy" class="grid grid-cols-2 gap-x-3 gap-y-1 mt-1 text-[11px] text-slate-500" aria-live="polite">
            <li data-policy="length">Minimal 8 karakter</li>
            <li data-policy="upper">Huruf besar (A-Z)</li>
            <li data-policy="lower">Huruf kecil (a-z)</li>
            <li data-policy="number">Angka (0-9)</li>
            <li data-policy="symbol">Simbol (!@#$…)</li>
        </ul>
        <span class="text-[12px] text-red-600 hidden" id="password-policy-error"></span>
        @error('password')
            <span class="text-[12px] text-red-600">{{ $message }}</span>
        @enderror
    </div>

    {{-- Konfirmasi Password --}}
    <div class="flex flex-col gap-1.5">
        <label class="text-[14px] text-slate-900 text-left" for="password-confirm-input">
            Konfirmasi Kata Sandi
        </label>
        <div class="relative flex items-center">
            <i class="ri-lock-2-line absolute left-3.5 text-slate-400 text-[20px] pointer-events-none"></i>
            <input
                class="w-full h-11 pl-11 pr-11 bg-white border border-slate-200 text-slate-900 placeholder:text-slate-400 text-[14px] rounded-xl focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition-all"
                id="password-confirm-input" placeholder="Ulangi kata sandi baru" required type="password"
                minlength="8" maxlength="72" autocomplete="new-password" name="password_confirmation">
            <button aria-label="Tampilkan atau sembunyikan kata sandi"
                class="absolute right-3 text-slate-400 hover:text-slate-900 flex items-center justify-center p-1 rounded transition-colors"
                id="toggle-confirm-btn" type="button">
                <i class="ri-eye-line text-[20px]" id="confirm-toggle-icon"></i>
            </button>
        </div>
        <span class="text-[12px] text-red-600 hidden" id="confirm-error">
            Konfirmasi kata sandi tidak cocok.
        </span>
    </div>

    <button
        class="btn-loading mt-2 h-11 w-full bg-blue-600 hover:bg-blue-700 text-white text-[14px] rounded-xl flex items-center justify-center gap-2 transition-colors shadow-sm"
        id="reset-submit-button" type="submit">
        <span>Simpan Kata Sandi</span>
        <i class="ri-arrow-right-line text-[18px]"></i>
    </button>
</form>


@if (! $isEmailReset)
    <form method="POST" action="{{ route('logout') }}" data-logout-form class="mt-4">
        @csrf
        <button type="submit"
            class="w-full h-10 rounded-xl border border-red-200 bg-white hover:bg-red-50 text-red-600 text-[13px] font-semibold flex items-center justify-center gap-2 transition-colors">
            <i class="ri-logout-box-r-line text-[18px]"></i>
            <span>Logout</span>
        </button>
    </form>
@else
    <a href="{{ route('login.view') }}"
        class="mt-4 h-10 w-full bg-white hover:bg-slate-50 border border-slate-200 text-slate-900 text-[13px] font-medium rounded-xl flex items-center justify-center gap-2 transition-colors">
        <i class="ri-arrow-left-line text-[18px]"></i>
        <span>Kembali ke Halaman Masuk</span>
    </a>
@endif


        <div
            class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-center gap-1.5 text-[13px] text-slate-500">
            <span>Kendala ganti kata sandi?</span>
            <a class="text-blue-700 hover:underline font-semibold inline-flex items-center gap-0.5" href="#">
                <span>Bantuan IT</span>
                <i class="ri-external-link-line text-[14px]"></i>
            </a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('astramu-reset-form');
            const password = document.getElementById('password-input');
            const confirm = document.getElementById('password-confirm-input');
            const confirmError = document.getElementById('confirm-error');
            const policyItems = Array.from(document.querySelectorAll('#password-policy [data-policy]'));
            const policyError = document.getElementById('password-policy-error');

            const policyChecks = {
                length: (value) => value.length >= 8,
                upper: (value) => /\p{Lu}/u.test(value),
                lower: (value) => /\p{Ll}/u.test(value),
                number: (value) => /\p{N}/u.test(value),
                symbol: (value) => /[\p{S}\p{P}]/u.test(value),
            };

            const policyLabels = {
                length: 'minimal 8 karakter',
                upper: 'huruf besar',
                lower: 'huruf kecil',
                number: 'angka',
                symbol: 'simbol',
            };

            function missingPolicies(value) {
                return policyItems
                    .filter((item) => !policyChecks[item.dataset.policy]?.(value))
                    .map((item) => item.dataset.policy);
            }

            function renderPolicy(value) {
                policyItems.forEach((item) => {
                    const passed = Boolean(policyChecks[item.dataset.policy]?.(value));

                    item.classList.toggle('text-emerald-600', passed);
                    item.classList.toggle('text-red-600', !passed && value.length > 0);
                    item.classList.toggle('text-slate-500', !passed && value.length === 0);
                    item.classList.toggle('font-semibold', passed);
                });
            }

            renderPolicy(password.value);

            password.addEventListener('input', function() {
                renderPolicy(this.value);
                policyError.classList.add('hidden');
            });

            // Toggle show/hide password
            function bindToggle(btnId, inputId, iconId) {
                document.getElementById(btnId).addEventListener('click', function() {
                    const input = document.getElementById(inputId);
                    const icon = document.getElementById(iconId);

                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('ri-eye-line');
                        icon.classList.add('ri-eye-off-line');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('ri-eye-off-line');
                        icon.classList.add('ri-eye-line');
                    }
                });
            }

            bindToggle('toggle-password-btn', 'password-input', 'password-toggle-icon');
            bindToggle('toggle-confirm-btn', 'password-confirm-input', 'confirm-toggle-icon');

            // Validasi real-time konfirmasi
            confirm.addEventListener('input', function() {
                if (this.value.length > 0 && this.value !== password.value) {
                    confirmError.classList.remove('hidden');
                    this.classList.add('field-invalid');
                } else {
                    confirmError.classList.add('hidden');
                    this.classList.remove('field-invalid');
                }
            });

            // Validasi saat submit
            form.addEventListener('submit', function(e) {
                const missing = missingPolicies(password.value);

                if (missing.length > 0) {
                    e.preventDefault();
                    policyError.textContent = 'Kata sandi belum memenuhi: '
                        + missing.map((key) => policyLabels[key]).join(', ') + '.';
                    policyError.classList.remove('hidden');
                    password.classList.add('field-invalid');
                    password.focus();
                    return false;
                }

                policyError.classList.add('hidden');
                password.classList.remove('field-invalid');

                if (password.value !== confirm.value) {
                    e.preventDefault();
                    confirmError.classList.remove('hidden');
                    confirm.classList.add('field-invalid');
                    confirm.focus();
                    return false;
                }

                confirmError.classList.add('hidden');
                confirm.classList.remove('field-invalid');
            });
        });
    </script>
@endpush