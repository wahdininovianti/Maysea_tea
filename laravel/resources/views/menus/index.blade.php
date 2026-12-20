@extends('layouts.app')

@section('title', 'Daftar Menu - Maysea Tea')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#EDE8E3] bg-white p-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#9E2A2B]">
                MENU MINUMAN
            </p>
            <h1 class="mt-1 text-2xl font-bold text-[#2E2726]">
                Daftar Menu
            </h1>
            <p class="mt-1 text-sm text-[#6E6563]">
                Total {{ collect($menus ?? [])->count() }} menu terdaftar.
            </p>
        </div>

        @if(auth()->user()?->role === 'admin')
            <a
                href="{{ route('menus.create') }}"
                class="rounded-xl bg-[#9E2A2B] px-4 py-2 text-sm font-semibold text-white hover:bg-[#822223]"
            >
                + Tambah Menu
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-[#9E2A2B]">
            {{ session('error') }}
        </div>
    @endif

    <div class="rounded-2xl border border-[#EDE8E3] bg-white p-6">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr class="border-b border-[#EDE8E3] text-[11px] font-bold uppercase tracking-wider text-[#8A807E]">
                        <th class="py-3 pr-4">Nama Produk</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="py-3 pl-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3EFEA]">
                    @forelse($menus ?? [] as $item)
                        <tr>
                            <td class="py-3.5 pr-4 font-semibold text-[#2E2726]">
                                {{ $item->nama_produk }}
                            </td>
                            <td class="px-4 py-3.5 text-[#6E6563]">
                                {{ $item->kategori ?? 'Minuman' }}
                            </td>
                            <td class="px-4 py-3.5 font-medium text-[#2E2726]">
                                Rp{{ number_format((int) $item->harga, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5">
                                @if($item->tersedia)
                                    <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full border border-[#EDE8E3] bg-[#FAF8F5] px-3 py-1 text-xs font-semibold text-[#6E6563]">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 pl-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if(auth()->user()?->role === 'admin')
                                        <form action="{{ route('menus.toggle', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="rounded-lg border border-[#EDE8E3] bg-[#FAF8F5] px-3 py-1.5 text-xs font-semibold text-[#2E2726] hover:bg-[#F3EFEA]"
                                            >
                                                {{ $item->tersedia ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form
                                            action="{{ route('menus.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus menu {{ addslashes($item->nama_produk) }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-[#9E2A2B] hover:bg-red-100"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-[#8A807E]">Hanya lihat</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-sm text-[#6E6563]">
                                Belum ada data menu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection