<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>US-01 · Operasional gerobak — MAYSIE Kopi &amp; Teh</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAF8F5] text-[#1E1918] antialiased">
    @php
        $g1Status = old('gerobak_01_status', $g1->status ?? 'aktif');
        $g1Buka = old('gerobak_01_jam_buka', $g1->jam_buka ?? '08.00 WIB');
        $g1Tutup = old('gerobak_01_jam_tutup', $g1->jam_tutup ?? '17.00 WIB');

        $g2Status = old('gerobak_02_status', $g2->status ?? 'aktif');
        $g2Buka = old('gerobak_02_jam_buka', $g2->jam_buka ?? '09.00 WIB');
        $g2Tutup = old('gerobak_02_jam_tutup', $g2->jam_tutup ?? '17.00 WIB');

        $jamBukaOptions = $jamBukaOptions ?? ['08.00 WIB', '09.00 WIB', '10.00 WIB'];
        $jamTutupOptions = $jamTutupOptions ?? ['17.00 WIB', '18.00 WIB', '20.00 WIB'];

        $aktifCount = $aktifCount ?? (
            ($g1Status === 'aktif' ? 1 : 0) + ($g2Status === 'aktif' ? 1 : 0)
        );
    @endphp

    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="w-60 shrink-0 bg-white border-r border-[#EDE8E3] flex flex-col justify-between">
            <div>
                <div class="px-5 pt-6 pb-4 border-b border-[#F2ECE6] flex items-center justify-center">
                    <div class="h-16 w-16 rounded-full bg-[#A61C1C] text-white flex flex-col items-center justify-center shadow-xs select-none">
                        <span class="font-serif text-xl font-bold leading-none">M</span>
                        <span class="mt-0.5 text-[8px] font-semibold tracking-widest uppercase">MAYSIE</span>
                    </div>
                </div>

                <nav class="px-3 py-4 space-y-5 text-xs">
                    <div>
                        <div class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#8D827F]">
                            TOKO
                        </div>
                        <a
                            href="{{ route('dashboard') }}"
                            class="flex items-center gap-2.5 rounded-lg bg-[#FDF2F2] px-3 py-2 font-semibold text-[#A61C1C]"
                        >
                            <span>Operasional gerobak</span>
                        </a>
                    </div>

                    <div>
                        <div class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#8D827F]">
                            MENU MINUMAN
                        </div>
                        <div class="space-y-0.5">
                            <a
                                href="{{ route('menus.index') }}"
                                class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[#2E2726] hover:bg-[#FAF8F5] transition"
                            >
                                <span>Daftar menu</span>
                            </a>
                            <a
                                href="{{ route('menus.create') }}"
                                class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[#2E2726] hover:bg-[#FAF8F5] transition"
                            >
                                <span>Tambah menu</span>
                            </a>
                            <a
                                href="{{ route('menus.manage') }}"
                                class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[#2E2726] hover:bg-[#FAF8F5] transition"
                            >
                                <span>Kelola menu</span>
                            </a>
                            <a
                                href="{{ route('menus.availability') }}"
                                class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[#2E2726] hover:bg-[#FAF8F5] transition"
                            >
                                <span>Hapus / nonaktifkan</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <div class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#8D827F]">
                            PENJUALAN
                        </div>
                        <div class="space-y-0.5 text-[#5A5250]">
                            <div class="flex items-center gap-2.5 rounded-lg px-3 py-2">
                                <span>Catat transaksi</span>
                            </div>
                            <div class="flex items-center gap-2.5 rounded-lg px-3 py-2">
                                <span>Hitung pembayaran</span>
                            </div>
                            <div class="flex items-center gap-2.5 rounded-lg px-3 py-2">
                                <span>Riwayat transaksi</span>
                            </div>
                            <div class="flex items-center gap-2.5 rounded-lg px-3 py-2">
                                <span>Laporan penjualan</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="px-3 mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-[#8D827F]">
                            PENGATURAN
                        </div>
                        <div class="space-y-0.5 text-[#5A5250]">
                            <div class="flex items-center gap-2.5 rounded-lg px-3 py-2">
                                <span>Kelola pengguna</span>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="p-4 border-t border-[#F2ECE6] space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="h-8 w-8 rounded-lg bg-[#FDF2F2] text-[#A61C1C] flex items-center justify-center text-xs font-bold">
                        K
                    </div>
                    <div class="leading-tight">
                        <div class="text-xs font-semibold text-[#1E1918]">Kedai pusat</div>
                        <div class="text-[11px] text-[#7A716E]">Ruang kerja operasional</div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="w-full rounded-lg border border-[#E5DFD9] bg-white px-3 py-1.5 text-xs font-medium text-[#2E2726] hover:bg-[#FAF8F5] transition cursor-pointer"
                    >
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Area Utama --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-12 bg-white border-b border-[#EDE8E3] px-6 flex items-center justify-between text-xs">
                <div class="flex items-center gap-2 text-[#7A716E]">
                    <span>Ruang kerja</span>
                    <span>/</span>
                    <span class="font-semibold text-[#1E1918]">Toko</span>
                </div>

                <div class="flex items-center gap-1.5 font-medium text-[#A61C1C]">
                    <span>Akses pemilik</span>
                </div>
            </header>

            <main class="flex-1 px-8 py-7 max-w-6xl w-full">
                <div class="flex items-center gap-2 text-[11px] font-semibold tracking-wider uppercase text-[#A61C1C]">
                    <span class="inline-block w-4 h-[2px] bg-[#A61C1C]"></span>
                    <span>TOKO / US-01</span>
                </div>

                <h1 class="mt-2 font-serif text-3xl font-bold tracking-tight text-[#1E1918]">
                    Operasional gerobak
                </h1>
                <p class="mt-1 text-xs text-[#6E6563]">
                    Catat jam buka dan status dua gerobak untuk operasional harian.
                </p>

                @if (session('status'))
                    <div class="mt-4 rounded-xl bg-[#EAF7EE] border border-[#CBEAD5] px-4 py-3 text-xs font-medium text-[#1E7E45]">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 rounded-xl bg-[#FBEAEA] border border-[#F5D6D6] px-4 py-3 text-xs text-[#A61C1C]">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
                    {{-- Form Catatan Hari Ini --}}
                    <div class="lg:col-span-2 rounded-2xl bg-white border border-[#EDE8E3] p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h2 class="text-sm font-bold text-[#1E1918]">Catatan hari ini</h2>
                                <p class="text-[11px] text-[#7A716E] mt-0.5">
                                    {{ $tanggalHariIni ?? 'Sabtu, 22 Agustus 2026' }}
                                </p>
                            </div>
                            <span class="rounded-full bg-[#EAF7EE] px-2.5 py-1 text-[11px] font-medium text-[#1E7E45]">
                                {{ $aktifCount }} gerobak aktif
                            </span>
                        </div>

                        <form action="{{ route('dashboard.store') }}" method="POST" class="mt-5 space-y-4">
                            @csrf

                            {{-- Gerobak 01 --}}
                            <div class="rounded-xl bg-[#FAF8F5] border border-[#EFEAE4] p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <div class="text-xs font-bold text-[#1E1918]">
                                            {{ $g1->nama_gerobak ?? 'Gerobak 01' }}
                                        </div>
                                        <div class="text-[11px] text-[#7A716E]">
                                            {{ $g1->lokasi ?? 'Depan kedai' }}
                                        </div>
                                    </div>
                                    <select
                                        name="gerobak_01_status"
                                        class="rounded-lg border border-[#DCD4CC] bg-white px-3 py-1.5 text-xs text-[#1E1918]"
                                    >
                                        <option value="aktif" @selected($g1Status === 'aktif')>Aktif</option>
                                        <option value="nonaktif" @selected($g1Status === 'nonaktif')>Nonaktif</option>
                                    </select>
                                </div>

                                <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label for="gerobak_01_jam_buka" class="block text-[11px] font-medium text-[#5A5250] mb-1">
                                            Jam buka
                                        </label>
                                        <select
                                            id="gerobak_01_jam_buka"
                                            name="gerobak_01_jam_buka"
                                            class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3 py-2 text-xs text-[#1E1918]"
                                        >
                                            @foreach ($jamBukaOptions as $jam)
                                                <option value="{{ $jam }}" @selected($g1Buka === $jam)>{{ $jam }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="gerobak_01_jam_tutup" class="block text-[11px] font-medium text-[#5A5250] mb-1">
                                            Jam tutup
                                        </label>
                                        <select
                                            id="gerobak_01_jam_tutup"
                                            name="gerobak_01_jam_tutup"
                                            class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3 py-2 text-xs text-[#1E1918]"
                                        >
                                            @foreach ($jamTutupOptions as $jam)
                                                <option value="{{ $jam }}" @selected($g1Tutup === $jam)>{{ $jam }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- Gerobak 02 --}}
                            <div class="rounded-xl bg-[#FAF8F5] border border-[#EFEAE4] p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <div class="text-xs font-bold text-[#1E1918]">
                                            {{ $g2->nama_gerobak ?? 'Gerobak 02' }}
                                        </div>
                                        <div class="text-[11px] text-[#7A716E]">
                                            {{ $g2->lokasi ?? 'Area pasar' }}
                                        </div>
                                    </div>
                                    <select
                                        name="gerobak_02_status"
                                        class="rounded-lg border border-[#DCD4CC] bg-white px-3 py-1.5 text-xs text-[#1E1918]"
                                    >
                                        <option value="aktif" @selected($g2Status === 'aktif')>Aktif</option>
                                        <option value="nonaktif" @selected($g2Status === 'nonaktif')>Nonaktif</option>
                                    </select>
                                </div>

                                <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label for="gerobak_02_jam_buka" class="block text-[11px] font-medium text-[#5A5250] mb-1">
                                            Jam buka
                                        </label>
                                        <select
                                            id="gerobak_02_jam_buka"
                                            name="gerobak_02_jam_buka"
                                            class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3 py-2 text-xs text-[#1E1918]"
                                        >
                                            @foreach ($jamBukaOptions as $jam)
                                                <option value="{{ $jam }}" @selected($g2Buka === $jam)>{{ $jam }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="gerobak_02_jam_tutup" class="block text-[11px] font-medium text-[#5A5250] mb-1">
                                            Jam tutup
                                        </label>
                                        <select
                                            id="gerobak_02_jam_tutup"
                                            name="gerobak_02_jam_tutup"
                                            class="w-full rounded-lg border border-[#DCD4CC] bg-white px-3 py-2 text-xs text-[#1E1918]"
                                        >
                                            @foreach ($jamTutupOptions as $jam)
                                                <option value="{{ $jam }}" @selected($g2Tutup === $jam)>{{ $jam }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-1 flex items-center justify-between gap-4">
                                <span class="text-[11px] text-[#7A716E]">
                                    Jam mengikuti waktu setempat (WIB).
                                </span>
                                <button
                                    type="submit"
                                    class="rounded-lg bg-[#A61C1C] px-4 py-2 text-xs font-semibold text-white hover:bg-[#8E1717] transition cursor-pointer"
                                >
                                    Simpan operasional
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Panel Samping Kanan --}}
                    <div class="space-y-4">
                        <div class="rounded-2xl bg-[#FBEAEA] border border-[#F5D6D6] p-5">
                            <div class="text-[10px] font-semibold uppercase tracking-wider text-[#A61C1C]">
                                BUKU OPERASIONAL
                            </div>
                            <h2 class="mt-2 font-serif text-xl font-bold text-[#1E1918] leading-snug">
                                Dua gerobak, satu catatan.
                            </h2>
                            <p class="mt-1.5 text-xs text-[#5A5250] leading-relaxed">
                                Tandai gerobak aktif jika melayani pelanggan. Catat jam buka dan tutup untuk hari ini.
                            </p>
                        </div>

                        <div class="rounded-2xl bg-white border border-[#EDE8E3] p-5">
                            <h3 class="text-xs font-bold text-[#1E1918]">Catatan terakhir</h3>
                            <p class="text-[11px] text-[#7A716E] mt-0.5 pb-3 border-b border-[#F2ECE6]">
                                {{ $catatanTerakhirTanggal ?? 'Jumat, 21 Agustus 2026' }}
                            </p>
                            <div class="mt-3 space-y-2 text-xs text-[#2E2726]">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium">{{ $g1->nama_gerobak ?? 'Gerobak 01' }}</span>
                                    <span class="text-[#6E6563]">
                                        {{ str_replace(' WIB', '', $g1Buka) }}–{{ $g1Tutup }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="font-medium">{{ $g2->nama_gerobak ?? 'Gerobak 02' }}</span>
                                    <span class="text-[#6E6563]">
                                        {{ str_replace(' WIB', '', $g2Buka) }}–{{ $g2Tutup }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="px-8 py-4 text-[11px] text-[#7A716E] flex items-center justify-between">
                <span>MAYSIE / KOPI &amp; TEH</span>
                <span>Ruang kerja kedai · 01 / 10</span>
            </footer>
        </div>
    </div>
</body>
</html>