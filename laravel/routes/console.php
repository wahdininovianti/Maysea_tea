<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MAYSIE Kopi & Teh')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FAF8F5] text-[#1E1918] antialiased">
    <div class="min-h-screen flex">
        {{-- Sidebar Navigasi --}}
        <aside class="w-64 shrink-0 bg-white border-r border-[#EDE8E3] flex flex-col justify-between">
            <div>
                {{-- Logo / Brand --}}
                <div class="px-6 py-5 border-b border-[#F2ECE6] flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#A61C1C] text-white flex items-center justify-center font-serif font-bold text-lg">
                        M
                    </div>
                    <div>
                        <p class="font-serif font-bold text-sm leading-tight text-[#1E1918]">MAYSIE</p>
                        <p class="text-[11px] text-[#786F6D]">Kopi &amp; Teh</p>
                    </div>
                </div>

                {{-- Menu Navigasi --}}
                <nav class="p-4 space-y-5 text-xs">
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                            Toko
                        </p>
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('dashboard') ? 'bg-[#F8EAEA] text-[#A61C1C] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }} transition">
                            <span>Ringkasan / Dashboard</span>
                        </a>
                    </div>

                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                            Menu Minuman
                        </p>
                        <div class="space-y-1">
                            <a href="{{ Route::has('menus.index') ? route('menus.index') : '#' }}"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('menus.index') ? 'bg-[#F8EAEA] text-[#A61C1C] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }} transition">
                                <span>Daftar menu</span>
                            </a>
                            <a href="{{ Route::has('menus.create') ? route('menus.create') : '#' }}"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('menus.create') ? 'bg-[#F8EAEA] text-[#A61C1C] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }} transition">
                                <span>Tambah menu</span>
                            </a>
                            <a href="{{ Route::has('menus.manage') ? route('menus.manage') : '#' }}"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('menus.manage') ? 'bg-[#F8EAEA] text-[#A61C1C] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }} transition">
                                <span>Kelola menu</span>
                            </a>
                            <a href="{{ Route::has('menus.availability') ? route('menus.availability') : '#' }}"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('menus.availability') ? 'bg-[#F8EAEA] text-[#A61C1C] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }} transition">
                                <span>Hapus / nonaktifkan</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                            Penjualan
                        </p>
                        <div class="space-y-1">
                            <a href="{{ Route::has('transaksi.create') ? route('transaksi.create') : '#' }}"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('transaksi.create') ? 'bg-[#F8EAEA] text-[#A61C1C] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }} transition">
                                <span>Catat transaksi</span>
                            </a>
                            <a href="{{ Route::has('transaksi.pembayaran') ? route('transaksi.pembayaran') : '#' }}"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('transaksi.pembayaran') ? 'bg-[#F8EAEA] text-[#A61C1C] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }} transition">
                                <span>Hitung pembayaran</span>
                            </a>
                            <a href="{{ Route::has('transaksi.riwayat') ? route('transaksi.riwayat') : '#' }}"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('transaksi.riwayat') ? 'bg-[#F8EAEA] text-[#A61C1C] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }} transition">
                                <span>Riwayat transaksi</span>
                            </a>
                            <a href="{{ Route::has('laporan.penjualan') ? route('laporan.penjualan') : '#' }}"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('laporan.penjualan') ? 'bg-[#F8EAEA] text-[#A61C1C] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }} transition">
                                <span>Laporan penjualan</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                            Pengaturan
                        </p>
                        <div class="space-y-1">
                            <a href="{{ Route::has('pengaturan.pengguna') ? route('pengaturan.pengguna') : '#' }}"
                                class="flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium {{ request()->routeIs('pengaturan.pengguna') ? 'bg-[#F8EAEA] text-[#A61C1C] font-semibold' : 'text-[#2E2726] hover:bg-[#FAF8F5]' }} transition">
                                <span>Kelola pengguna</span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            {{-- Footer Workspace --}}
            <div class="p-4 border-t border-[#F2ECE6] text-xs">
                <div class="rounded-xl bg-[#FAF8F5] px-3 py-2.5">
                    <p class="font-semibold text-[#1E1918]">Kedai pusat</p>
                    <p class="text-[11px] text-[#786F6D]">Ruang kerja operasional</p>
                </div>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-14 bg-white border-b border-[#EDE8E3] px-6 flex items-center justify-between">
                <div class="text-xs text-[#786F6D]">
                    Ruang kerja / <span class="font-semibold text-[#1E1918]">@yield('breadcrumb', 'Menu minuman')</span>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    @auth
                    <span class="text-[#5C5351]">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="rounded-lg border border-[#DFD8D0] px-3 py-1 font-semibold text-[#2E2726] hover:bg-[#FAF8F5] cursor-pointer">
                            Keluar
                        </button>
                    </form>
                    @endauth
                </div>
            </header>

            <main class="flex-1 p-6 lg:p-8 max-w-6xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>