@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-red-700">
            PENJUALAN / US-08
        </p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-stone-900">
            Riwayat transaksi
        </h1>
        <p class="mt-1 text-sm text-stone-600">
            Telusuri penjualan berdasarkan tanggal dan periksa rincian transaksi.
        </p>
    </div>

    @if (session('status'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-4">
        <form action="{{ route('transaksi.riwayat') }}" method="GET" class="flex items-center gap-2">
            <input
                type="date"
                name="tanggal"
                value="{{ $tanggal }}"
                onchange="this.form.submit()"
                class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm text-stone-800 shadow-sm focus:border-red-700 focus:outline-none"
            >
        </form>

        <a
            href="{{ route('transaksi.create') }}"
            class="inline-flex items-center rounded-xl bg-red-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-900"
        >
            + Transaksi baru
        </a>
    </div>

    <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-stone-900">Transaksi berdasarkan tanggal</h2>
        <p class="mt-1 text-xs text-stone-500">Daftar transaksi pada tanggal yang dipilih.</p>

        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-stone-100 text-xs uppercase text-stone-400">
                        <th class="py-3 font-medium">ID transaksi</th>
                        <th class="py-3 font-medium">Waktu</th>
                        <th class="py-3 font-medium">Gerobak</th>
                        <th class="py-3 font-medium">Total</th>
                        <th class="py-3 font-medium">Status</th>
                        <th class="py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($transaksiList as $trx)
                        <tr>
                            <td class="py-4 font-semibold text-stone-900">{{ $trx['id'] }}</td>
                            <td class="py-4 text-stone-500">{{ $trx['waktu'] }}</td>
                            <td class="py-4 text-stone-600">{{ $trx['gerobak'] }}</td>
                            <td class="py-4 font-medium text-stone-900">
                                Rp{{ number_format($trx['total'], 0, ',', '.') }}
                            </td>
                            <td class="py-4">
                                <span class="inline-flex rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                                    {{ $trx['status'] }}
                                </span>
                            </td>
                            <td class="py-4 text-right">
                                @if (!empty($trx['ada_detail']))
                                    <button
                                        type="button"
                                        class="rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-xs font-medium text-stone-700 hover:bg-stone-50"
                                    >
                                        Lihat detail
                                    </button>
                                @else
                                    <span class="text-stone-400">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-stone-500">
                                Belum ada transaksi pada tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="mt-4 text-xs text-stone-400">
            Maks. 5 transaksi terbaru pada tanggal terpilih.
        </p>
    </div>
</div>
@endsection