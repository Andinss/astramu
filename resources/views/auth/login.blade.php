@extends('layouts.auth')

@section('title', 'AstraMU | Masuk')


@section('content')


    <!-- Kartu Login kamu -->
    <div class="w-full max-w-md mx-auto bg-white border border-slate-200 rounded-2xl shadow-sm p-8 flex flex-col">

        <div class="flex flex-col items-center text-center mb-6 mt-4">
            <!-- Sesuaikan teks h1 dengan warna brand (biru) atau amber -->
            <h1 class="text-3xl font-extrabold tracking-tight mb-1.5 text-blue-600">Masuk</h1>
            <p class="text-[13px] text-slate-500 font-medium max-w-xs">
                Sistem Informasi Aset, Sarana & Tata Ruang
            </p>
        </div>

        <form class="flex flex-col gap-4" id="astramu-login-form" action="{{ route('login') }}" method="POST">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label class="text-[14px] text-slate-900 text-left" for="identity-input">Username</label>
                <div class="relative flex items-center">
                    <i class="ri-id-card-line absolute left-3.5 text-slate-400 text-[20px] pointer-events-none"></i>
                    <input
                        class="w-full h-11 pl-11 pr-4 bg-white border text-slate-900 placeholder:text-slate-400 text-[14px] rounded-xl focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition-all @error('username') field-invalid @else border-slate-200 @enderror"
                        id="identity-input" placeholder="Masukkan Code Unit" required type="text" name="username"
                        minlength="3" maxlength="50" autocomplete="username"
                        value="{{ old('username') }}">
                </div>
                @error('username')
                    <span class="text-[12px] text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between">
                    <label class="text-[14px] text-slate-900" for="password-input">Kata Sandi</label>
                    <a class="text-[13px] text-blue-700 hover:underline font-medium transition-colors"
                        href="{{ route('password.request') }}">Lupa Kata Sandi?</a>
                </div>
                <div class="relative flex items-center">
                    <i class="ri-lock-line absolute left-3.5 text-slate-400 text-[20px] pointer-events-none"></i>
                    <input
                        class="w-full h-11 pl-11 pr-11 bg-white border text-slate-900 placeholder:text-slate-400 text-[14px] rounded-xl focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition-all @error('password') field-invalid @else border-slate-200 @enderror"
                        id="password-input" placeholder="Masukkan kata sandi" required type="password" name="password"
                        maxlength="72" autocomplete="current-password">
                    <button aria-label="Tampilkan atau sembunyikan kata sandi"
                        class="absolute right-3 text-slate-400 hover:text-slate-900 flex items-center justify-center p-1 rounded transition-colors"
                        id="toggle-password-btn" type="button">
                        <i class="ri-eye-line text-[20px]" id="password-toggle-icon"></i>
                    </button>
                </div>
                @error('password')
                    <span class="text-[12px] text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-center">
                <!-- Cloudflare Turnstile -->
                <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light">
                </div>
            </div>

            <button
                class="mt-2 h-11 w-full bg-blue-600 hover:bg-blue-700 text-white text-[14px] rounded-xl flex items-center justify-center gap-2 transition-colors shadow-sm"
                id="login-submit-button" type="submit">
                <span>Masuk ke Sistem</span>
                <i class="ri-arrow-right-line text-[18px]"></i>
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-center gap-1.5 text-[13px] text-slate-500">
            <span>Kendala masuk sistem?</span>
            <a href="https://wa.me/628" class="text-blue-700 hover:underline font-semibold inline-flex items-center gap-0.5"
                target="_blank" rel="noopener noreferrer">
                <span>Bantuan IT</span>
                <i class="ri-external-link-line text-[14px]"></i>
            </a>
        </div>
    </div>



@endsection

@push('scripts')
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endpush
