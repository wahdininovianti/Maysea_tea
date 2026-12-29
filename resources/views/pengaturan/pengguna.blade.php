@extends('layouts.app')

@section('title', 'Kelola Pengguna - Maysea Tea')

@section('content')
<div class="max-w-6xl space-y-6">
    <div class="bg-white rounded-2xl border border-[#EDE8E3] p-6">
        <p class="text-[11px] font-bold uppercase tracking-wider text-[#9E2A2B]">
            PENGATURAN
        </p>
        <h1 class="mt-1 text-2xl font-bold text-[#2E2726]">
            Kelola pengguna
        </h1>
        <p class="mt-1 text-sm text-[#6E6563]">
            Daftar akun pengguna yang terdaftar beserta peran aksesnya pada aplikasi Maysea Tea.
        </p>
    </div>

    <div class="bg-white rounded-2xl border border-[#EDE8E3] p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-bold text-[#2E2726]">Daftar Pengguna</h2>
                <p class="text-xs text-[#6E6563]">Total {{ $users->count() }} pengguna terdaftar.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#EDE8E3] text-[11px] font-bold uppercase tracking-wider text-[#8A807E]">
                        <th class="py-3 pr-4">ID</th>
                        <th class="py-3 px-4">Nama</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 pl-4">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3EFEA]">
                    @forelse ($users as $user)
                        <tr>
                            <td class="py-3.5 pr-4 text-[#6E6563]">#{{ $user->id }}</td>
                            <td class="py-3.5 px-4 font-medium text-[#2E2726]">{{ $user->name }}</td>
                            <td class="py-3.5 px-4 text-[#6E6563]">{{ $user->email }}</td>
                            <td class="py-3.5 pl-4">
                                <span class="inline-flex items-center rounded-full bg-[#FAF8F5] border border-[#EDE8E3] px-3 py-1 text-xs font-medium text-[#2E2726]">
                                    {{ $user->role ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-sm text-[#6E6563]">
                                Belum ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection