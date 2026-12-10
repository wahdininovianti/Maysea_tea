<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Maysea Tea')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-800 antialiased">
    <nav class="bg-white border-b border-stone-200 px-6 py-4 flex items-center justify-between">
        <a href="{{ url('/') }}" class="text-xl font-bold text-emerald-800">
            Maysea Tea
        </a>

        <div class="flex items-center gap-4 text-sm">
            @auth
                <span>Halo, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded bg-stone-200 hover:bg-stone-300">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-3 py-1.5 rounded bg-emerald-700 text-white hover:bg-emerald-800">
                    Login
                </a>
            @endauth
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-6">
        @yield('content')
    </main>
</body>
</html>