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
                <div style="padding: 18px 16px; border-bottom: 1px solid #F2ECE6; display: flex; align-items: center; justify-content: center; min-height: 124px;">
                    <a href="{{ route('dashboard') }}#tab-gerobak" style="display: inline-flex; align-items: center; justify-content: center; text-decoration: none;" title="MAYSIE Kopi & Teh">
                        <svg viewBox="0 0 140 140" style="width: 96px; height: 96px; display: block; flex-shrink: 0;" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="MAYSIE Kopi & Teh">
                            {{-- Lingkaran latar merah tua --}}
                            <circle cx="70" cy="70" r="65" fill="#B22222" />

                            {{-- Sedotan --}}
                            <path d="M77 24 L84 26 L78 43 L73 41 Z" fill="#FFFFFF" />
                            <rect x="78.5" y="23" width="6.5" height="3.2" rx="1" transform="rotate(16 78.5 23)" fill="#B22222" />

                            {{-- Tutup gelas --}}
                            <ellipse cx="67" cy="40" rx="18" ry="3.8" fill="#FFFFFF" />
                            <path d="M51 40 C51 37, 83 37, 83 40 L81 44 C81 45.8, 53 45.8, 53 44 Z" fill="#FFFFFF" />
                            <ellipse cx="67" cy="44.8" rx="20.5" ry="3.2" fill="#FFFFFF" />
                            <path d="M48 45.5 L86 45.5 C86 47.5, 48 47.5, 48 45.5 Z" fill="#B22222" opacity="0.35" />

                            {{-- Badan gelas minuman --}}
                            <path d="M52 48.5 L82 48.5 L77 86.5 C76.7 88.5, 75.2 89.5, 73.2 89.5 L60.8 89.5 C58.8 89.5, 57.3 88.5, 57 86.5 Z" fill="#FFFFFF" />

                            {{-- Aksen cairan / gelombang di bagian bawah & atas gelas --}}
                            <path d="M53 49.5 L81 49.5 L80.2 55.5 C75 53.5, 69 56.5, 63 54.5 C58.5 53, 55.5 54.5, 53.6 55.5 Z" fill="#B22222" />
                            <path d="M55.8 75.5 C61 73, 66 77.5, 72 75 C74.5 74, 76.8 74.5, 78.2 75.2 L76.8 85.5 C76.5 87, 75.3 87.8, 73.5 87.8 L60.5 87.8 C58.7 87.8, 57.5 87, 57.2 85.5 Z" fill="#B22222" />
                            <circle cx="62" cy="80" r="1.1" fill="#FFFFFF" />
                            <circle cx="67" cy="82.5" r="0.9" fill="#FFFFFF" />
                            <circle cx="72" cy="79.5" r="1.2" fill="#FFFFFF" />

                            {{-- Huruf M besar di tengah gelas --}}
                            <text x="67" y="72.5" text-anchor="middle" fill="#B22222" font-family="Georgia, 'Times New Roman', serif" font-size="25" font-weight="700" letter-spacing="-0.5">
                                M
                            </text>

                            {{-- Teks MAYSIE --}}
                            <text x="70" y="106.5" text-anchor="middle" fill="#FFFFFF" font-family="Georgia, 'Times New Roman', serif" font-size="15.5" font-weight="500" letter-spacing="2.2">
                                MAYSIE
                            </text>

                            {{-- Teks KOPI & TEH --}}
                            <text x="70" y="117.5" text-anchor="middle" fill="#FFFFFF" font-family="system-ui, -apple-system, sans-serif" font-size="7.2" font-weight="500" letter-spacing="2.1">
                                KOPI &amp; TEH
                            </text>
                        </svg>
                    </a>
                </div>

                {{-- Menu Navigasi --}}
                <nav class="p-4 space-y-5 text-xs">
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                            Toko
                        </p>
                        <a href="{{ route('dashboard') }}#tab-gerobak" data-sidebar-tab="gerobak"
                            class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium text-[#2E2726] hover:bg-[#FAF8F5] transition">
                            <span>Operasional gerobak</span>
                        </a>
                    </div>

                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                            Menu Minuman
                        </p>
                        <div class="space-y-1">
                            <a href="{{ route('dashboard') }}#tab-daftar-menu" data-sidebar-tab="daftar-menu"
                                class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium text-[#2E2726] hover:bg-[#FAF8F5] transition">
                                <span>Daftar menu</span>
                            </a>
                            <a href="{{ route('dashboard') }}#tab-tambah-menu" data-sidebar-tab="tambah-menu"
                                class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium text-[#2E2726] hover:bg-[#FAF8F5] transition">
                                <span>Tambah menu</span>
                            </a>
                            <a href="{{ route('dashboard') }}#tab-kelola-menu" data-sidebar-tab="kelola-menu"
                                class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium text-[#2E2726] hover:bg-[#FAF8F5] transition">
                                <span>Kelola menu</span>
                            </a>
                            <a href="{{ route('dashboard') }}#tab-status-menu" data-sidebar-tab="status-menu"
                                class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium text-[#2E2726] hover:bg-[#FAF8F5] transition">
                                <span>Hapus / nonaktifkan</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                            Penjualan
                        </p>
                        <div class="space-y-1">
                            <a href="{{ route('dashboard') }}#tab-catat-transaksi" data-sidebar-tab="catat-transaksi"
                                class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium text-[#2E2726] hover:bg-[#FAF8F5] transition">
                                <span>Catat transaksi</span>
                            </a>
                            <a href="{{ route('dashboard') }}#tab-pembayaran" data-sidebar-tab="pembayaran"
                                class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium text-[#2E2726] hover:bg-[#FAF8F5] transition">
                                <span>Hitung pembayaran</span>
                            </a>
                            <a href="{{ route('dashboard') }}#tab-riwayat" data-sidebar-tab="riwayat"
                                class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium text-[#2E2726] hover:bg-[#FAF8F5] transition">
                                <span>Riwayat transaksi</span>
                            </a>
                            <a href="{{ route('dashboard') }}#tab-laporan" data-sidebar-tab="laporan"
                                class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium text-[#2E2726] hover:bg-[#FAF8F5] transition">
                                <span>Laporan penjualan</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-[#8A807E]">
                            Pengaturan
                        </p>
                        <div class="space-y-1">
                            <a href="{{ route('dashboard') }}#tab-pengguna" data-sidebar-tab="pengguna"
                                class="sidebar-link flex items-center gap-2.5 rounded-xl px-3 py-2 font-medium text-[#2E2726] hover:bg-[#FAF8F5] transition">
                                <span>Kelola pengguna</span>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            {{-- Footer Workspace --}}
            <div class="p-4 border-t border-[#F2ECE6] text-xs space-y-2">
                <div class="rounded-xl bg-[#FAF8F5] px-3 py-2.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="font-semibold text-[#1E1918]">Kedai pusat</p>
                        <p class="text-[11px] text-[#786F6D]">Ruang kerja operasional</p>
                    </div>
                    @auth
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                class="rounded-lg border border-[#DFD8D0] bg-white px-2.5 py-1 text-[11px] font-semibold text-[#A61C1C] hover:bg-[#F8EAEA] transition cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-14 bg-white border-b border-[#EDE8E3] px-6 flex items-center justify-between">
                <div class="text-xs text-[#786F6D]">
                    Ruang kerja / <span id="breadcrumb-aktif" class="font-semibold text-[#1E1918]">@yield('breadcrumb', 'Operasional gerobak')</span>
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

    @stack('scripts')
</body>

</html>