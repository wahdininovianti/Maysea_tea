<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Maysea Tea')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root {
            --maysie-bg: #FAF8F5;
            --maysie-surface: #FFFFFF;
            --maysie-border: #EDE8E3;
            --maysie-accent: #9E2A2B;
            --maysie-text: #2E2726;
        }

        body {
            background-color: var(--maysie-bg);
            color: var(--maysie-text);
        }

        .sidebar-link.active,
        .sidebar-link[aria-current="page"] {
            background-color: #FDF2F2;
            color: var(--maysie-accent);
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-[#FAF8F5] text-[#2E2726] antialiased">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-white border-r border-[#EDE8E3] shrink-0 flex flex-col">
            <div class="border-b border-[#EDE8E3] px-4 py-4 flex items-center justify-center">
                <a href="{{ route('dashboard') }}" class="inline-flex flex-col items-center gap-1.5">
                    <img
                        src="{{ asset('images/logo-maysie.png') }}?v={{ time() }}"
                        alt="Maysie Kopi & Teh"
                        class="h-14 w-14 rounded-full object-cover"
                    >
                </a>
            </div>

            <nav class="p-4 space-y-5 text-xs flex-1">
                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                        Toko
                    </p>
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('dashboard') ? 'bg-[#FDF2F2] text-[#9E2A2B] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }}">
                        <span>Operasional gerobak</span>
                    </a>
                </div>

                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                        Menu Minuman
                    </p>
                    <div class="space-y-1">
                        <a href="{{ route('menus.index') }}"
                            class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('menus.index') ? 'bg-[#FDF2F2] text-[#9E2A2B] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }}">
                            <span>Daftar menu</span>
                        </a>
                        <a href="{{ route('menus.create') }}"
                            class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('menus.create') ? 'bg-[#FDF2F2] text-[#9E2A2B] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }}">
                            <span>Tambah menu</span>
                        </a>
                        <a href="{{ route('menus.manage') }}"
                            class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('menus.manage') ? 'bg-[#FDF2F2] text-[#9E2A2B] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }}">
                            <span>Kelola menu</span>
                        </a>
                        <a href="{{ route('menus.availability') }}"
                            class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('menus.availability') ? 'bg-[#FDF2F2] text-[#9E2A2B] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }}">
                            <span>Hapus / nonaktifkan</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                        Penjualan
                    </p>
                    <div class="space-y-1">
                        <a href="{{ route('transaksi.create') }}"
                            class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('transaksi.create') ? 'bg-[#FDF2F2] text-[#9E2A2B] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }}">
                            <span>Catat transaksi</span>
                        </a>
                        <a href="{{ route('transaksi.pembayaran') }}"
                            class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('transaksi.pembayaran') ? 'bg-[#FDF2F2] text-[#9E2A2B] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }}">
                            <span>Hitung pembayaran</span>
                        </a>
                        <a href="{{ route('transaksi.riwayat') }}"
                            class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('transaksi.riwayat') ? 'bg-[#FDF2F2] text-[#9E2A2B] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }}">
                            <span>Riwayat transaksi</span>
                        </a>
                        <a href="{{ route('laporan.penjualan') }}"
                            class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('laporan.penjualan') ? 'bg-[#FDF2F2] text-[#9E2A2B] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }}">
                            <span>Laporan penjualan</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                        Pengaturan
                    </p>
                    <div class="space-y-1">
                        <a href="{{ route('pengaturan.pengguna') }}"
                            class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium transition {{ request()->routeIs('pengaturan.pengguna') ? 'bg-[#FDF2F2] text-[#9E2A2B] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }}">
                            <span>Kelola pengguna</span>
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <main class="flex-1 p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>