<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>US-05 · Daftar menu — MAYSIE Kopi &amp; Teh</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8F5] text-[#1E1918] antialiased">
    @php
        $menus = $menus ?? [
            ['id' => 1, 'name' => 'Kopi Susu Gula Aren', 'category' => 'Kopi', 'price' => 18000, 'status' => 'Aktif'],
            ['id' => 2, 'name' => 'Es Teh Melati', 'category' => 'Teh', 'price' => 10000, 'status' => 'Aktif'],
            ['id' => 3, 'name' => 'Kopi Hitam Dingin', 'category' => 'Kopi', 'price' => 15000, 'status' => 'Aktif'],
            ['id' => 4, 'name' => 'Teh Lemon', 'category' => 'Teh', 'price' => 14000, 'status' => 'Aktif'],
            ['id' => 5, 'name' => 'Kopi Susu Pandan', 'category' => 'Kopi', 'price' => 20000, 'status' => 'Aktif'],
            ['id' => 6, 'name' => 'Teh Leci', 'category' => 'Teh', 'price' => 16000, 'status' => 'Nonaktif'],
        ];
    @endphp

    <div class="min-h-screen flex">
        <aside class="w-60 shrink-0 bg-white border-r border-[#EDE8E3] flex flex-col justify-between">
            <div>
                <div class="px-5 pt-6 pb-4 border-b border-[#F2ECE6] flex items-center justify-center">
                    <div class="h-16 w-16 rounded-full bg-[#A61C1C] text-white flex flex-col items-center justify-center select-none">
                        <span class="font-serif text-xl font-bold leading-none">M</span>
                        <span class="mt-0.5 text-[8px] font-semibold tracking-widest uppercase">MAYSIE</span>
                    </div>
                </div>

                <nav class="px-3 py-4 space-y-5 text-xs">
                    <div>
                        <div class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#8D827F]">TOKO</div>
                        <a href="{{ url('/dashboard') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[#2E2726] hover:bg-[#FAF8F5]">
                            <span>Operasional gerobak</span>
                        </a>
                    </div>

                    <div>
                        <div class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#8D827F]">MENU MINUMAN</div>
                        <div class="space-y-0.5">
                            <a href="{{ url('/menus') }}" class="flex items-center gap-2.5 rounded-lg bg-[#FDF2F2] px-3 py-2 font-semibold text-[#A61C1C]">
                                <span>Daftar menu</span>
                            </a>
                            <a href="{{ url('/menus/create') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[#2E2726] hover:bg-[#FAF8F5]">
                                <span>Tambah menu</span>
                            </a>
                            <a href="{{ url('/menus/manage') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[#2E2726] hover:bg-[#FAF8F5]">
                                <span>Kelola menu</span>
                            </a>
                            <a href="{{ url('/menus/availability') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[#2E2726] hover:bg-[#FAF8F5]">
                                <span>Hapus / nonaktifkan</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <div class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#8D827F]">PENJUALAN</div>
                        <div class="space-y-0.5 text-[#5A5250]">
                            <div class="rounded-lg px-3 py-2">Catat transaksi</div>
                            <div class="rounded-lg px-3 py-2">Hitung pembayaran</div>
                            <div class="rounded-lg px-3 py-2">Riwayat transaksi</div>
                            <div class="rounded-lg px-3 py-2">Laporan penjualan</div>
                        </div>
                    </div>

                    <div>
                        <div class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#8D827F]">PENGATURAN</div>
                        <div class="space-y-0.5 text-[#5A5250]">
                            <div class="rounded-lg px-3 py-2">Kelola pengguna</div>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="p-4 border-t border-[#F2ECE6] space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="h-8 w-8 rounded-lg bg-[#FDF2F2] text-[#A61C1C] flex items-center justify-center text-xs font-bold">K</div>
                    <div class="leading-tight">
                        <div class="text-xs font-semibold text-[#1E1918]">Kedai pusat</div>
                        <div class="text-[11px] text-[#7A716E]">Ruang kerja operasional</div>
                    </div>
                </div>
                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full rounded-lg border border-[#E5DFD9] bg-white px-3 py-1.5 text-xs font-medium text-[#2E2726] hover:bg-[#FAF8F5] cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-12 bg-white border-b border-[#EDE8E3] px-6 flex items-center justify-between text-xs">
                <div class="flex items-center gap-2 text-[#7A716E]">
                    <span>Ruang kerja</span>
                    <span>/</span>
                    <span class="font-semibold text-[#1E1918]">Menu minuman</span>
                </div>
                <div class="font-medium text-[#A61C1C]">Akses pemilik</div>
            </header>

            <main class="flex-1 px-8 py-7 max-w-6xl w-full">
                <div class="flex items-center gap-2 text-[11px] font-semibold tracking-wider uppercase text-[#A61C1C]">
                    <span class="inline-block w-4 h-[2px] bg-[#A61C1C]"></span>
                    <span>MENU MINUMAN / US-05</span>
                </div>

                <h1 class="mt-2 font-serif text-3xl font-bold tracking-tight text-[#1E1918]">Daftar menu</h1>
                <p class="mt-1 text-xs text-[#6E6563]">Lihat varian minuman, kategori, harga, dan ketersediaannya.</p>

                @if (session('status'))
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="mt-5 flex items-center justify-between gap-4">
                    <form action="{{ url('/menus') }}" method="GET" class="w-44">
                        <select
                            name="category"
                            onchange="this.form.submit()"
                            class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3 py-2 text-xs text-[#1E1918]"
                        >
                            <option value="">Semua kategori</option>
                            <option value="Kopi" @selected(request('category') === 'Kopi')>Kopi</option>
                            <option value="Teh" @selected(request('category') === 'Teh')>Teh</option>
                        </select>
                    </form>

                    <a
                        href="{{ url('/menus/create') }}"
                        class="rounded-lg bg-[#A61C1C] px-4 py-2 text-xs font-semibold text-white hover:bg-[#8E1717]"
                    >
                        + Tambah menu
                    </a>
                </div>

                <div class="mt-5 rounded-2xl bg-white border border-[#EDE8E3] p-6">
                    <h2 class="text-sm font-bold text-[#1E1918]">Katalog minuman</h2>
                    <p class="text-[11px] text-[#7A716E] mt-0.5">Harga jual dan status menu di MAYSIE Kopi &amp; Teh.</p>

                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#FAF8F5] text-[10px] font-semibold uppercase tracking-wider text-[#7A716E]">
                                    <th class="py-2.5 px-4 rounded-l-lg">Nama menu</th>
                                    <th class="py-2.5 px-4">Kategori</th>
                                    <th class="py-2.5 px-4">Harga</th>
                                    <th class="py-2.5 px-4 rounded-r-lg">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F2ECE6] text-xs">
                                @foreach ($menus as $menu)
                                    @php
                                        $name = is_array($menu) ? $menu['name'] : $menu->name;
                                        $category = is_array($menu) ? $menu['category'] : $menu->category;
                                        $price = is_array($menu) ? $menu['price'] : $menu->price;
                                        $status = is_array($menu) ? $menu['status'] : $menu->status;
                                    @endphp
                                    @if (!request('category') || request('category') === $category)
                                        <tr>
                                            <td class="py-3.5 px-4 font-semibold text-[#1E1918]">{{ $name }}</td>
                                            <td class="py-3.5 px-4">
                                                <span class="inline-block rounded bg-[#F5F0EB] px-2.5 py-0.5 text-[11px] text-[#5A5250]">
                                                    {{ $category }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 text-[#5A5250]">Rp{{ number_format((int) $price, 0, ',', '.') }}</td>
                                            <td class="py-3.5 px-4">
                                                @if (strtolower((string) $status) === 'aktif')
                                                    <span class="inline-block rounded bg-[#EAF7EE] px-2.5 py-0.5 text-[11px] font-medium text-[#1E7E45]">
                                                        Aktif
                                                    </span>
                                                @else
                                                    <span class="inline-block rounded bg-[#F3EFEA] px-2.5 py-0.5 text-[11px] font-medium text-[#7A716E]">
                                                        Nonaktif
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <p class="mt-4 text-[11px] text-[#7A716E]">
                        Harga dalam rupiah · Gunakan filter untuk melihat kategori tertentu.
                    </p>
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <a
                        href="{{ url('/menus/manage') }}"
                        class="rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs font-medium text-[#2E2726] hover:bg-[#FAF8F5]"
                    >
                        Kelola menu
                    </a>
                    <a
                        href="{{ url('/menus/availability') }}"
                        class="rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs font-medium text-[#2E2726] hover:bg-[#FAF8F5]"
                    >
                        Hapus / nonaktifkan
                    </a>
                </div>
            </main>

            <footer class="px-8 py-4 text-[11px] text-[#7A716E] flex items-center justify-between">
                <span>MAYSIE / KOPI &amp; TEH</span>
                <span>Ruang kerja kedai · 05 / 10</span>
            </footer>
        </div>
    </div>
</body>
</html>