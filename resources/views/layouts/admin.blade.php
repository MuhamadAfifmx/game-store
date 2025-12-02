<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Admin • GameStore')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .bg-maroon   { background-color: #800000; }
        .text-maroon { color: #800000; }
        .bg-yellow   { background-color: #FFC107; }
        .text-yellow { color: #FFC107; }
        .bg-gelap    { background-color: #1F1F1F; }
        a:hover      { opacity: 0.85; }
    </style>
</head>

@stack('scripts')
<body class="bg-gelap text-gray-100 min-h-screen">

    {{-- Layout Container --}}
    <div class="flex min-h-screen overflow-hidden">

        {{-- Sidebar --}}
        <aside class="w-64 bg-gradient-to-b from-gray-900 to-gray-800 flex-shrink-0">
            <div class="px-6 py-8">
                <div class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-yellow" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M21 8.5a2.5 2.5 0 00-2.5-2.5h-3.25a.75.75 0 000 1.5H18.5a1 1 0 011 1v3.25a.75.75 0 001.5 0V8.5zM6.75 7h3.25a.75.75 0 000-1.5H6.75A2.5 2.5 0 004.25 8v3.25a.75.75 0 001.5 0V8a1 1 0 011-1zm16 7.5a2.5 2.5 0 00-2.5-2.5h-3.25a.75.75 0 000 1.5H19.5a1 1 0 011 1v3.25a.75.75 0 001.5 0V14.5zm-22 0a2.5 2.5 0 012.5-2.5h3.25a.75.75 0 000 1.5H2.5a1 1 0 00-1 1v3.25a.75.75 0 00-1.5 0V14.5z"/>
                    </svg>
                    <span class="text-2xl font-extrabold text-yellow tracking-tight">GameStore</span>
                </div>
            </div>

            <nav class="mt-6">
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('admin.home') }}"
                           class="flex items-center px-6 py-3 text-gray-100 hover:bg-gray-700 rounded-lg transition
                                  {{ request()->routeIs('admin.home') ? 'bg-gray-700 font-semibold text-yellow' : '' }}">
                            <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3V3z" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('categories.index') }}"
                           class="flex items-center px-6 py-3 text-gray-100 hover:bg-gray-700 rounded-lg transition
                                  {{ request()->routeIs('categories.*') ? 'bg-gray-700 font-semibold text-yellow' : '' }}">
                            <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                            </svg>
                            <span>Kategori</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('games.index') }}"
                           class="flex items-center px-6 py-3 text-gray-100 hover:bg-gray-700 rounded-lg transition
                                  {{ request()->routeIs('games.*') ? 'bg-gray-700 font-semibold text-yellow' : '' }}">
                            <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 12h.01M6 16h.01M10 12h.01M10 16h.01M14 12h.01M14 16h.01M18 12h.01M18 16h.01" />
                            </svg>
                            <span>Game</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.transactions.index') }}"
                           class="flex items-center px-6 py-3 text-gray-100 hover:bg-gray-700 rounded-lg transition
                                  {{ request()->routeIs('admin.transactions.*') ? 'bg-gray-700 font-semibold text-yellow' : '' }}">
                            <svg class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 17v1a2 2 0 002 2h2a2 2 0 002-2v-1
                                         M7 9h10M7 12h4m5 0h.01M7 15h4m5 0h.01
                                         M4 6h16M4 20h16M4 4h16a2 2 0 012 2v14
                                         a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z" />
                            </svg>
                            <span>Transaksi</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col">
            {{-- Header --}}
            <header class="bg-gradient-to-r from-yellow-400 to-yellow-300 text-gray-900 py-4 px-6 flex justify-between items-center shadow-md">
                <h1 class="text-2xl font-semibold tracking-tight">@yield('header', 'Dashboard')</h1>
                <div class="flex items-center space-x-4">
                    <span class="flex items-center space-x-2">
                        <svg class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5.121 17.804A9 9 0 0112 15a9 9 0 016.879 2.804
                                     M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="font-medium">{{ Auth::user()->name }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 16l4-4m0 0l-4-4m4 4H7
                                         m6 4v1a2 2 0 01-2 2H5
                                         a2 2 0 01-2-2V7a2 2 0 012-2h6
                                         a2 2 0 012 2v1" />
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            {{-- Scrollable Content Area --}}
            <main class="flex-1 overflow-y-auto p-6 bg-gelap">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Sukses',
                text: '{{ session("success") }}',
                background: '#1F1F1F',
                color: '#FFF'
            });
        </script>
    @endif
    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan',
                text: '{{ session("error") }}',
                background: '#1F1F1F',
                color: '#FFF'
            });
        </script>
    @endif

</body>
</html>
