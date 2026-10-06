@extends('layouts.auth')

@section('title', 'Masuk')


@section('content')
            <div
                class="w-full max-w-md mx-auto bg-white border border-slate-200 rounded-2xl shadow-sm p-8 flex flex-col my-auto">

                <div class="flex flex-col items-center text-center mb-4 mt-6">
                    <img  src="{{ asset('logo/logo.png') }}"
                        class="h-[8vh] w-auto object-contain mx-auto mb-4">
                </div>

                <form class="flex flex-col gap-4" id="astramu-login-form"
                    action="{{ route('login') }}" method="POST">

                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[14px] text-slate-900 text-left" for="identity-input">Code Unit</label>
                        <div class="relative flex items-center">
                            <i class="ri-id-card-line absolute left-3.5 text-slate-400 text-[20px] pointer-events-none"></i>
                            <input
                                class="w-full h-11 pl-11 pr-4 bg-white border border-slate-200 text-slate-900 placeholder:text-slate-400 text-[14px] rounded-xl focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition-all"
                                id="identity-input" placeholder="Masukkan Code Unit" required
                                type="text" name="username" value="{{ old('username') }}">
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <div class="flex items-center justify-between">
                            <label class="text-[14px] text-slate-900" for="password-input">Kata Sandi</label>
                            <a class="text-[13px] text-blue-700 hover:underline font-medium transition-colors"
                                href="#">Lupa Kata Sandi?</a>
                        </div>
                        <div class="relative flex items-center">
                            <i class="ri-lock-line absolute left-3.5 text-slate-400 text-[20px] pointer-events-none"></i>
                            <input
                                class="w-full h-11 pl-11 pr-11 bg-white border border-slate-200 text-slate-900 placeholder:text-slate-400 text-[14px] rounded-xl focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition-all"
                                id="password-input" placeholder="Masukkan kata sandi"  required type="password" name="password" value="{{ old('password') }}">
                            <button aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute right-3 text-slate-400 hover:text-slate-900 flex items-center justify-center p-1 rounded transition-colors"
                                id="toggle-password-btn" onclick="togglePasswordVisibility()" type="button">
                                <i class="ri-eye-line text-[20px]" id="password-toggle-icon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="cf-turnstile float-end" data-sitekey="{{ config('services.turnstile.site_key') }}"
                            data-theme="light"></div>
                    <button
                        class="btn-loading mt-2 h-11 w-full bg-blue-600 hover:bg-blue-700 text-white text-[14px] rounded-xl flex items-center justify-center gap-2 transition-colors shadow-sm"
                        id="login-submit-button" type="submit">
                        <span>Masuk ke Sistem</span>
                        <i class="ri-arrow-right-line text-[18px]"></i>
                    </button>
                </form>

                <div
                    class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-center gap-1.5 text-[13px] text-slate-500">
                    <span>Kendala masuk sistem?</span>
                    <a class="text-blue-700 hover:underline font-semibold inline-flex items-center gap-0.5" href="#">
                        <span>Bantuan IT</span>
                        <i class="ri-external-link-line text-[14px]"></i>
                    </a>
                </div>
            </div>
   


@endsection

@push('scripts')
  <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endpush
