<<<<<<< HEAD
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
=======
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — MAYSIE Kopi &amp; Teh</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8F5] text-[#1E1918] flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl bg-white border border-[#EDE8E3] p-6 shadow-xs">
        <div class="flex items-center gap-2 text-xs font-semibold tracking-wider uppercase text-[#A61C1C]">
            <span class="inline-block w-4 h-[2px] bg-[#A61C1C]"></span>
            <span>MAYSIE KOPI &amp; TEH</span>
        </div>

        <h1 class="mt-2 font-serif text-2xl font-bold tracking-tight text-[#1E1918]">
            Masuk ke akun
        </h1>
        <p class="mt-1 text-xs text-[#6E6563]">
>>>>>>> main
            Gunakan email dan kata sandi untuk mengakses dashboard dan menu.
        </p>

        @if ($errors->any())
<<<<<<< HEAD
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
=======
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="mt-5 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-[#2E2726] mb-1.5">
                    Email
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="nama@email.com"
                    class="w-full rounded-xl border border-[#DFD8D0] bg-white px-3.5 py-2.5 text-sm text-[#1E1918] placeholder-[#9C9290] focus:border-[#A61C1C] focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#2E2726] mb-1.5">
                    Password
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="Masukkan password"
                    class="w-full rounded-xl border border-[#DFD8D0] bg-white px-3.5 py-2.5 text-sm text-[#1E1918] placeholder-[#9C9290] focus:border-[#A61C1C] focus:outline-none"
                >
            </div>

            <div class="flex items-center justify-between text-xs text-[#6E6563]">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="rounded border-[#DFD8D0] text-[#A61C1C] focus:ring-[#A61C1C]"
                    >
                    <span>Ingat saya</span>
                </label>
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-[#A61C1C] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#8E1717] transition cursor-pointer"
            >
                Masuk
            </button>
        </form>
    </div>
</body>
</html>
>>>>>>> main
