<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Store</title>
    {{-- Link ke CSS Tailwind (hasil compile) --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    {{-- Navbar sederhana --}}
    <nav class="bg-white shadow">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-xl font-bold">GameStore</a>
            <div class="space-x-4">
                <a href="{{ route('user.games.index') }}" class="hover:underline">Daftar Game</a>
                <a href="{{ route('orders.index') }}" class="hover:underline">My Games</a>
                {{-- Greeting / Logout --}}
                <span class="ml-4">Hi, {{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-red-500 hover:underline ml-2">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto px-4 py-6">
        @yield('content')
    </main>

    {{-- Footer (opsional) --}}
    <footer class="bg-white shadow py-4">
        <div class="container mx-auto text-center text-gray-600">
            &copy; {{ date('Y') }} GameStore. All Rights Reserved.
        </div>
    </footer>

    {{-- Script JS --}}
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
