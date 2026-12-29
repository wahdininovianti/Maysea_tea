@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-red-700">
            PENJUALAN / US-07
        </p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-stone-900">
            Hitung pembayaran
        </h1>
        <p class="mt-1 text-sm text-stone-600">
            Periksa pesanan, total, dan metode pembayaran sebelum menyimpan transaksi.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Kolom Kiri: Rincian pesanan --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm lg:col-span-7">
            <h2 class="text-lg font-semibold text-stone-900">Rincian pesanan</h2>
            <p class="mt-1 text-xs text-stone-500">Gerobak 01 · Periksa jumlah sebelum menyimpan.</p>

            <div class="mt-5 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-stone-100 text-xs uppercase text-stone-400">
                            <th class="py-2.5 font-medium">Menu</th>
                            <th class="py-2.5 font-medium">Harga satuan</th>
                            <th class="py-2.5 font-medium">Jumlah</th>
                            <th class="py-2.5 text-right font-medium">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($pesanan as $item)
                            @php $subtotal = $item['harga'] * $item['jumlah']; @endphp
                            <tr>
                                <td class="py-4 font-semibold text-stone-900">{{ $item['nama'] }}</td>
                                <td class="py-4 text-stone-500">Rp{{ number_format($item['harga'], 0, ',', '.') }}</td>
                                <td class="py-4 font-semibold text-stone-800">{{ $item['jumlah'] }}</td>
                                <td class="py-4 text-right font-semibold text-stone-900">
                                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-stone-500">
                                    Belum ada item pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                <a
                    href="{{ route('transaksi.create') }}"
                    class="inline-flex items-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-xs font-medium text-stone-700 hover:bg-stone-50"
                >
                    &larr; Kembali ke pesanan
                </a>
            </div>
        </div>

        {{-- Kolom Kanan: Total bayar & metode pembayaran --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm lg:col-span-5">
            <div class="rounded-xl bg-stone-900 p-5 text-white">
                <p class="text-xs uppercase tracking-wider text-stone-400">Total bayar</p>
                <p class="mt-2 text-3xl font-bold">
                    Rp{{ number_format($totalBayar, 0, ',', '.') }}
                </p>
            </div>

            <form action="{{ route('transaksi.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="metode_pembayaran" class="block text-xs font-semibold text-stone-700">
                        Metode pembayaran
                    </label>
                    <select
                        name="metode_pembayaran"
                        id="metode_pembayaran"
                        class="mt-2 block w-full rounded-lg border border-stone-300 bg-white px-3 py-2.5 text-sm text-stone-800 focus:border-red-700 focus:outline-none"
                    >
                        <option value="Tunai" selected>Tunai</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Transfer">Transfer</option>
                    </select>
                </div>

                <p class="text-xs text-stone-500">
                    Total dihitung dari harga satuan &times; jumlah pesanan.
                </p>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-red-800 px-4 py-3 text-sm font-semibold text-white hover:bg-red-900"
                >
                    Simpan transaksi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection