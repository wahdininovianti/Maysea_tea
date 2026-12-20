@extends('layouts.app')

@section('title', 'Tambah Menu - Maysea Tea')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#EDE8E3] bg-white p-6">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#9E2A2B]">
                MENU MINUMAN
            </p>
            <h1 class="mt-1 text-2xl font-bold text-[#2E2726]">
                Tambah Menu Baru
            </h1>
            <p class="mt-1 text-sm text-[#6E6563]">
                Tambahkan menu baru ke dalam daftar Maysea Tea.
            </p>
        </div>

        <a
            href="{{ route('menus.index') }}"
            class="rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-4 py-2 text-sm font-semibold text-[#2E2726] hover:bg-[#F3EFEA]"
        >
            Kembali ke Daftar Menu
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-[#9E2A2B]">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl border border-[#EDE8E3] bg-white p-6">
        <form action="{{ route('menus.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#2E2726]">Nama Produk</label>
                    <input
                        type="text"
                        name="nama_produk"
                        value="{{ old('nama_produk') }}"
                        required
                        placeholder="Contoh: Matcha Latte"
                        class="w-full rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#2E2726] focus:border-[#9E2A2B] focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#2E2726]">Kategori</label>
                    <input
                        type="text"
                        name="kategori"
                        value="{{ old('kategori', 'Minuman') }}"
                        class="w-full rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#2E2726] focus:border-[#9E2A2B] focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#2E2726]">Harga</label>
                    <input
                        type="number"
                        name="harga"
                        value="{{ old('harga') }}"
                        min="0"
                        required
                        placeholder="15000"
                        class="w-full rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#2E2726] focus:border-[#9E2A2B] focus:bg-white focus:outline-none"
                    >
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <a
                    href="{{ route('menus.index') }}"
                    class="rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-4 py-2 text-sm font-semibold text-[#2E2726] hover:bg-[#F3EFEA]"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="rounded-xl bg-[#9E2A2B] px-5 py-2 text-sm font-semibold text-white hover:bg-[#822223]"
                >
                    Simpan Menu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection