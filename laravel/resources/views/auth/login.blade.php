<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke akun - MAYSIE Kopi &amp; Teh</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="margin: 0; min-height: 100vh; background-color: #FAF8F5; color: #1E1918; display: flex; align-items: center; justify-content: center; padding: 16px; font-family: system-ui, -apple-system, sans-serif;">
    <div style="width: 100%; max-width: 340px; background-color: #FFFFFF; border: 1px solid #EDE8E3; border-radius: 18px; padding: 20px 22px; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
        <div style="display: flex; align-items: center; gap: 6px; font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #A61C1C;">
            <span style="display: inline-block; width: 12px; height: 2px; background-color: #A61C1C;"></span>
            <span>MAYSIE KOPI &amp; TEH</span>
        </div>

        <h1 style="margin: 8px 0 0; font-size: 20px; font-weight: 700; line-height: 1.25; color: #1E1918;">
            Masuk ke akun
        </h1>
        <p style="margin: 4px 0 0; font-size: 11.5px; line-height: 1.45; color: #786F6D;">
            Gunakan email dan kata sandi untuk mengakses dashboard dan menu.
        </p>

        @if ($errors->any())
            <div style="margin-top: 12px; border-radius: 10px; border: 1px solid #FECACA; background-color: #FEF2F2; padding: 8px 10px; font-size: 11.5px; color: #991B1B;">
                <ul style="margin: 0; padding-left: 16px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" style="margin-top: 14px;">
            @csrf

            <div style="margin-bottom: 11px;">
                <label for="email" style="display: block; font-size: 11.5px; font-weight: 600; color: #2E2726; margin-bottom: 4px;">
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
                    style="width: 100%; box-sizing: border-box; border-radius: 10px; border: 1px solid #DFD8D0; background-color: #FFFFFF; padding: 7px 10px; font-size: 12px; color: #1E1918; outline: none;"
                >
            </div>

            <div style="margin-bottom: 11px;">
                <label for="password" style="display: block; font-size: 11.5px; font-weight: 600; color: #2E2726; margin-bottom: 4px;">
                    Password
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    style="width: 100%; box-sizing: border-box; border-radius: 10px; border: 1px solid #DFD8D0; background-color: #FFFFFF; padding: 7px 10px; font-size: 12px; color: #1E1918; outline: none;"
                >
            </div>

            <div style="margin-bottom: 14px;">
                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; color: #2E2726; cursor: pointer;">
                    <input type="checkbox" name="remember" style="width: 13px; height: 13px; accent-color: #A61C1C; cursor: pointer;">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button
                type="submit"
                style="width: 100%; border: none; border-radius: 10px; background-color: #A61C1C; padding: 8px 12px; font-size: 12.5px; font-weight: 600; color: #FFFFFF; cursor: pointer;"
            >
                Masuk
            </button>
        </form>
    </div>
</body>

</html>