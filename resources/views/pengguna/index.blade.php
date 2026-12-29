<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MAYSIE Kopi & Teh')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F4F2] text-stone-800 antialiased">
    @auth
        {{-- Tampilan Setelah Login (Ada Sidebar Kiri & Area Konten Kanan) --}}
        <div class="min-h-screen md:flex">
            <aside class="w-full border-b border-stone-200 bg-white md:w-64 md:shrink-0 md:border-b-0 md:border-r">
                <div class="flex h-20 items-center gap-3 border-b border-stone-200 px-5">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#AD292E] text-base font-bold text-white">
                        M
                    </div>
                    <div class="min-w-0 flex-1">
                        <a href="{{ url('/dashboard') }}" class="block truncate text-sm font-bold text-stone-900">
                            MAYSIE Kopi &amp; Teh
                        </a>
                        <span class="mt-0.5 inline-block rounded bg-stone-100 px-2 py-0.5 text-[11px] font-medium capitalize text-stone-600">
                            {{ auth()->user()->role ?? 'Staff' }}
                        </span>
                    </div>
                </div>

                <nav aria-label="Navigasi Utama" class="space-y-1 p-4">
                    <a href="{{ url('/') }}"
                       class="block rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->is('/') ? 'bg-[#AD292E] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Beranda
                    </a>

                    <a href="{{ url('/dashboard') }}"
                       class="block rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->is('dashboard') ? 'bg-[#AD292E] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Dashboard
                    </a>

                    <a href="{{ url('/operasional') }}"
                       class="block rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->is('operasional*') ? 'bg-[#AD292E] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                        Operasional Gerobak
                    </a>

                    @if ((auth()->user()->role ?? null) === 'admin')
                        <a href="{{ url('/pengguna') }}"
                           class="block rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->is('pengguna*') ? 'bg-[#AD292E] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                            Kelola Pengguna
                        </a>
                    @endif

                    <div class="pt-3">
                        <form action="{{ url('/logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-left text-sm font-medium text-stone-700 hover:bg-stone-100">
                                Keluar
                            </button>
                        </form>
                    </div>
                </nav>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col">
                <header class="flex h-16 items-center justify-between border-b border-stone-200 bg-white px-6">
                    <h1 class="text-base font-semibold text-stone-900">
                        @yield('page-title', 'Operasional Gerobak')
                    </h1>
                    <div class="text-sm font-medium text-stone-600">
                        {{ auth()->user()->name ?? auth()->user()->email }}
                    </div>
                </header>

                <main class="flex-1 p-6">
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        {{-- Tampilan Sebelum Login (Hanya Kartu Login Terpusat, Tanpa Sidebar) --}}
        <div class="flex min-h-screen items-center justify-center px-4 py-10">
            <main class="w-full max-w-md">
                @yield('content')
            </main>
        </div>
    @endauth
</body>
</html>