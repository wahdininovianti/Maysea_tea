@extends('layouts.app')

@section('title', 'Kelola Menu - Maysea Tea')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#EDE8E3] bg-white p-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#9E2A2B]">
                MENU MINUMAN
            </p>
            <h1 class="mt-1 text-2xl font-bold text-[#2E2726]">
                Kelola Menu
            </h1>
            <p class="mt-1 text-sm text-[#6E6563]">
                Ubah nama produk, kategori, harga, atau status ketersediaan menu Maysea Tea.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a
                href="{{ route('menus.index') }}"
                class="rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-4 py-2 text-sm font-semibold text-[#2E2726] hover:bg-[#F3EFEA]"
            >
                Daftar Menu
            </a>
            @if(auth()->user()?->role === 'admin')
                <a
                    href="{{ route('menus.create') }}"
                    class="rounded-xl bg-[#9E2A2B] px-4 py-2 text-sm font-semibold text-white hover:bg-[#822223]"
                >
                    + Tambah Menu
                </a>
            @endif
        </div>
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

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-[#9E2A2B]">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="space-y-4">
        @forelse($menus ?? [] as $item)
            <div class="rounded-2xl border border-[#EDE8E3] bg-white p-6">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <h2 class="text-base font-bold text-[#2E2726]">
                            {{ $item->nama_produk }}
                        </h2>
                        @if($item->tersedia)
                            <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-0.5 text-xs font-semibold text-emerald-700">
                                Tersedia
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full border border-[#EDE8E3] bg-[#FAF8F5] px-3 py-0.5 text-xs font-semibold text-[#6E6563]">
                                Nonaktif
                            </span>
                        @endif
                    </div>

                    @if(auth()->user()?->role === 'admin')
                        <div class="flex items-center gap-2">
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
                        </div>
                    @endif
                </div>

                @if(auth()->user()?->role === 'admin')
                    <form action="{{ route('menus.update', $item->id) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#2E2726]">Nama Produk</label>
                                <input
                                    type="text"
                                    name="nama_produk"
                                    value="{{ old('nama_produk', $item->nama_produk) }}"
                                    required
                                    class="w-full rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#2E2726] focus:border-[#9E2A2B] focus:bg-white focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#2E2726]">Kategori</label>
                                <input
                                    type="text"
                                    name="kategori"
                                    value="{{ old('kategori', $item->kategori ?? 'Minuman') }}"
                                    class="w-full rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#2E2726] focus:border-[#9E2A2B] focus:bg-white focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#2E2726]">Harga</label>
                                <input
                                    type="number"
                                    name="harga"
                                    value="{{ old('harga', (int) $item->harga) }}"
                                    min="0"
                                    required
                                    class="w-full rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#2E2726] focus:border-[#9E2A2B] focus:bg-white focus:outline-none"
                                >
                            </div>

                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-[#2E2726]">Ketersediaan</label>
                                <select
                                    name="tersedia"
                                    class="w-full rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#2E2726] focus:border-[#9E2A2B] focus:bg-white focus:outline-none"
                                >
                                    <option value="1" @selected($item->tersedia)>Tersedia</option>
                                    <option value="0" @selected(! $item->tersedia)>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button
                                type="submit"
                                class="rounded-xl bg-[#9E2A2B] px-4 py-2 text-sm font-semibold text-white hover:bg-[#822223]"
                            >
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                @else
                    <p class="text-xs text-[#6E6563]">
                        Kategori: {{ $item->kategori ?? 'Minuman' }} • Harga: Rp{{ number_format((int) $item->harga, 0, ',', '.') }}
                    </p>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-[#EDE8E3] bg-white p-6 text-center text-sm text-[#6E6563]">
                Belum ada data menu untuk dikelola.
            </div>
        @endforelse
    </div>
</div>
@endsection