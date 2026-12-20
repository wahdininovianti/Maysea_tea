@extends('layouts.app')

@section('content')
@php
    $nilaiJam = collect($omzetPerJam ?? [])->pluck('nilai')->map(fn ($v) => (float) $v)->all();
    $maxNilai = max(1, ...(empty($nilaiJam) ? [1] : $nilaiJam));
@endphp

<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-red-700">
            PENJUALAN / US-09
        </p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-stone-900">
            Laporan penjualan
        </h1>
        <p class="mt-1 text-sm text-stone-600">
            Pantau omzet, jumlah transaksi, dan performa menu per hari.
        </p>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4">
        <form action="{{ route('laporan.penjualan') }}" method="GET" class="flex items-center gap-2">
            <input
                type="date"
                name="tanggal"
                value="{{ $tanggal }}"
                onchange="this.form.submit()"
                class="rounded-lg border border-stone-300 bg-white px-3.5 py-2 text-sm text-stone-800 shadow-sm focus:border-red-700 focus:outline-none"
            >
        </form>

        <a
            href="{{ route('transaksi.riwayat') }}"
            class="inline-flex items-center rounded-lg border border-stone-300 bg-white px-4 py-2 text-xs font-semibold text-stone-800 hover:bg-stone-50"
        >
            Lihat riwayat &rarr;
        </a>
    </div>

    {{-- 3 Kartu Ringkasan --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
        <div class="rounded-2xl bg-stone-900 p-6 text-white shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Omzet harian</p>
            <p class="mt-2 text-3xl font-bold">
                Rp{{ number_format($ringkasan['omzet_harian'] ?? 0, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-stone-400">Total penjualan kotor</p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-red-700">Transaksi</p>
            <p class="mt-2 text-3xl font-bold text-stone-900">
                {{ $ringkasan['transaksi'] ?? 0 }}
            </p>
            <p class="mt-2 text-xs text-stone-500">Transaksi berstatus lunas</p>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-red-700">Minuman terjual</p>
            <p class="mt-2 text-3xl font-bold text-stone-900">
                {{ $ringkasan['minuman_terjual'] ?? 0 }}
            </p>
            <p class="mt-2 text-xs text-stone-500">Jumlah gelas terjual</p>
        </div>
    </div>

    {{-- Grafik Omzet per Jam & Menu Terlaris --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm lg:col-span-7">
            <h2 class="text-lg font-semibold text-stone-900">Omzet per jam</h2>
            <p class="mt-0.5 text-xs text-stone-500">Jam operasional &middot; nilai dalam ribuan rupiah</p>

            <div class="mt-5 rounded-xl bg-stone-50 p-5">
                <div class="grid h-48 grid-cols-6 items-end gap-3">
                    @foreach ($omzetPerJam ?? [] as $bar)
                        @php
                            $nilaiBar = (float) ($bar['nilai'] ?? 0);
                            $tinggiPersen = max(15, (int) round(($nilaiBar / $maxNilai) * 100));
                        @endphp
                        <div class="flex h-full flex-col items-center justify-end">
                            <span class="mb-1.5 text-[11px] font-medium text-stone-600">
                                {{ $bar['nilai'] ?? 0 }}
                            </span>
                            <div
                                style="height: {{ $tinggiPersen }}%"
                                class="w-9 rounded-t-md {{ !empty($bar['highlight']) ? 'bg-red-800' : 'bg-rose-300' }}"
                            ></div>
                            <span class="mt-2 text-[11px] text-stone-500">{{ $bar['jam'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm lg:col-span-5">
            <h2 class="text-lg font-semibold text-stone-900">Menu terlaris</h2>
            <p class="mt-0.5 text-xs text-stone-500">Berdasarkan gelas terjual</p>

            <div class="mt-5 divide-y divide-stone-100">
                @forelse ($menuTerlaris ?? [] as $menu)
                    <div class="flex items-center justify-between py-3.5 first:pt-0 last:pb-0">
                        <div class="flex items-center gap-3">
                            <span class="flex h-7 w-7 items-center justify-center rounded-md bg-rose-50 text-xs font-semibold text-red-800">
                                {{ $menu['rank'] ?? '-' }}
                            </span>
                            <span class="text-sm font-semibold text-stone-900">{{ $menu['nama'] ?? '-' }}</span>
                        </div>
                        <span class="text-xs font-medium text-stone-500">{{ $menu['terjual'] ?? 0 }}</span>
                    </div>
                @empty
                    <p class="py-4 text-xs text-stone-500">Belum ada data menu terlaris.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection