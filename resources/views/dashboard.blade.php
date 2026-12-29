@extends('layouts.app')

@section('title', 'Dashboard - Maysea Tea')

@section('content')
@php
    $totalMenus = collect($menus ?? [])->count();
    $aktifMenus = collect($menus ?? [])->where('tersedia', true)->count();

    $statusGerobak = $operasional['status'] ?? 'Buka / Aktif';
    $lokasiGerobak = $operasional['lokasi'] ?? 'Kedai pusat';
    $catatanGerobak = $operasional['catatan'] ?? '';
    $isTutup = str_contains(strtolower($statusGerobak), 'tutup');
@endphp

<div class="space-y-6">
    {{-- Header Dashboard --}}
    <div class="rounded-2xl border border-[#EDE8E3] bg-white p-6">
        <p class="text-[11px] font-bold uppercase tracking-wider text-[#9E2A2B]">
            DASHBOARD
        </p>
        <h1 class="mt-1 text-2xl font-bold text-[#2E2726]">
            Dashboard Maysea Tea
        </h1>
        <p class="mt-1 text-sm text-[#6E6563]">
            Selamat datang kembali, {{ auth()->user()->name }}.
        </p>
    </div>

    {{-- Notifikasi Flash & Error --}}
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

    {{-- Operasional Gerobak --}}
    <div id="tab-gerobak" class="rounded-2xl border border-[#EDE8E3] bg-white p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#9E2A2B]">
                    TOKO &amp; OPERASIONAL
                </p>
                <h2 class="mt-1 text-lg font-bold text-[#2E2726]">
                    Operasional Gerobak
                </h2>
                <p class="mt-1 text-xs text-[#6E6563]">
                    Atur status operasional gerobak, pantau lokasi unit, dan catat informasi harian Maysea Tea.
                </p>
            </div>

            <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold {{ $isTutup ? 'border-[#EDE8E3] bg-[#FAF8F5] text-[#6E6563]' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
                {{ $statusGerobak }}
            </span>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#8A807E]">Lokasi Gerobak</p>
                <p class="mt-1 text-sm font-bold text-[#2E2726]">{{ $lokasiGerobak }}</p>
                <p class="mt-1 text-xs text-[#6E6563]">
                    Menu aktif siap dijual: <span class="font-semibold text-[#2E2726]">{{ $aktifMenus }}</span> dari <span class="font-semibold text-[#2E2726]">{{ $totalMenus }}</span> menu.
                </p>
            </div>

            <div class="rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#8A807E]">Catatan Operasional</p>
                <p class="mt-1 text-sm text-[#2E2726]">
                    {{ $catatanGerobak !== '' ? $catatanGerobak : 'Belum ada catatan operasional hari ini.' }}
                </p>
            </div>
        </div>

        <form action="{{ route('dashboard.store') }}" method="POST" class="mt-4 space-y-4 border-t border-[#EDE8E3] pt-4">
            @csrf
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-[#2E2726]">Status Gerobak</label>
                    <select
                        name="status_gerobak"
                        class="w-full rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#2E2726] focus:border-[#9E2A2B] focus:bg-white focus:outline-none"
                    >
                        <option value="Buka / Aktif" {{ old('status_gerobak', $statusGerobak) === 'Buka / Aktif' ? 'selected' : '' }}>Buka / Aktif</option>
                        <option value="Istirahat" {{ old('status_gerobak', $statusGerobak) === 'Istirahat' ? 'selected' : '' }}>Istirahat</option>
                        <option value="Tutup" {{ old('status_gerobak', $statusGerobak) === 'Tutup' ? 'selected' : '' }}>Tutup</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold text-[#2E2726]">Catatan</label>
                    <input
                        type="text"
                        name="catatan"
                        value="{{ old('catatan', $catatanGerobak) }}"
                        maxlength="255"
                        placeholder="Contoh: Stok es batu aman, siap melayani pelanggan"
                        class="w-full rounded-xl border border-[#EDE8E3] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#2E2726] focus:border-[#9E2A2B] focus:bg-white focus:outline-none"
                    >
                </div>
            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="rounded-xl bg-[#9E2A2B] px-5 py-2 text-sm font-semibold text-white hover:bg-[#822223]"
                >
                    Simpan Status Gerobak
                </button>
            </div>
        </form>
    </div>
</div>
@endsection