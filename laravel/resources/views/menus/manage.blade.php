<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>US-03 · Kelola menu — MAYSIE Kopi &amp; Teh</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8F5] text-[#1E1918] antialiased">
    @php
        $menus = $menus ?? [
            ['id' => 1, 'name' => 'Kopi Susu Gula Aren', 'category' => 'Kopi', 'price' => 18000, 'status' => 'Aktif'],
            ['id' => 2, 'name' => 'Es Teh Melati', 'category' => 'Teh', 'price' => 10000, 'status' => 'Aktif'],
            ['id' => 3, 'name' => 'Kopi Hitam Dingin', 'category' => 'Kopi', 'price' => 15000, 'status' => 'Aktif'],
            ['id' => 4, 'name' => 'Teh Lemon', 'category' => 'Teh', 'price' => 14000, 'status' => 'Aktif'],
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
                            <a href="{{ url('/menus') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[#2E2726] hover:bg-[#FAF8F5]">
                                <span>Daftar menu</span>
                            </a>
                            <a href="{{ url('/menus/create') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[#2E2726] hover:bg-[#FAF8F5]">
                                <span>Tambah menu</span>
                            </a>
                            <a href="{{ url('/menus/manage') }}" class="flex items-center gap-2.5 rounded-lg bg-[#FDF2F2] px-3 py-2 font-semibold text-[#A61C1C]">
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
                    <span>MENU MINUMAN / US-03</span>
                </div>

                <h1 class="mt-2 font-serif text-3xl font-bold tracking-tight text-[#1E1918]">Kelola menu</h1>
                <p class="mt-1 text-xs text-[#6E6563]">Perbarui nama, kategori, harga, dan ketersediaan minuman.</p>

                @if (session('status'))
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="mt-5 flex items-center justify-between gap-4">
                    <a
                        href="{{ url('/menus') }}"
                        class="rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs font-medium text-[#2E2726] hover:bg-[#FAF8F5]"
                    >
                        &larr; Daftar menu
                    </a>

                    <a
                        href="{{ url('/menus/create') }}"
                        class="rounded-lg bg-[#A61C1C] px-4 py-2 text-xs font-semibold text-white hover:bg-[#8E1717]"
                    >
                        + Tambah menu
                    </a>
                </div>

                <div class="mt-5 rounded-2xl bg-white border border-[#EDE8E3] p-6">
                    <h2 class="text-sm font-bold text-[#1E1918]">Menu yang dapat diedit</h2>
                    <p class="text-[11px] text-[#7A716E] mt-0.5">Pilih Edit pada minuman yang ingin diperbarui.</p>

                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#FAF8F5] text-[10px] font-semibold uppercase tracking-wider text-[#7A716E]">
                                    <th class="py-2.5 px-4 rounded-l-lg">Nama menu</th>
                                    <th class="py-2.5 px-4">Kategori</th>
                                    <th class="py-2.5 px-4">Harga</th>
                                    <th class="py-2.5 px-4">Status</th>
                                    <th class="py-2.5 px-4 rounded-r-lg text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F2ECE6] text-xs">
                                @foreach ($menus as $menu)
                                    @php
                                        $id = is_array($menu) ? $menu['id'] : $menu->id;
                                        $name = is_array($menu) ? $menu['name'] : $menu->name;
                                        $category = is_array($menu) ? $menu['category'] : $menu->category;
                                        $price = is_array($menu) ? $menu['price'] : $menu->price;
                                        $status = is_array($menu) ? $menu['status'] : $menu->status;
                                    @endphp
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
                                        <td class="py-3.5 px-4 text-right">
                                            <button
                                                type="button"
                                                onclick="openEditModal({{ $id }}, @js($name), @js($category), {{ (int) $price }}, @js($status))"
                                                class="rounded-lg border border-[#DCD4CC] bg-white px-3 py-1.5 text-xs font-medium text-[#2E2726] hover:bg-[#FAF8F5] cursor-pointer"
                                            >
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <p class="mt-4 text-[11px] text-[#7A716E]">
                        Menampilkan {{ count($menus) }} menu pilihan
                    </p>
                </div>

                {{-- Form Edit Menu --}}
                <div id="editMenuCard" class="mt-5 hidden rounded-2xl bg-white border border-[#EDE8E3] p-6">
                    <div class="flex items-center justify-between pb-3 border-b border-[#F2ECE6]">
                        <h3 class="text-sm font-bold text-[#1E1918]">Perbarui detail menu</h3>
                        <button type="button" onclick="closeEditModal()" class="text-xs text-[#7A716E] hover:text-[#1E1918] cursor-pointer">
                            Tutup
                        </button>
                    </div>

                    <form id="editMenuForm" action="{{ url('/menus/1') }}" method="POST" class="mt-4 space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="edit_name" class="block text-xs font-semibold text-[#1E1918] mb-1.5">
                                    Nama varian
                                </label>
                                <input
                                    type="text"
                                    id="edit_name"
                                    name="name"
                                    required
                                    class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs text-[#1E1918]"
                                >
                            </div>

                            <div>
                                <label for="edit_category" class="block text-xs font-semibold text-[#1E1918] mb-1.5">
                                    Kategori
                                </label>
                                <select
                                    id="edit_category"
                                    name="category"
                                    class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs text-[#1E1918]"
                                >
                                    <option value="Kopi">Kopi</option>
                                    <option value="Teh">Teh</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="edit_price" class="block text-xs font-semibold text-[#1E1918] mb-1.5">
                                    Harga jual
                                </label>
                                <input
                                    type="number"
                                    id="edit_price"
                                    name="price"
                                    min="0"
                                    step="500"
                                    required
                                    class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs text-[#1E1918]"
                                >
                            </div>

                            <div>
                                <label for="edit_status" class="block text-xs font-semibold text-[#1E1918] mb-1.5">
                                    Ketersediaan
                                </label>
                                <select
                                    id="edit_status"
                                    name="status"
                                    class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs text-[#1E1918]"
                                >
                                    <option value="Aktif">Aktif</option>
                                    <option value="Nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button
                                type="submit"
                                class="rounded-lg bg-[#A61C1C] px-4 py-2 text-xs font-semibold text-white hover:bg-[#8E1717] cursor-pointer"
                            >
                                Simpan perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </main>

            <footer class="px-8 py-4 text-[11px] text-[#7A716E] flex items-center justify-between">
                <span>MAYSIE / KOPI &amp; TEH</span>
                <span>Ruang kerja kedai · 03 / 10</span>
            </footer>
        </div>
    </div>

    <script>
        function openEditModal(id, name, category, price, status) {
            const card = document.getElementById('editMenuCard');
            const form = document.getElementById('editMenuForm');
            form.action = `{{ url('/menus') }}/${id}`;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_category').value = category;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_status').value = status;
            card.classList.remove('hidden');
            card.scrollIntoView({ behavior: 'smooth' });
        }

        function closeEditModal() {
            document.getElementById('editMenuCard').classList.add('hidden');
        }
    </script>
</body>
</html>