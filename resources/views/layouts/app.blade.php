{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'GameStore')</title>

    {{-- Panggil CSS & JS lewat Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CSS Custom tambahan --}}
    <style>
        .bg-maroon   { background-color: #800000; }
        .text-maroon { color: #800000; }
        .bg-yellow   { background-color: #FFC107; }
        .text-yellow { color: #FFC107; }
        .bg-gelap    { background-color: #1F1F1F; }
        a:hover      { opacity: 0.85; }
        .badge-cart {
            @apply absolute -top-1 -right-1 bg-red-600 text-white text-xs font-semibold rounded-full w-5 h-5 flex items-center justify-center;
        }
    </style>
</head>
<body class="bg-gelap text-gray-100 min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-maroon shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-3 flex items-center justify-between">
            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M5 3v18h14V3H5zm2 2h10v14H7V5zm5 2a5 5 0 100 10 5 5 0 000-10z"/>
                </svg>
                <span class="text-2xl font-extrabold text-yellow">GameStore</span>
            </a>

            {{-- Navigasi --}}
            <div class="flex items-center space-x-8">
                @auth
                    <a href="{{ route('home') }}"
                       class="hover:text-yellow transition {{ request()->routeIs('home') ? 'text-yellow font-semibold' : 'text-gray-100' }}">
                        Home
                    </a>
                    <a href="{{ route('user.game_store.index') }}"
                       class="hover:text-yellow transition {{ request()->routeIs('user.game_store.*') ? 'text-yellow font-semibold' : 'text-gray-100' }}">
                        Game Store
                    </a>
                    <a href="{{ route('user.games.index') }}"
                       class="hover:text-yellow transition {{ request()->routeIs('user.games.*') ? 'text-yellow font-semibold' : 'text-gray-100' }}">
                        Daftar Game
                    </a>
                    <a href="{{ route('orders.index') }}"
                       class="hover:text-yellow transition {{ request()->routeIs('orders.*') ? 'text-yellow font-semibold' : 'text-gray-100' }}">
                        My Games
                    </a>
                    <a href="{{ route('history.index') }}"
                       class="hover:text-yellow transition {{ request()->routeIs('history.*') ? 'text-yellow font-semibold' : 'text-gray-100' }}">
                        History
                    </a>
                    <a href="{{ route('cart.index') }}" class="relative flex items-center hover:text-yellow transition {{ request()->routeIs('cart.*') ? 'text-yellow font-semibold' : 'text-gray-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4m12-4l2 4m-6-8v6" />
                        </svg>
                        Cart
                        @if(isset($cartCount) && $cartCount > 0)
                            <span class="badge-cart">{{ $cartCount }}</span>
                        @endif
                    </a>
                @endauth
            </div>

            {{-- Auth Menu --}}
            <div class="flex items-center gap-4">
                @guest
                    <a href="{{ route('login') }}" class="text-gray-100 hover:text-yellow transition font-medium">Login</a>
                    <a href="{{ route('register') }}" class="text-yellow hover:opacity-80 font-semibold border border-yellow px-3 py-1 rounded-full transition">Register</a>
                @else
                    <div class="relative group">
                        <button class="flex items-center space-x-2 text-gray-100 hover:text-yellow transition focus:outline-none">
                            <div class="w-8 h-8 bg-yellow text-maroon rounded-full flex items-center justify-center font-bold uppercase">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="font-medium">{{ Auth::user()->name }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white text-black rounded-md shadow-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 z-50">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 transition text-sm">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="flex-grow bg-gelap container mx-auto px-6 py-10">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-maroon">
        <div class="container mx-auto px-6 py-6 text-center">
            <p class="text-gray-300">&copy; {{ date('Y') }} GameStore. All Rights Reserved.</p>
        </div>
    </footer>

    {{-- SweetAlert2 Flash Message --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Sukses',
                text: '{{ session("success") }}',
                background: '#1F1F1F',
                color: '#FFF',
                confirmButtonColor: '#FFC107'
            });
        </script>
    @endif
    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: '{{ session("error") }}',
                background: '#1F1F1F',
                color: '#FFF',
                confirmButtonColor: '#FFC107'
            });
        </script>
    @endif
</body>
</html>
