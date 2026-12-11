@extends('layouts.app')

@section('title', 'Dashboard Terpadu - MAYSIE Kopi & Teh')
@section('breadcrumb', 'Operasional gerobak')

@section('content')
<div class="space-y-6">
    {{-- Notifikasi Flash & Error Validasi --}}
    @if (session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm text-red-800">
            <p class="font-semibold">Periksa kembali isian form:</p>
            <ul class="mt-1 list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Header Aktif --}}
    <div class="rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#A61C1C]">
            MAYSIE KOPI &amp; TEH · RUANG KERJA TERPADU
        </p>
        <h1 id="judul-panel" class="mt-1 text-2xl font-bold tracking-tight text-[#1E1918]">
            Operasional gerobak
        </h1>
        <p id="subjudul-panel" class="mt-1 text-sm text-[#786F6D]">
            Kelola status gerobak, menu minuman, transaksi penjualan, dan pengguna dalam satu layar.
        </p>
    </div>

    {{-- 1. Operasional gerobak --}}
    <section data-panel="gerobak" class="panel-item rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-[#1E1918]">Operasional gerobak</h2>
        <p class="mt-1 text-sm text-[#786F6D]">Status gerobak aktif hari ini di Kedai pusat.</p>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
            <div class="rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] p-4">
                <p class="text-xs text-[#786F6D]">Status gerobak</p>
                <p class="mt-1 font-bold text-emerald-700">{{ $operasional['status'] ?? 'Buka / Aktif' }}</p>
            </div>
            <div class="rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] p-4">
                <p class="text-xs text-[#786F6D]">Lokasi</p>
                <p class="mt-1 font-bold text-[#1E1918]">{{ $operasional['lokasi'] ?? 'Kedai pusat' }}</p>
            </div>
            <div class="rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] p-4">
                <p class="text-xs text-[#786F6D]">Petugas</p>
                <p class="mt-1 font-bold text-[#1E1918]">{{ auth()->user()->name ?? 'Rahmi' }}</p>
            </div>
        </div>

        @if (Route::has('dashboard.store'))
            <form action="{{ route('dashboard.store') }}" method="POST" class="mt-5 flex flex-wrap items-center gap-3 border-t border-[#F2ECE6] pt-4 text-sm">
                @csrf
                <select name="status_gerobak" class="rounded-xl border border-[#DFD8D0] bg-white px-3 py-2 text-[#1E1918]">
                    <option value="Buka / Aktif">Buka / Aktif</option>
                    <option value="Istirahat">Istirahat</option>
                    <option value="Tutup">Tutup</option>
                </select>
                <input type="text" name="catatan" placeholder="Catatan operasional hari ini..." class="flex-1 min-w-[200px] rounded-xl border border-[#DFD8D0] px-3 py-2">
                <button type="submit" class="rounded-xl bg-[#A61C1C] px-4 py-2 font-semibold text-white hover:opacity-95 cursor-pointer">
                    Simpan status
                </button>
            </form>
        @endif
    </section>

    {{-- 2. Daftar menu --}}
    <section data-panel="daftar-menu" class="panel-item hidden rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-lg font-semibold text-[#1E1918]">Daftar menu</h2>
                <p class="mt-1 text-sm text-[#786F6D]">Katalog minuman yang tersedia.</p>
            </div>
            <button type="button" data-jump-tab="tambah-menu" class="jump-tab-btn rounded-xl bg-[#A61C1C] px-4 py-2 text-xs font-semibold text-white hover:opacity-95 cursor-pointer">
                + Tambah menu
            </button>
        </div>
        <div class="mt-4 divide-y divide-[#F2ECE6] text-sm">
            @forelse (($menus ?? []) as $menu)
                @php
                    $namaMenu = is_array($menu) ? ($menu['nama'] ?? 'Menu') : ($menu->nama ?? $menu->name ?? 'Menu');
                    $kodeMenu = is_array($menu) ? ($menu['kode'] ?? '') : ($menu->kode ?? '');
                    $hargaMenu = is_array($menu) ? ($menu['harga'] ?? 0) : ($menu->harga ?? 0);
                    $statusMenu = is_array($menu) ? ($menu['status'] ?? 'Tersedia') : ($menu->status ?? 'Tersedia');
                @endphp
                <div class="flex items-center justify-between py-3">
                    <div>
                        <span class="font-semibold text-[#1E1918]">{{ $namaMenu }}</span>
                        @if ($kodeMenu)
                            <span class="ml-2 text-xs text-[#8A807E]">{{ $kodeMenu }}</span>
                        @endif
                    </div>
                    <span class="text-[#5C5351]">Rp{{ number_format((float) $hargaMenu, 0, ',', '.') }} · {{ $statusMenu }}</span>
                </div>
            @empty
                <p class="py-4 text-[#786F6D]">Belum ada data menu.</p>
            @endforelse
        </div>
    </section>

    {{-- 3. Tambah menu --}}
    <section data-panel="tambah-menu" class="panel-item hidden rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-[#1E1918]">Tambah menu</h2>
        <p class="mt-1 text-sm text-[#786F6D]">Tambahkan minuman baru ke daftar menu.</p>
        @if (Route::has('menus.store'))
            <form action="{{ route('menus.store') }}" method="POST" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
                @csrf
                <input type="text" name="kode" value="{{ old('kode') }}" placeholder="Kode (cth: MK01)" class="rounded-xl border border-[#DFD8D0] px-3 py-2">
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama minuman" required class="rounded-xl border border-[#DFD8D0] px-3 py-2">
                <input type="number" name="harga" value="{{ old('harga') }}" placeholder="Harga (Rp)" min="0" required class="rounded-xl border border-[#DFD8D0] px-3 py-2">
                <div class="sm:col-span-3">
                    <button type="submit" class="rounded-xl bg-[#A61C1C] px-4 py-2 font-semibold text-white hover:opacity-95 cursor-pointer">
                        Simpan menu
                    </button>
                </div>
            </form>
        @endif
    </section>

    {{-- 4. Kelola menu --}}
    <section data-panel="kelola-menu" class="panel-item hidden rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-[#1E1918]">Kelola menu</h2>
        <p class="mt-1 text-sm text-[#786F6D]">Perbarui detail dan harga minuman. Total menu saat ini: <strong>{{ count($menus ?? []) }}</strong>.</p>
        <div class="mt-4 space-y-3 text-sm">
            @forelse (($menus ?? []) as $menu)
                @php
                    $idMenu = is_array($menu) ? ($menu['id'] ?? null) : ($menu->id ?? null);
                    $namaMenu = is_array($menu) ? ($menu['nama'] ?? '') : ($menu->nama ?? $menu->name ?? '');
                    $hargaMenu = is_array($menu) ? ($menu['harga'] ?? 0) : ($menu->harga ?? 0);
                @endphp
                @if ($idMenu && Route::has('menus.update'))
                    <form action="{{ route('menus.update', $idMenu) }}" method="POST" class="flex flex-wrap items-center gap-2 rounded-xl border border-[#EDE8E3] p-3">
                        @csrf
                        @method('PUT')
                        <input type="text" name="nama" value="{{ $namaMenu }}" class="flex-1 min-w-[160px] rounded-lg border border-[#DFD8D0] px-3 py-1.5">
                        <input type="number" name="harga" value="{{ $hargaMenu }}" min="0" class="w-32 rounded-lg border border-[#DFD8D0] px-3 py-1.5">
                        <button type="submit" class="rounded-lg bg-[#2E2726] px-3 py-1.5 text-xs font-semibold text-white hover:opacity-95 cursor-pointer">
                            Update
                        </button>
                    </form>
                @else
                    <div class="flex items-center justify-between rounded-xl border border-[#EDE8E3] p-3">
                        <span class="font-medium text-[#1E1918]">{{ $namaMenu }}</span>
                        <span class="text-[#5C5351]">Rp{{ number_format((float) $hargaMenu, 0, ',', '.') }}</span>
                    </div>
                @endif
            @empty
                <p class="text-[#786F6D]">Belum ada menu untuk dikelola.</p>
            @endforelse
        </div>
    </section>

    {{-- 5. Hapus / nonaktifkan --}}
    <section data-panel="status-menu" class="panel-item hidden rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-[#1E1918]">Hapus / nonaktifkan</h2>
        <p class="mt-1 text-sm text-[#786F6D]">Atur ketersediaan atau hapus menu minuman.</p>
        <div class="mt-4 divide-y divide-[#F2ECE6] text-sm">
            @forelse (($menus ?? []) as $menu)
                @php
                    $idMenu = is_array($menu) ? ($menu['id'] ?? null) : ($menu->id ?? null);
                    $namaMenu = is_array($menu) ? ($menu['nama'] ?? 'Menu') : ($menu->nama ?? $menu->name ?? 'Menu');
                    $statusMenu = is_array($menu) ? ($menu['status'] ?? 'Tersedia') : ($menu->status ?? 'Tersedia');
                @endphp
                <div class="flex flex-wrap items-center justify-between gap-2 py-2.5">
                    <div>
                        <span class="font-medium text-[#1E1918]">{{ $namaMenu }}</span>
                        <span class="ml-2 text-xs text-[#786F6D]">({{ $statusMenu }})</span>
                    </div>
                    <div class="flex items-center gap-2">
                        @if ($idMenu && Route::has('menus.toggle'))
                            <form action="{{ route('menus.toggle', $idMenu) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="redirect_tab" value="status-menu">
                                <button type="submit" class="rounded-lg border border-[#DFD8D0] px-2.5 py-1 text-xs font-semibold text-[#2E2726] hover:bg-[#FAF8F5] cursor-pointer">
                                    Ubah status
                                </button>
                            </form>
                        @endif
                        @if ($idMenu && Route::has('menus.destroy'))
                            <form action="{{ route('menus.destroy', $idMenu) }}" method="POST" class="inline" onsubmit="return confirm('Hapus menu ini?');">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="redirect_tab" value="status-menu">
                                <button type="submit" class="rounded-lg bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100 cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="py-3 text-[#786F6D]">Belum ada menu.</p>
            @endforelse
        </div>
    </section>

    {{-- 6. Catat transaksi --}}
    <section data-panel="catat-transaksi" class="panel-item hidden rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-[#1E1918]">Catat transaksi</h2>
        <p class="mt-1 text-sm text-[#786F6D]">Pilih minuman untuk membuat pesanan baru.</p>
        @if (Route::has('transaksi.checkout'))
            <form action="{{ route('transaksi.checkout') }}" method="POST" class="mt-4 space-y-3 text-sm">
                @csrf
                @foreach (($menus ?? []) as $i => $menu)
                    @php
                        $idMenu = is_array($menu) ? ($menu['id'] ?? $i) : ($menu->id ?? $i);
                        $namaMenu = is_array($menu) ? ($menu['nama'] ?? 'Menu') : ($menu->nama ?? $menu->name ?? 'Menu');
                        $hargaMenu = is_array($menu) ? ($menu['harga'] ?? 0) : ($menu->harga ?? 0);
                    @endphp
                    <div class="flex items-center justify-between rounded-xl border border-[#EDE8E3] px-4 py-2.5">
                        <span>{{ $namaMenu }} — Rp{{ number_format((float) $hargaMenu, 0, ',', '.') }}</span>
                        <input type="number" name="items[{{ $idMenu }}][jumlah]" value="0" min="0" class="w-20 rounded-lg border border-[#DFD8D0] px-2 py-1 text-right">
                        <input type="hidden" name="items[{{ $idMenu }}][nama]" value="{{ $namaMenu }}">
                        <input type="hidden" name="items[{{ $idMenu }}][harga]" value="{{ $hargaMenu }}">
                    </div>
                @endforeach
                <button type="submit" class="rounded-xl bg-[#A61C1C] px-4 py-2.5 font-semibold text-white hover:opacity-95 cursor-pointer">
                    Lanjut ke pembayaran &rarr;
                </button>
            </form>
        @endif
    </section>

    {{-- 7. Hitung pembayaran --}}
    <section data-panel="pembayaran" class="panel-item hidden rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-[#1E1918]">Hitung pembayaran</h2>
        <p class="mt-1 text-sm text-[#786F6D]">Hitung total tagihan dan kembalian pelanggan.</p>
        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
            <div>
                <label class="block text-xs text-[#786F6D]">Total tagihan (Rp)</label>
                <input type="number" id="bayar-total" value="0" min="0" class="mt-1 w-full rounded-xl border border-[#DFD8D0] px-3 py-2">
            </div>
            <div>
                <label class="block text-xs text-[#786F6D]">Uang diterima (Rp)</label>
                <input type="number" id="bayar-masuk" value="0" min="0" class="mt-1 w-full rounded-xl border border-[#DFD8D0] px-3 py-2">
            </div>
            <div class="rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] p-3">
                <p class="text-xs text-[#786F6D]">Kembalian</p>
                <p id="bayar-kembali" class="mt-1 text-base font-bold text-emerald-700">Rp0</p>
            </div>
        </div>
    </section>

    {{-- 8. Riwayat transaksi --}}
    <section data-panel="riwayat" class="panel-item hidden rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-[#1E1918]">Riwayat transaksi</h2>
        <p class="mt-1 text-sm text-[#786F6D]">Daftar transaksi yang sudah tercatat.</p>
        <div class="mt-4 divide-y divide-[#F2ECE6] text-sm">
            @forelse (($transactions ?? []) as $trx)
                <div class="flex items-center justify-between py-2.5">
                    <span class="font-medium text-[#1E1918]">{{ $trx['kode'] ?? ('TRX #' . ($trx['id'] ?? '-')) }}</span>
                    <span class="text-[#5C5351]">Rp{{ number_format((float) ($trx['total'] ?? 0), 0, ',', '.') }}</span>
                </div>
            @empty
                <p class="py-3 text-[#786F6D]">Belum ada riwayat transaksi tercatat.</p>
            @endforelse
        </div>
    </section>

    {{-- 9. Laporan penjualan --}}
    <section data-panel="laporan" class="panel-item hidden rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-[#1E1918]">Laporan penjualan</h2>
        <p class="mt-1 text-sm text-[#786F6D]">Rekapitulasi penjualan kedai.</p>
        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 text-sm">
            <div class="rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] p-4">
                <p class="text-xs text-[#786F6D]">Total transaksi</p>
                <p class="mt-1 text-lg font-bold text-[#1E1918]">{{ $report['total_transaksi'] ?? count($transactions ?? []) }}</p>
            </div>
            <div class="rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] p-4">
                <p class="text-xs text-[#786F6D]">Total pendapatan</p>
                <p class="mt-1 text-lg font-bold text-[#A61C1C]">Rp{{ number_format((float) ($report['total_pendapatan'] ?? 0), 0, ',', '.') }}</p>
            </div>
        </div>
    </section>

    {{-- 10. Kelola pengguna --}}
    <section data-panel="pengguna" class="panel-item hidden rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-[#1E1918]">Kelola pengguna</h2>
        <p class="mt-1 text-sm text-[#786F6D]">Daftar akun dan peran pengguna.</p>
        <div class="mt-4 divide-y divide-[#F2ECE6] text-sm">
            @forelse (($users ?? []) as $u)
                <div class="flex items-center justify-between py-2.5">
                    <span class="font-semibold text-[#1E1918]">{{ $u->name }} ({{ $u->email }})</span>
                    <span class="rounded-md bg-[#FAF8F5] px-2.5 py-1 text-xs font-medium text-[#5C5351]">{{ ucfirst($u->role ?? 'staff') }}</span>
                </div>
            @empty
                <p class="py-3 text-[#786F6D]">Belum ada data pengguna.</p>
            @endforelse
        </div>
    </section>
</div>

@push('scripts')
<script>
    (function () {
        const infoPanel = {
            'gerobak': { title: 'Operasional gerobak', sub: 'Status gerobak aktif hari ini di Kedai pusat.' },
            'daftar-menu': { title: 'Daftar menu', sub: 'Katalog minuman yang tersedia.' },
            'tambah-menu': { title: 'Tambah menu', sub: 'Tambahkan minuman baru ke daftar menu.' },
            'kelola-menu': { title: 'Kelola menu', sub: 'Perbarui detail dan harga minuman.' },
            'status-menu': { title: 'Hapus / nonaktifkan', sub: 'Atur ketersediaan menu minuman.' },
            'catat-transaksi': { title: 'Catat transaksi', sub: 'Pilih minuman untuk membuat pesanan baru.' },
            'pembayaran': { title: 'Hitung pembayaran', sub: 'Hitung total tagihan dan kembalian pelanggan.' },
            'riwayat': { title: 'Riwayat transaksi', sub: 'Daftar transaksi yang sudah tercatat.' },
            'laporan': { title: 'Laporan penjualan', sub: 'Rekapitulasi penjualan kedai.' },
            'pengguna': { title: 'Kelola pengguna', sub: 'Daftar akun dan peran pengguna.' },
        };

        const flashTab = @json(session('active_tab', ''));

        function ambilTabDariHash() {
            const h = window.location.hash || '';
            if (h.startsWith('#tab-') && h.length > 5) {
                return h.slice(5);
            }
            return flashTab || '';
        }

        function aktifkanTab(tab) {
            const key = Object.prototype.hasOwnProperty.call(infoPanel, tab) ? tab : 'gerobak';

            document.querySelectorAll('.panel-item').forEach((sec) => {
                sec.classList.toggle('hidden', sec.dataset.panel !== key);
            });

            document.querySelectorAll('[data-sidebar-tab]').forEach((link) => {
                const isActive = link.dataset.sidebarTab === key;
                link.classList.toggle('bg-[#F8EAEA]', isActive);
                link.classList.toggle('text-[#A61C1C]', isActive);
                link.classList.toggle('font-semibold', isActive);
                link.classList.toggle('text-[#2E2726]', !isActive);
                link.classList.toggle('font-medium', !isActive);
            });

            const judulEl = document.getElementById('judul-panel');
            const subjudulEl = document.getElementById('subjudul-panel');
            const bcEl = document.getElementById('breadcrumb-aktif');

            if (judulEl) judulEl.textContent = infoPanel[key].title;
            if (subjudulEl) subjudulEl.textContent = infoPanel[key].sub;
            if (bcEl) bcEl.textContent = infoPanel[key].title;

            try {
                history.replaceState(null, '', '#tab-' + key);
            } catch (_) {}
        }

        document.addEventListener('click', function (e) {
            const link = e.target.closest('[data-sidebar-tab]');
            if (link && document.querySelector('.panel-item')) {
                e.preventDefault();
                aktifkanTab(link.dataset.sidebarTab);
                return;
            }

            const jumpBtn = e.target.closest('.jump-tab-btn');
            if (jumpBtn && jumpBtn.dataset.jumpTab) {
                aktifkanTab(jumpBtn.dataset.jumpTab);
            }
        });

        const totalInput = document.getElementById('bayar-total');
        const masukInput = document.getElementById('bayar-masuk');
        const kembaliEl = document.getElementById('bayar-kembali');

        function hitungKembalian() {
            if (!totalInput || !masukInput || !kembaliEl) return;
            const total = parseFloat(totalInput.value) || 0;
            const masuk = parseFloat(masukInput.value) || 0;
            const selisih = Math.max(0, masuk - total);
            kembaliEl.textContent = 'Rp' + selisih.toLocaleString('id-ID');
        }

        if (totalInput && masukInput) {
            totalInput.addEventListener('input', hitungKembalian);
            masukInput.addEventListener('input', hitungKembalian);
        }

        window.addEventListener('hashchange', function () {
            if (document.querySelector('.panel-item')) {
                aktifkanTab(ambilTabDariHash());
            }
        });

        if (document.querySelector('.panel-item')) {
            aktifkanTab(ambilTabDariHash());
        }
    })();
</script>
@endpush
@endsection