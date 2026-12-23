<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke akun - MAYSIE Kopi &amp; Teh</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF8F5] text-[#1E1918] flex items-center justify-center p-4 font-sans">
    <div class="w-full max-w-sm mx-auto rounded-2xl border border-[#EDE8E3] bg-white p-6 shadow-sm" style="max-width: 24rem;">
        <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[#9E2A2B]">
            <span class="inline-block h-[2px] w-3.5 bg-[#9E2A2B]"></span>
            <span>MAYSIE KOPI &amp; TEH</span>
        </div>

        <h1 class="mt-2 text-xl font-bold leading-snug text-[#1E1918]">
            Masuk ke akun
        </h1>
        <p class="mt-1 text-xs leading-relaxed text-[#6E655F]">
            Gunakan email dan kata sandi untuk mengakses dashboard dan menu.
        </p>

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs text-red-800">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="mt-4 space-y-3.5">
            @csrf

            <div>
                <label for="email" class="mb-1 block text-xs font-semibold text-[#2E2726]">
                    Email
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@email.com"
                    class="w-full rounded-xl border border-[#DFD8D0] bg-white px-3 py-2 text-xs text-[#1E1918] placeholder-[#8E8680] focus:border-[#9E2A2B] focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="mb-1 block text-xs font-semibold text-[#2E2726]">
                    Password
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="w-full rounded-xl border border-[#DFD8D0] bg-white px-3 py-2 text-xs text-[#1E1918] placeholder-[#8E8680] focus:border-[#9E2A2B] focus:outline-none"
                >
            </div>

            <div class="pt-0.5">
                <label class="inline-flex items-center gap-2 text-xs text-[#2E2726] cursor-pointer">
                    <input
                        type="checkbox"
                        name="remember"
                        class="h-3.5 w-3.5 rounded border-[#DFD8D0] text-[#9E2A2B] focus:ring-[#9E2A2B]"
                    >
                    <span>Ingat saya</span>
                </label>
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-[#9E2A2B] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#822223] cursor-pointer"
            >
                Masuk
            </button>
        </form>
    </div>
</body>

</html>