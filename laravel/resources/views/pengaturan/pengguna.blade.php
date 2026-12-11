@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-red-700">
            PENGATURAN / US-10
        </p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-stone-900">
            Kelola pengguna
        </h1>
        <p class="mt-1 text-sm text-stone-600">
            Atur akun dan peran untuk membatasi akses sesuai tanggung jawab.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Kolom Kiri: Akun pengguna --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm lg:col-span-8">
            <h2 class="text-lg font-semibold text-stone-900">Akun pengguna</h2>
            <p class="mt-1 text-xs text-stone-500">Kelola peran dan status akun kedai.</p>

            <div class="mt-5 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-stone-100 text-xs uppercase text-stone-400">
                            <th class="py-3 font-medium">Pengguna</th>
                            <th class="py-3 font-medium">Peran</th>
                            <th class="py-3 font-medium">Status</th>
                            <th class="py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($users as $user)
                            @php
                                $isCurrentUser = auth()->id() === $user->id;
                                $roleLabel = ucfirst($user->role ?? 'Petugas');
                            @endphp
                            <tr>
                                <td class="py-4 font-semibold text-stone-900">{{ $user->name }}</td>
                                <td class="py-4 text-stone-600">{{ $roleLabel }}</td>
                                <td class="py-4">
                                    <span class="inline-flex rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                                        Aktif
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    @if ($isCurrentUser)
                                        <span class="text-xs text-stone-400">Akun Anda</span>
                                    @else
                                        <button
                                            type="button"
                                            class="rounded-lg border border-stone-300 bg-white px-3 py-1.5 text-xs font-medium text-stone-700 hover:bg-stone-50"
                                        >
                                            Atur akses
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-stone-500">
                                    Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kolom Kanan: Panduan peran --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm lg:col-span-4">
            <h2 class="text-lg font-semibold text-stone-900">Panduan peran</h2>
            <p class="mt-1 text-xs text-stone-500">Hak akses menurut peran</p>

            <div class="mt-5 space-y-4">
                <div class="border-b border-stone-100 pb-4">
                    <span class="inline-flex rounded-md bg-rose-50 px-2.5 py-1 text-xs font-semibold text-red-800">
                        Pemilik
                    </span>
                    <p class="mt-2.5 text-xs leading-relaxed text-stone-600">
                        Mengelola seluruh fitur, termasuk operasional, laporan, dan akun pengguna.
                    </p>
                </div>

                <div>
                    <span class="inline-flex rounded-md bg-stone-100 px-2.5 py-1 text-xs font-semibold text-stone-700">
                        Petugas
                    </span>
                    <p class="mt-2.5 text-xs leading-relaxed text-stone-600">
                        Menambah dan mengedit menu, melihat katalog, serta mencatat transaksi dan pembayaran.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection