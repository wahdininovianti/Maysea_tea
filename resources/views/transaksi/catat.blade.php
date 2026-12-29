@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-red-700">
            PENJUALAN / US-06
        </p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-stone-900">
            Catat transaksi
        </h1>
        <p class="mt-1 text-sm text-stone-600">
            Pilih menu dan jumlah pesanan untuk membuat transaksi baru.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Kolom Kiri: Pilih minuman --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm lg:col-span-7">
            <h2 class="text-lg font-semibold text-stone-900">Pilih minuman</h2>
            <p class="mt-1 text-sm text-stone-500">Tambahkan minuman ke pesanan pelanggan.</p>

            <div class="mt-5 space-y-3">
                @foreach ($menus as $menu)
                    <div class="flex items-center justify-between rounded-xl border border-stone-200 px-4 py-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-rose-50 text-xs font-semibold text-rose-800">
                                {{ $menu['kode'] }}
                            </span>
                            <div>
                                <div class="font-semibold text-stone-900">{{ $menu['nama'] }}</div>
                                <div class="text-sm text-stone-500">
                                    Rp{{ number_format($menu['harga'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <span class="text-xs font-medium text-emerald-700">
                                {{ $menu['status'] }}
                            </span>
                            <button
                                type="button"
                                onclick="tambahItem({{ $menu['id'] }}, '{{ addslashes($menu['nama']) }}', {{ $menu['harga'] }})"
                                class="rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-xs font-medium text-stone-800 hover:bg-stone-50"
                            >
                                + Tambah
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 border-t border-stone-100 pt-4 text-xs text-stone-500">
                <p class="font-semibold text-stone-700">Cara menambah jumlah</p>
                <p class="mt-0.5">Ketuk Tambah lagi atau ubah jumlah pada ringkasan pesanan.</p>
            </div>
        </div>

        {{-- Kolom Kanan: Pesanan saat ini --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm lg:col-span-5">
            <h2 class="text-lg font-semibold text-stone-900">Pesanan saat ini</h2>
            <p class="mt-1 text-xs text-stone-500">Gerobak 01 · Transaksi baru</p>

            <form id="form-pesanan" action="{{ route('transaksi.checkout') }}" method="POST" class="mt-5">
                @csrf

                <div id="daftar-pesanan" class="divide-y divide-stone-100 border-t border-stone-100">
                    @php $idx = 0; @endphp
                    @foreach ($pesanan as $id => $item)
                        <div class="item-pesanan flex items-center justify-between py-3.5" data-id="{{ $id }}" data-harga="{{ $item['harga'] }}">
                            <span class="text-sm font-medium text-stone-800">{{ $item['nama'] }}</span>

                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    onclick="ubahJumlah({{ $id }}, -1)"
                                    class="flex h-7 w-7 items-center justify-center rounded-md border border-stone-300 text-sm text-stone-700 hover:bg-stone-50"
                                >
                                    -
                                </button>
                                <input
                                    type="number"
                                    name="items[{{ $id }}][jumlah]"
                                    id="qty-{{ $id }}"
                                    value="{{ $item['jumlah'] }}"
                                    min="0"
                                    readonly
                                    class="w-8 border-0 bg-transparent p-0 text-center text-sm font-semibold text-stone-900 focus:ring-0"
                                >
                                <button
                                    type="button"
                                    onclick="ubahJumlah({{ $id }}, 1)"
                                    class="flex h-7 w-7 items-center justify-center rounded-md border border-stone-300 text-sm text-stone-700 hover:bg-stone-50"
                                >
                                    +
                                </button>
                            </div>

                            <input type="hidden" name="items[{{ $id }}][nama]" value="{{ $item['nama'] }}">
                            <input type="hidden" name="items[{{ $id }}][harga]" value="{{ $item['harga'] }}">
                        </div>
                        @php $idx++; @endphp
                    @endforeach
                </div>

                <div class="mt-5 flex items-baseline justify-between border-t border-stone-200 pt-4">
                    <span class="text-sm font-medium text-stone-600">Perkiraan total</span>
                    <span id="perkiraan-total" class="text-2xl font-bold text-red-800">Rp0</span>
                </div>

                <button
                    type="submit"
                    class="mt-5 w-full rounded-xl bg-red-800 px-4 py-3 text-sm font-semibold text-white hover:bg-red-900"
                >
                    Lanjut ke pembayaran &rarr;
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function formatRupiah(angka) {
        return 'Rp' + Number(angka || 0).toLocaleString('id-ID');
    }

    function hitungTotal() {
        let total = 0;
        document.querySelectorAll('.item-pesanan').forEach((row) => {
            const id = row.dataset.id;
            const harga = Number(row.dataset.harga || 0);
            const qty = Number(document.getElementById('qty-' + id)?.value || 0);
            total += harga * qty;
        });
        document.getElementById('perkiraan-total').textContent = formatRupiah(total);
    }

    function ubahJumlah(id, delta) {
        const input = document.getElementById('qty-' + id);
        if (!input) return;
        const nextQty = Math.max(0, Number(input.value || 0) + delta);
        input.value = nextQty;
        hitungTotal();
    }

    function tambahItem(id, nama, harga) {
        const existing = document.querySelector(`.item-pesanan[data-id="${id}"]`);
        if (existing) {
            ubahJumlah(id, 1);
            return;
        }

        const container = document.getElementById('daftar-pesanan');
        const row = document.createElement('div');
        row.className = 'item-pesanan flex items-center justify-between py-3.5';
        row.dataset.id = id;
        row.dataset.harga = harga;
        row.innerHTML = `
            <span class="text-sm font-medium text-stone-800">${nama}</span>
            <div class="flex items-center gap-2">
                <button type="button" onclick="ubahJumlah(${id}, -1)" class="flex h-7 w-7 items-center justify-center rounded-md border border-stone-300 text-sm text-stone-700 hover:bg-stone-50">-</button>
                <input type="number" name="items[${id}][jumlah]" id="qty-${id}" value="1" min="0" readonly class="w-8 border-0 bg-transparent p-0 text-center text-sm font-semibold text-stone-900 focus:ring-0">
                <button type="button" onclick="ubahJumlah(${id}, 1)" class="flex h-7 w-7 items-center justify-center rounded-md border border-stone-300 text-sm text-stone-700 hover:bg-stone-50">+</button>
            </div>
            <input type="hidden" name="items[${id}][nama]" value="${nama}">
            <input type="hidden" name="items[${id}][harga]" value="${harga}">
        `;
        container.appendChild(row);
        hitungTotal();
    }

    document.addEventListener('DOMContentLoaded', hitungTotal);
</script>
@endsection