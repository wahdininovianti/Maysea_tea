@extends('layouts.app')

@section('title', 'Login - MAYSIE Kopi & Teh')
@section('page-title', 'Login')

@section('content')
    <div class="rounded-2xl bg-[#FAF8F6] px-8 py-9 shadow-[0_12px_32px_rgba(30,26,24,0.06)] ring-1 ring-black/5">
        <div class="mb-3 flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#AD292E]">
            <span class="inline-block h-[2px] w-3.5 bg-[#AD292E]"></span>
            MAYSIE KOPI &amp; TEH
        </div>

        <h1 class="font-serif text-[32px] font-bold leading-tight tracking-tight text-[#1E1A18]">
            Masuk ke akun
        </h1>
        <p class="mt-1.5 text-[13.5px] leading-relaxed text-[#6E655F]">
            Gunakan email dan kata sandi untuk mengakses dashboard dan menu.
        </p>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-[#AD292E]">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-xs font-semibold text-[#2C2522]">
                    Email
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       placeholder="nama@email.com"
                       class="w-full rounded-lg border border-[#7A3E42]/70 bg-[#EEF1F7] px-3.5 py-2.5 text-sm text-[#1E1A18] placeholder-[#8E8680] focus:border-[#AD292E] focus:bg-white focus:outline-none">
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-xs font-semibold text-[#2C2522]">
                    Password
                </label>
                <input type="password"
                       id="password"
                       name="password"
                       required
                       placeholder="••••••••••••"
                       class="w-full rounded-lg border border-transparent bg-[#E6EAF2] px-3.5 py-2.5 text-sm text-[#1E1A18] placeholder-[#8E8680] focus:border-[#AD292E] focus:bg-white focus:outline-none">
            </div>

            <div class="flex items-center gap-2 pt-0.5">
                <input type="checkbox"
                       id="remember"
                       name="remember"
                       class="h-4 w-4 rounded border-[#C7BFB8] bg-white text-[#AD292E] focus:ring-[#AD292E]">
                <label for="remember" class="text-[13px] text-[#4A433E]">
                    Ingat saya
                </label>
            </div>

            <div class="pt-1">
                <button type="submit"
                        class="w-full rounded-lg bg-[#AD292E] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#932024] active:bg-[#7D1A1E]">
                    Masuk
                </button>
            </div>
        </form>
    </div>
@endsection