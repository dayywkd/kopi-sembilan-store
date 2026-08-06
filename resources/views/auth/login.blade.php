@extends('layouts.app')

@section('title', __trans('Masuk | Toko Kopi Sembilan', 'Log in | Toko Kopi Sembilan'))

@section('content')
@php
    $isLockedOut = session()->has('lockout_seconds') && session('lockout_seconds') > 0;
    $lockoutSeconds = session('lockout_seconds', 0);
@endphp

<main class="min-h-[85vh] bg-white pt-20 border-b border-neutral-100 flex flex-col md:grid md:grid-cols-2">
    <!-- Kolom Kiri: Asset Gambar Kopi Premium (Hanya tampil di desktop) -->
    <div class="hidden md:block w-full h-full bg-neutral-50 overflow-hidden relative">
        <img src="{{ asset('images/login_latte_art.png') }}" alt="Toko Kopi Sembilan Login" class="w-full h-full object-cover object-center absolute inset-0">
    </div>

    <!-- Kolom Kanan: Form Log in -->
    <div class="flex flex-col justify-center items-center px-6 sm:px-12 lg:px-24 py-16 md:py-24 bg-white w-full">
        <div class="w-full max-w-[400px]">
            <header class="mb-8 text-center md:text-left">
                <h1 class="font-sans font-semibold text-3xl text-[#121212] mb-2">{{ __trans('Masuk', 'Log in') }}</h1>
                <p class="font-sans text-sm text-neutral-500">{{ __trans('Selamat datang kembali, silakan masuk jika Anda sudah memiliki akun', 'Welcome back, log in if you already have an account') }}</p>
            </header>

            @if (session('lockout_seconds'))
                <div id="lockout-banner" class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 text-xs font-semibold uppercase tracking-wider mb-6 flex items-start gap-3">
                    <span class="material-symbols-outlined text-lg text-red-600 flex-shrink-0 mt-0.5">timer</span>
                    <div>
                        <p id="lockout-text" class="leading-relaxed">
                            {{ __trans('Terlalu banyak percobaan login. Silakan coba lagi dalam ', 'Too many login attempts. Please try again in ') }}<strong id="lockout-countdown" class="font-bold text-red-900 underline">{{ session('lockout_seconds') }}</strong> {{ __trans('detik.', 'seconds.') }}
                        </p>
                        <p class="text-[10px] text-red-500 normal-case tracking-normal mt-1">
                            {{ __trans('Formulir login dikunci sementara untuk keamanan akun Anda.', 'Login form is temporarily locked for your account security.') }}
                        </p>
                    </div>
                </div>
            @elseif ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-xs uppercase tracking-wider mb-6">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5" id="login-form">
                @csrf
                
                <!-- Email Input -->
                <div class="flex flex-col gap-1.5">
                    <input id="email" name="email" value="{{ old('email') }}" type="email" placeholder="{{ __trans('Email', 'Email') }}"
                           class="w-full py-3.5 px-5 text-sm border border-neutral-300 rounded-none outline-none focus:ring-0 focus:border-[#121212] text-[#121212] bg-[#FFFFFF] placeholder:text-neutral-400 font-medium transition-colors disabled:bg-neutral-100 disabled:text-neutral-400 disabled:cursor-not-allowed"
                           required {{ $isLockedOut ? 'disabled' : '' }}>
                </div>

                <!-- Password Input -->
                <div class="flex flex-col gap-1.5">
                    <input id="password" name="password" type="password" placeholder="{{ __trans('Kata Sandi', 'Password') }}"
                           class="w-full py-3.5 px-5 text-sm border border-neutral-300 rounded-none outline-none focus:ring-0 focus:border-[#121212] text-[#121212] bg-[#FFFFFF] placeholder:text-neutral-400 font-medium transition-colors disabled:bg-neutral-100 disabled:text-neutral-400 disabled:cursor-not-allowed"
                           required {{ $isLockedOut ? 'disabled' : '' }}>
                </div>

                <!-- Forgotten Password Link -->
                <div class="flex justify-end pt-1">
                    <a href="{{ route('password.request') }}" class="text-[11px] font-semibold text-[#121212] underline underline-offset-4 hover:opacity-75 transition-opacity">{{ __trans('Lupa kata sandi?', 'Forgotten password?') }}</a>
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center space-x-2 pt-2">
                    <input type="checkbox" name="remember" id="remember"
                           class="border-neutral-300 text-[#121212] focus:ring-0 rounded-none w-4 h-4 disabled:opacity-50 disabled:cursor-not-allowed"
                           {{ $isLockedOut ? 'disabled' : '' }}>
                    <label for="remember" class="font-sans text-xs text-neutral-500 cursor-pointer select-none">{{ __trans('Biarkan saya tetap masuk', 'Keep me logged in') }}</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="submit-btn"
                        class="w-full bg-[#121212] hover:bg-neutral-800 text-white font-semibold text-sm py-4 rounded-full tracking-wide transition-colors mt-6 block text-center cursor-pointer disabled:bg-neutral-300 disabled:text-neutral-500 disabled:cursor-not-allowed"
                        {{ $isLockedOut ? 'disabled' : '' }}>
                    {{ __trans('Masuk', 'Log In') }}
                </button>
            </form>

            <div class="mt-8 text-center space-y-4">
                <div class="pt-4 text-xs text-neutral-500">
                    {{ __trans('Belum memiliki akun?', "Don't have an account yet?") }} 
                    <a href="{{ route('register') }}" class="font-semibold text-[#121212] underline underline-offset-4 hover:opacity-75 transition-opacity ml-1">{{ __trans('Buat Akun Baru', 'Create account') }}</a>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
@if ($isLockedOut)
<script>
    document.addEventListener('DOMContentLoaded', () => {
        let remainingSeconds = {{ $lockoutSeconds }};
        const countdownEl = document.getElementById('lockout-countdown');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const rememberInput = document.getElementById('remember');
        const submitBtn = document.getElementById('submit-btn');
        const lockoutBanner = document.getElementById('lockout-banner');

        if (remainingSeconds > 0) {
            const timer = setInterval(() => {
                remainingSeconds--;
                if (countdownEl) {
                    countdownEl.textContent = remainingSeconds;
                }

                if (remainingSeconds <= 0) {
                    clearInterval(timer);
                    if (emailInput) emailInput.disabled = false;
                    if (passwordInput) passwordInput.disabled = false;
                    if (rememberInput) rememberInput.disabled = false;
                    if (submitBtn) submitBtn.disabled = false;
                    if (lockoutBanner) {
                        lockoutBanner.style.display = 'none';
                    }
                }
            }, 1000);
        }
    });
</script>
@endif
@endsection
