<<<<<<< HEAD
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — MAYSIE Kopi & Teh</title>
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
            Gunakan email dan kata sandi untuk mengakses dashboard dan menu.
        </p>

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-800">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="mt-5 space-y-4">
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
=======
@extends('layouts.app')

@section('title', 'Login - Maysea Tea')

@section('content')
    <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-sm border border-stone-200">
        <h1 class="text-2xl font-semibold mb-4 text-center">Masuk ke Maysea Tea</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border border-stone-300 rounded px-3 py-2">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full border border-stone-300 rounded px-3 py-2">
            </div>

            <button type="submit" class="w-full bg-emerald-700 text-white py-2 rounded hover:bg-emerald-800">
                Login
            </button>
        </form>
    </div>
@endsection
>>>>>>> origin/feat/setup-layout-auth
