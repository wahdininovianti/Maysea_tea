@extends('layouts.app')

@section('title', 'Login - Maysea Tea')

@section('content')
    <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-sm border border-stone-200">
        <h1 class="text-2xl font-semibold mb-4 text-center">Masuk ke Maysea Tea</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border border-stone-300 rounded px-3 py-2">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full border border-stone-300 rounded px-3 py-2">
            </div>

            <button type="submit" class="w-full bg-emerald-700 text-white py-2 rounded hover:bg-emerald-800">
                Login
            </button>
        </form>
    </div>
@endsection