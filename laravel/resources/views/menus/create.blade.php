<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>US-02 · Tambah menu — MAYSIE Kopi &amp; Teh</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8F5] text-[#1E1918] antialiased">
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
                            <a href="{{ url('/menus/create') }}" class="flex items-center gap-2.5 rounded-lg bg-[#FDF2F2] px-3 py-2 font-semibold text-[#A61C1C]">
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
                    <span>MENU MINUMAN / US-02</span>
                </div>

                <h1 class="mt-2 font-serif text-3xl font-bold tracking-tight text-[#1E1918]">Tambah menu</h1>
                <p class="mt-1 text-xs text-[#6E6563]">Siapkan varian kopi atau teh baru agar siap dijual.</p>

                <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
                    <div class="lg:col-span-2 rounded-2xl bg-white border border-[#EDE8E3] p-6">
                        <h2 class="text-sm font-bold text-[#1E1918]">Detail menu baru</h2>
                        <p class="text-[11px] text-[#7A716E] mt-0.5 pb-4 border-b border-[#F2ECE6]">
                            Lengkapi informasi minuman sebelum menyimpan.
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

                        <form action="{{ url('/menus') }}" method="POST" class="mt-4 space-y-4">
                            @csrf

                            <div>
                                <label for="name" class="block text-xs font-semibold text-[#1E1918] mb-1.5">
                                    Nama varian
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    required
                                    placeholder="Contoh: Es Teh Rosela"
                                    class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs text-[#1E1918] placeholder-[#9C9290]"
                                >
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="category" class="block text-xs font-semibold text-[#1E1918] mb-1.5">
                                        Kategori
                                    </label>
                                    <select
                                        id="category"
                                        name="category"
                                        required
                                        class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs text-[#1E1918]"
                                    >
                                        <option value="" disabled @selected(!old('category'))>Pilih kategori</option>
                                        <option value="Kopi" @selected(old('category') === 'Kopi')>Kopi</option>
                                        <option value="Teh" @selected(old('category') === 'Teh')>Teh</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="price" class="block text-xs font-semibold text-[#1E1918] mb-1.5">
                                        Harga jual
                                    </label>
                                    <input
                                        type="number"
                                        id="price"
                                        name="price"
                                        value="{{ old('price') }}"
                                        min="0"
                                        step="500"
                                        required
                                        placeholder="Contoh: 16000"
                                        class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs text-[#1E1918] placeholder-[#9C9290]"
                                    >
                                </div>
                            </div>

                            <div>
                                <label for="status" class="block text-xs font-semibold text-[#1E1918] mb-1.5">
                                    Ketersediaan
                                </label>
                                <select
                                    id="status"
                                    name="status"
                                    class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs text-[#1E1918]"
                                >
                                    <option value="Aktif" @selected(old('status', 'Aktif') === 'Aktif')>Aktif</option>
                                    <option value="Nonaktif" @selected(old('status') === 'Nonaktif')>Nonaktif</option>
                                </select>
                            </div>

                            <div class="rounded-lg bg-[#FAF8F5] border border-[#EFEAE4] px-3.5 py-2.5 text-xs text-[#6E6563]">
                                Menu aktif ditandai tersedia di katalog.
                            </div>

                            <div class="pt-3 border-t border-[#F2ECE6] flex items-center justify-between gap-3">
                                <a
                                    href="{{ url('/menus') }}"
                                    class="rounded-lg border border-[#DCD4CC] bg-white px-3.5 py-2 text-xs font-medium text-[#2E2726] hover:bg-[#FAF8F5]"
                                >
                                    &larr; Kembali ke daftar
                                </a>

                                <button
                                    type="submit"
                                    class="rounded-lg bg-[#A61C1C] px-4 py-2 text-xs font-semibold text-white hover:bg-[#8E1717] cursor-pointer"
                                >
                                    Simpan menu
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="rounded-2xl bg-[#FBEAEA] border border-[#F5D6D6] p-5">
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A61C1C]">
                            PANDUAN MENU
                        </div>
                        <h2 class="mt-2 font-serif text-xl font-bold text-[#1E1918] leading-snug">
                            Nama yang mudah dikenali.
                        </h2>
                        <p class="mt-1.5 text-xs text-[#5A5250] leading-relaxed">
                            Gunakan nama varian yang sama dengan yang tertera pada papan menu. Pisahkan varian kopi dan teh agar mudah ditemukan.
                        </p>
                    </div>
                </div>
            </main>

            <footer class="px-8 py-4 text-[11px] text-[#7A716E] flex items-center justify-between">
                <span>MAYSIE / KOPI &amp; TEH</span>
                <span>Ruang kerja kedai · 02 / 10</span>
            </footer>
        </div>
    </div>
</body>
</html>