@extends('layouts.auth')

@section('title', 'AstraMU | Lupa Kata Sandi')

@section('content')
    <div class="w-full max-w-md mx-auto bg-white border border-slate-200 rounded-2xl shadow-sm p-8 flex flex-col my-auto">

        <!-- Header Card -->
        <div class="flex flex-col items-center text-center mb-8">
            <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center text-white mb-4">
                <i class="ri-lock-unlock-line text-[24px]"></i>
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight mb-1.5">Lupa Kata Sandi?</h1>
            <p class="text-[13px] text-slate-500 max-w-xs">
                Masukkan email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
            </p>
        </div>

        <!-- Info -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3.5 flex items-start gap-3 mb-5">
            <i class="ri-information-line text-blue-700 mt-0.5 text-[18px]"></i>
            <div class="text-[12px] text-blue-900 leading-relaxed">
                <strong class="font-semibold block mb-0.5">Periksa Email Anda</strong>
                Tautan reset kata sandi berlaku selama <strong>60 menit</strong> sejak email dikirim.
            </div>
        </div>

        <!-- Form -->
        <form class="flex flex-col gap-4" id="astramu-forgot-form"
            action="{{ route('password.email') }}" method="POST">
            @csrf

            <!-- Email -->
            <div class="flex flex-col gap-1.5">
                <label class="text-[14px] text-slate-900 text-left" for="email-input">
                    Email Terdaftar
                </label>
                <div class="relative flex items-center">
                    <i class="ri-mail-line absolute left-3.5 text-slate-400 text-[20px] pointer-events-none"></i>
                    <input
                        class="w-full h-11 pl-11 pr-4 bg-white border text-slate-900 placeholder:text-slate-400 text-[14px] rounded-xl focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 transition-all @error('email') border-red-400 @else border-slate-200 @enderror"
                        id="email-input" name="email" type="email" required
                        placeholder="nama@masoemuniversity.ac.id"
                        value="{{ old('email') }}"
                        autocomplete="email" autofocus>
                </div>
                @error('email')
                    <span class="text-[12px] text-red-600">{{ $message }}</span>
                @else
                    <span class="text-[11px] text-slate-500">Gunakan email yang terdaftar di sistem AstraMU.</span>
                @enderror
            </div>

            <!-- Tombol Submit -->
            <button
                class="btn-loading mt-2 h-11 w-full bg-blue-600 hover:bg-blue-700 text-white text-[14px] rounded-xl flex items-center justify-center gap-2 transition-colors shadow-sm"
                id="forgot-submit-button" type="submit">
                <i class="ri-send-plane-line text-[18px]"></i>
                <span>Kirim Tautan Reset</span>
            </button>
        </form>

        <!-- Divider -->
        <div class="relative flex items-center justify-center my-6">
            <div class="w-full h-[1px] bg-slate-200"></div>
            <span class="absolute bg-white px-3 text-[11px] text-slate-500 uppercase tracking-wider">atau</span>
        </div>

        <!-- Tombol Kembali ke Login -->
        <a href="{{ route('login') }}"
            class="h-11 w-full bg-white hover:bg-slate-50 border border-slate-200 text-slate-900 text-[14px] font-medium rounded-xl flex items-center justify-center gap-2 transition-colors">
            <i class="ri-arrow-left-line text-[18px]"></i>
            <span>Kembali ke Halaman Masuk</span>
        </a>

        <!-- Footer Bantuan -->
        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-center gap-1.5 text-[13px] text-slate-500">
            <span>Kendala masuk sistem?</span>
            <a class="text-blue-700 hover:underline font-semibold inline-flex items-center gap-0.5" href="#">
                <span>Bantuan IT</span>
                <i class="ri-external-link-line text-[14px]"></i>
            </a>
        </div>
    </div>
@endsection