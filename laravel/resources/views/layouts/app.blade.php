<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MAYSIE Kopi & Teh')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        * { box-sizing: border-box; }
        body.maysie-guest-body {
            margin: 0;
            min-height: 100vh;
            background-color: #F5F1ED;
            color: #1E1A18;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .maysie-guest-wrap {
            width: 100%;
            max-width: 440px;
        }
        .maysie-guest-wrap > div {
            background-color: #FAF8F6;
            border-radius: 18px;
            padding: 36px 32px;
            box-shadow: 0 14px 34px rgba(30, 26, 24, 0.06);
            border: 1px solid rgba(30, 26, 24, 0.05);
        }
        .maysie-guest-wrap h1 {
            margin: 8px 0 6px;
            font-family: Georgia, Cambria, "Times New Roman", Times, serif;
            font-size: 32px;
            font-weight: 700;
            line-height: 1.15;
            color: #1E1A18;
        }
        .maysie-guest-wrap form {
            margin-top: 22px;
        }
        .maysie-guest-wrap form > div {
            margin-bottom: 16px;
        }
        .maysie-guest-wrap label {
            display: block;
            margin-bottom: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: #2B2421;
        }
        .maysie-guest-wrap input[type="email"],
        .maysie-guest-wrap input[type="password"],
        .maysie-guest-wrap input[type="text"] {
            width: 100%;
            border-radius: 9px;
            border: 1px solid #8E585B;
            background-color: #EEF1F7;
            padding: 10px 14px;
            font-size: 14px;
            color: #1E1A18;
            outline: none;
        }
        .maysie-guest-wrap input[type="password"] {
            border-color: transparent;
            background-color: #E6EAF2;
        }
        .maysie-guest-wrap input[type="email"]:focus,
        .maysie-guest-wrap input[type="password"]:focus,
        .maysie-guest-wrap input[type="text"]:focus {
            border-color: #AD292E;
            background-color: #FFFFFF;
        }
        .maysie-guest-wrap input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #AD292E;
            vertical-align: middle;
        }
        .maysie-guest-wrap button[type="submit"] {
            width: 100%;
            border: 0;
            border-radius: 9px;
            background-color: #AD292E;
            color: #FFFFFF;
            padding: 12px 16px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .maysie-guest-wrap button[type="submit"]:hover {
            background-color: #932024;
        }
    </style>
</head>
<body class="{{ (request()->is('login') || !auth()->check()) ? 'maysie-guest-body' : 'min-h-screen bg-[#F5F1ED] text-[#1E1A18] antialiased' }}">
    @if (request()->is('login') || !auth()->check())
        <main class="maysie-guest-wrap">
            @yield('content')
        </main>
    @else
        <div class="min-h-screen md:flex">
            <aside class="flex w-full flex-col border-b border-stone-200 bg-white md:w-64 md:shrink-0 md:border-b-0 md:border-r">
                <div class="flex h-20 items-center gap-3 border-b border-stone-200 px-5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#AD292E] text-base font-bold text-white">
                        M
                    </div>
                    <div class="min-w-0 flex-1">
                        <a href="{{ url('/dashboard') }}" class="block truncate text-sm font-bold text-stone-900">
                            MAYSIE Kopi &amp; Teh
                        </a>
                        <span class="mt-0.5 inline-block rounded bg-[#AD292E]/10 px-2 py-0.5 text-[11px] font-semibold capitalize text-[#AD292E]">
                            {{ auth()->user()->role ?? 'staff' }}
                        </span>
                    </div>
                </div>

                <nav aria-label="Navigasi Utama" class="flex-1 space-y-1 p-4">
                    <a href="{{ url('/') }}"
                       class="flex items-center rounded-lg px-3.5 py-2.5 text-sm font-medium transition {{ request()->is('/') ? 'bg-[#AD292E] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Beranda
                    </a>

                    <a href="{{ url('/dashboard') }}"
                       class="flex items-center rounded-lg px-3.5 py-2.5 text-sm font-medium transition {{ request()->is('dashboard') ? 'bg-[#AD292E] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Dashboard
                    </a>

                    <a href="{{ url('/operasional') }}"
                       class="flex items-center rounded-lg px-3.5 py-2.5 text-sm font-medium transition {{ request()->is('operasional*') ? 'bg-[#AD292E] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Operasional Gerobak
                    </a>

                    @if ((auth()->user()->role ?? null) === 'admin')
                        <a href="{{ url('/pengguna') }}"
                           class="flex items-center rounded-lg px-3.5 py-2.5 text-sm font-medium transition {{ request()->is('pengguna*') ? 'bg-[#AD292E] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                            Kelola Pengguna
                        </a>
                    @endif
                </nav>

                <div class="border-t border-stone-200 p-4">
                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-left text-sm font-medium text-stone-700 transition hover:border-[#AD292E] hover:text-[#AD292E]">
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col">
                <header class="flex h-16 items-center justify-between border-b border-stone-200 bg-white px-6">
                    <h1 class="text-base font-semibold text-stone-900">
                        @yield('page-title', 'Dashboard')
                    </h1>
                    <div class="text-sm font-medium text-stone-700">
                        {{ auth()->user()->name ?? auth()->user()->email }}
                    </div>
                </header>

                <main class="flex-1 p-6">
                    @yield('content')
                </main>
            </div>
        </div>
    @endif
</body>
</html>